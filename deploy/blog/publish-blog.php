<?php
/**
 * Publish IndigeneTech blog posts from deploy/blog/<slug>/ (post.html + meta.json).
 *
 *   wp eval-file publish-blog.php                    # dry run: show what would change
 *   wp eval-file publish-blog.php apply              # back up, create or update the posts, then verify
 *   wp eval-file publish-blog.php verify             # check the posts as published (content, meta, FAQ rendering)
 *   wp eval-file publish-blog.php revert <backup>    # trash created posts, restore updated ones
 *
 * POSTS="slug-a slug-b" limits the run to those folders (default: every folder with a meta.json).
 * STATUS=draft creates drafts instead of the status in meta.json.
 * AUTHOR=<user id> sets the author (default: the author of the most recent published post in the category).
 * BACKUP_BASE=<dir> backup folder (default: ~/indigenetech-backups).
 */
if (!defined('WP_CLI')) { exit("Run with: wp eval-file publish-blog.php [apply|verify|revert <file>]\n"); }

$GLOBALS['ipb_args'] = isset($args) ? $args : array();
$GLOBALS['ipb_fail'] = 0;
function ipb_log($tag, $msg) { WP_CLI::line(str_pad($tag, 8) . ' ' . $msg); if ($tag === 'FAIL') { $GLOBALS['ipb_fail']++; } }

$mode = $GLOBALS['ipb_args'][0] ?? 'dry-run';
$dir = __DIR__;
$only = array_filter(preg_split('/\s+/', (string) getenv('POSTS')));
$status_override = getenv('STATUS') === 'draft' ? 'draft' : null;
$backup_dir = getenv('BACKUP_BASE') ?: (getenv('HOME') . '/indigenetech-backups');

// ------------------------------------------------------------------ revert
if ($mode === 'revert') {
    $file = $GLOBALS['ipb_args'][1] ?? '';
    if (!$file || !is_readable($file)) { WP_CLI::error('Give the backup file printed by apply.'); }
    $b = json_decode(file_get_contents($file), true);
    if ($u = (int) getenv('AUTHOR')) { wp_set_current_user($u); }
    kses_remove_filters();
    foreach ($b['created'] ?? array() as $id) {
        $p = get_post($id);
        if ($p && $p->post_type === 'post') { wp_trash_post($id); ipb_log('TRASHED', "post $id ({$p->post_name}); restore it from Posts > Trash if needed"); }
    }
    foreach ($b['updated'] ?? array() as $u) {
        wp_update_post(wp_slash(array('ID' => $u['ID'], 'post_title' => $u['post_title'], 'post_content' => $u['post_content'], 'post_status' => $u['post_status'])));
        foreach ($u['meta'] as $k => $v) { if ($v === null) { delete_post_meta($u['ID'], $k); } else { update_post_meta($u['ID'], $k, $v); } }
        wp_set_post_categories($u['ID'], $u['categories']);
        ipb_log('RESTORED', "post {$u['ID']} ({$u['post_name']})");
    }
    WP_CLI::success("Reverted from $file");
    return;
}

// ------------------------------------------------------------------ load packages
$packages = array();
foreach (glob($dir . '/*/meta.json') as $mf) {
    $slug = basename(dirname($mf));
    if ($only && !in_array($slug, $only, true)) { continue; }
    $m = json_decode(file_get_contents($mf), true);
    $html_file = dirname($mf) . '/post.html';
    if (!$m || !is_readable($html_file)) { ipb_log('FAIL', "$slug: meta.json or post.html missing or invalid"); continue; }
    $m['content'] = rtrim(file_get_contents($html_file)) . "\n";
    if ($m['slug'] !== $slug) { ipb_log('FAIL', "$slug: meta.json slug is {$m['slug']}"); continue; }
    $packages[] = $m;
}
if (!$packages) { WP_CLI::error('No posts to publish.'); }
WP_CLI::line('== Blog posts (' . $mode . ') on ' . home_url('/'));

// ------------------------------------------------------------------ checks shared by all modes
function ipb_category($name) { $t = get_term_by('name', $name, 'category'); return $t ? (int) $t->term_id : 0; }
function ipb_find($slug) { $q = get_posts(array('name' => $slug, 'post_type' => 'post', 'post_status' => array('publish', 'draft', 'pending', 'future', 'private'), 'numberposts' => 1)); return $q ? $q[0] : null; }
function ipb_faq_count($content) {
    foreach (parse_blocks($content) as $b) { if (($b['blockName'] ?? '') === 'rank-math/faq-block') { return count($b['attrs']['questions'] ?? array()); } }
    return 0;
}
$cat_names = array_unique(array_map(function ($m) { return $m['category']; }, $packages));
$cats = array();
foreach ($cat_names as $cn) { $cats[$cn] = ipb_category($cn); if (!$cats[$cn]) { ipb_log('FAIL', "category \"$cn\" not found"); } else { ipb_log('OK', "category \"$cn\" is term {$cats[$cn]}"); } }
$author = (int) getenv('AUTHOR');
if (!$author) {
    $recent = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'category' => reset($cats) ?: 0));
    $author = $recent ? (int) $recent[0]->post_author : 0;
}
$au = $author ? get_userdata($author) : null;
if (!$au) { ipb_log('FAIL', 'no author: set AUTHOR=<user id>'); } else { ipb_log('OK', "author {$au->ID} ({$au->display_name})"); }
foreach ($packages as $m) {
    $n = ipb_faq_count($m['content']);
    if ($n < 1) { ipb_log('FAIL', "{$m['slug']}: no Rank Math FAQ block found in post.html"); }
}
if ($GLOBALS['ipb_fail']) { WP_CLI::error('Checks failed; nothing was changed.'); }

// ------------------------------------------------------------------ verify one post
function ipb_verify($m, $cat_id) {
    $p = ipb_find($m['slug']);
    if (!$p) { ipb_log('FAIL', "{$m['slug']}: not found"); return; }
    $problems = array();
    if (trim($p->post_content) !== trim($m['content'])) { $problems[] = 'stored content differs from post.html (something filtered it)'; }
    if (!in_array($cat_id, wp_get_post_categories($p->ID), true)) { $problems[] = 'category missing'; }
    foreach (array('rank_math_title' => 'seo_title', 'rank_math_description' => 'meta_description', 'rank_math_focus_keyword' => 'focus_keyword') as $k => $f) {
        if (get_post_meta($p->ID, $k, true) !== $m[$f]) { $problems[] = "$k not set"; }
    }
    $faq = ipb_faq_count($p->post_content);
    global $post; $post = $p; setup_postdata($p);
    $html = apply_filters('the_content', $p->post_content);
    wp_reset_postdata();
    $rendered = substr_count($html, 'rank-math-question');
    if ($rendered !== $faq) { $problems[] = "FAQ block renders $rendered of $faq questions"; }
    if (strpos($html, 'wp:rank-math') !== false) { $problems[] = 'FAQ block comment shown as text'; }
    if ($problems) { ipb_log('FAIL', "{$m['slug']} (post {$p->ID}): " . implode('; ', $problems)); return; }
    ipb_log('PASS', "{$m['slug']} (post {$p->ID}): {$p->post_status}, $faq FAQ questions rendered, category and Rank Math title/description/keyword set -> " . get_permalink($p));
}

if ($mode === 'verify') {
    foreach ($packages as $m) { ipb_verify($m, $cats[$m['category']]); }
    WP_CLI::line('RESULT: ' . ($GLOBALS['ipb_fail'] ? 'FAIL' : 'PASS'));
    return;
}

// ------------------------------------------------------------------ plan
$plan = array();
foreach ($packages as $m) {
    $existing = ipb_find($m['slug']);
    $status = $status_override ?: ($m['status'] ?? 'publish');
    $words = str_word_count(wp_strip_all_tags($m['content']));
    $plan[] = array($m, $existing, $status);
    $what = $existing ? "UPDATE post {$existing->ID} ({$existing->post_status}, previous version backed up first)" : 'CREATE';
    ipb_log($mode === 'apply' ? 'APPLY' : 'PLAN', "$what {$m['slug']} \"{$m['title']}\" ($status, about $words words, " . ipb_faq_count($m['content']) . ' FAQ questions)');
}
if ($mode !== 'apply') { WP_CLI::line('RESULT: DRY RUN (nothing changed)'); return; }

// ------------------------------------------------------------------ apply
if (!is_dir($backup_dir)) { wp_mkdir_p($backup_dir); }
$backup = array('created' => array(), 'updated' => array(), 'site' => home_url('/'));
$meta_keys = array('rank_math_title', 'rank_math_description', 'rank_math_focus_keyword');
foreach ($plan as list($m, $existing, $status)) {
    if ($existing) {
        $old = array('ID' => $existing->ID, 'post_name' => $existing->post_name, 'post_title' => $existing->post_title, 'post_content' => $existing->post_content, 'post_status' => $existing->post_status, 'categories' => wp_get_post_categories($existing->ID), 'meta' => array());
        foreach ($meta_keys as $k) { $old['meta'][$k] = metadata_exists('post', $existing->ID, $k) ? get_post_meta($existing->ID, $k, true) : null; }
        $backup['updated'][] = $old;
    }
}
$bfile = $backup_dir . '/blog-' . gmdate('Ymd-His') . '.json';
file_put_contents($bfile, wp_json_encode($backup, JSON_PRETTY_PRINT));

// The FAQ block JSON must be stored exactly as written: run as the author and without kses.
if ($au) { wp_set_current_user($au->ID); }
kses_remove_filters();
foreach ($plan as list($m, $existing, $status)) {
    $arr = array('post_type' => 'post', 'post_title' => $m['title'], 'post_name' => $m['slug'], 'post_content' => $m['content'], 'post_status' => $status, 'post_author' => $author, 'post_category' => array($cats[$m['category']]));
    if ($existing) { $arr['ID'] = $existing->ID; $id = wp_update_post(wp_slash($arr), true); }
    else { $id = wp_insert_post(wp_slash($arr), true); }
    if (is_wp_error($id)) { ipb_log('FAIL', "{$m['slug']}: " . $id->get_error_message()); continue; }
    if (!$existing) { $backup['created'][] = $id; file_put_contents($bfile, wp_json_encode($backup, JSON_PRETTY_PRINT)); }
    update_post_meta($id, 'rank_math_title', $m['seo_title']);
    update_post_meta($id, 'rank_math_description', $m['meta_description']);
    update_post_meta($id, 'rank_math_focus_keyword', $m['focus_keyword']);
    ipb_log('APPLIED', ($existing ? 'updated' : 'created') . " {$m['slug']} -> post $id");
}
clean_post_cache(0);
WP_CLI::line('== Verify');
foreach ($plan as list($m)) { ipb_verify($m, $cats[$m['category']]); }
WP_CLI::line("Backup: $bfile");
WP_CLI::line("Undo: wp eval-file " . __FILE__ . " revert $bfile");
WP_CLI::line('Still manual: a featured image with alt text for each post (concepts in publish-notes.md).');
WP_CLI::line('RESULT: ' . ($GLOBALS['ipb_fail'] ? 'FAIL' : 'APPLIED'));
