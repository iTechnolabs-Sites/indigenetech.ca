<?php
/**
 * Append approved FAQs to the existing FAQ accordion on the home page and the main service pages.
 *
 *   wp eval-file add-faqs.php                       # dry run: list current questions and the plan, change nothing
 *   wp eval-file add-faqs.php apply                 # back up, append the new questions, check the result
 *   wp eval-file add-faqs.php revert <backup.json>  # put every page's layout back as it was
 *
 * SPEC=<path to json> picks the spec (default: faqs.json next to this file).
 *
 * Each new question is a copy of the accordion's last item with new text and
 * starts closed. The ElementsKit accordion prints its own FAQPage schema, so
 * the schema follows automatically. Questions already on a page are skipped,
 * so running apply twice adds nothing the second time.
 */
if (!defined('WP_CLI')) { exit("Run with: wp eval-file add-faqs.php [apply|revert <file>]\n"); }

$mode = isset($args[0]) ? $args[0] : 'dry-run';
$spec_file = getenv('SPEC') ?: __DIR__ . '/faqs.json';
$backup_dir = getenv('BACKUP_BASE') ?: (getenv('HOME') . '/indigenetech-backups');

function itfq_log($tag, $msg) { WP_CLI::log(sprintf('%-8s %s', $tag, $msg)); }
function itfq_norm($s) { return strtolower(trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags((string) $s), ENT_QUOTES, 'UTF-8')))); }
function itfq_flush($id) { delete_post_meta($id, '_elementor_css'); delete_post_meta($id, '_elementor_element_cache'); clean_post_cache($id); }
function itfq_uid() { return substr(md5(uniqid('', true) . wp_rand()), 0, 7); }

/** Collect references to every ElementsKit accordion widget in a layout tree. */
function itfq_accordions(array &$nodes, array &$out) {
    foreach ($nodes as &$n) {
        if (!is_array($n)) { continue; }
        if (($n['widgetType'] ?? '') === 'elementskit-accordion' && isset($n['settings']['ekit_accordion_items']) && is_array($n['settings']['ekit_accordion_items'])) { $out[] = &$n; }
        if (!empty($n['elements']) && is_array($n['elements'])) { itfq_accordions($n['elements'], $out); }
    }
    unset($n);
}

/** Pick the FAQ accordion: the one holding the anchor question, else the last one whose titles are all questions. */
function &itfq_pick(array &$accs, $anchor, &$why) {
    $none = null;
    if ($anchor !== '') {
        foreach ($accs as $i => &$a) {
            foreach ($a['settings']['ekit_accordion_items'] as $it) { if (itfq_norm($it['acc_title'] ?? '') === itfq_norm($anchor)) { $why = 'holds "' . $anchor . '"'; return $a; } }
        }
        unset($a);
        $why = 'no accordion holds the anchor question "' . $anchor . '"';
        return $none;
    }
    $pick = null;
    foreach ($accs as $i => $a) {
        $titles = array_map(function ($it) { return trim(wp_strip_all_tags((string) ($it['acc_title'] ?? ''))); }, $a['settings']['ekit_accordion_items']);
        if ($titles && count(array_filter($titles, function ($t) { return substr($t, -1) === '?'; })) === count($titles)) { $pick = $i; }
    }
    if ($pick === null) { $why = 'no accordion made only of questions'; return $none; }
    $why = 'last accordion made only of questions';
    return $accs[$pick];
}

// ------------------------------------------------------------------ revert
if ($mode === 'revert') {
    $file = isset($args[1]) ? $args[1] : '';
    $b = $file && is_readable($file) ? json_decode(file_get_contents($file), true) : null;
    if (!is_array($b) || empty($b['pages'])) { WP_CLI::error('Pass the backup file written by apply.'); }
    foreach ($b['pages'] as $p) {
        update_post_meta((int) $p['id'], '_elementor_data', wp_slash($p['elementor_data']));
        itfq_flush((int) $p['id']);
        itfq_log('RESTORED', "page {$p['id']} ({$p['path']})");
    }
    wp_cache_flush();
    WP_CLI::success('Reverted from ' . $file);
    return;
}
if ($mode !== 'dry-run' && $mode !== 'apply') { WP_CLI::error("Unknown mode $mode (use apply or revert <file>)"); }

// ------------------------------------------------------------------ plan
$spec = json_decode((string) @file_get_contents($spec_file), true);
if (!is_array($spec) || empty($spec['pages'])) { WP_CLI::error("Cannot read spec $spec_file"); }
WP_CLI::log("== Extra FAQs ($mode) on " . home_url('/'));

$plan = array(); $fail = 0;
foreach ($spec['pages'] as $sp) {
    $path = $sp['path'];
    $post = $path === 'front-page' ? get_post((int) get_option('page_on_front')) : get_page_by_path($path);
    if (!$post || $post->post_type !== 'page') { itfq_log('FAIL', "/$path/: page not found"); $fail++; continue; }
    $label = $path === 'front-page' ? 'home page' : "/$path/";
    $raw = (string) get_post_meta($post->ID, '_elementor_data', true);
    $tree = json_decode($raw, true);
    if (!is_array($tree)) { itfq_log('FAIL', "$label (page {$post->ID}): no Elementor layout"); $fail++; continue; }
    $accs = array(); itfq_accordions($tree, $accs);
    $why = '';
    $acc = &itfq_pick($accs, (string) ($sp['anchor'] ?? ''), $why);
    if ($acc === null) { itfq_log('FAIL', "$label (page {$post->ID}): $why"); $fail++; unset($acc); continue; }

    $items = &$acc['settings']['ekit_accordion_items'];
    $have = array(); foreach ($items as $it) { $have[itfq_norm($it['acc_title'] ?? '')] = true; }
    $before = count($items);
    itfq_log('OK', "$label (page {$post->ID}): FAQ accordion {$acc['id']} ($why) has $before questions");
    if ($mode === 'dry-run') { foreach ($items as $it) { itfq_log('', '  now: ' . trim(wp_strip_all_tags((string) ($it['acc_title'] ?? '')))); } }

    $tpl = end($items); $added = 0;
    foreach ($sp['faqs'] as $f) {
        if (isset($have[itfq_norm($f['q'])])) { itfq_log('SKIP', "  already there: {$f['q']}"); continue; }
        $q = $tpl; $q['_id'] = itfq_uid(); $q['ekit_acc_is_active'] = 'no';
        $q['acc_title'] = $f['q']; $q['acc_content'] = '<p>' . esc_html($f['a']) . '</p>';
        $items[] = $q; $have[itfq_norm($f['q'])] = true; $added++;
        itfq_log('ADD', '  ' . $f['q']);
    }
    unset($items, $acc);
    $schema = (string) get_post_meta($post->ID, '_itechnolabs_schema_code', true);
    if (strpos($schema, 'FAQPage') !== false) { itfq_log('NOTE', "  $label also has FAQ schema in its Schema Code box; that copy is not changed"); }
    itfq_log('PLAN', "$label: $before -> " . ($before + $added) . ' questions');
    if ($added) { $plan[] = array('id' => $post->ID, 'path' => $path, 'label' => $label, 'raw' => $raw, 'tree' => $tree, 'expect' => $before + $added); }
}

if ($fail) { WP_CLI::log('RESULT: STOPPED (' . $fail . ' page(s) failed; nothing changed)'); return; }
if ($mode === 'dry-run') { WP_CLI::log('RESULT: DRY RUN (nothing changed)'); return; }
if (!$plan) { WP_CLI::log('RESULT: NOTHING TO DO (all questions already on the pages)'); return; }

// ------------------------------------------------------------------ apply
if (!is_dir($backup_dir) && !wp_mkdir_p($backup_dir)) { WP_CLI::error("Cannot create backup folder $backup_dir"); }
$backup_file = rtrim($backup_dir, '/') . '/faqs-' . gmdate('Ymd-His') . '.json';
$backup = array('site' => home_url('/'), 'pages' => array());
foreach ($plan as $p) { $backup['pages'][] = array('id' => $p['id'], 'path' => $p['path'], 'elementor_data' => $p['raw']); }
if (!file_put_contents($backup_file, wp_json_encode($backup))) { WP_CLI::error("Cannot write backup $backup_file"); }

$bad = 0;
foreach ($plan as $p) {
    update_post_meta($p['id'], '_elementor_data', wp_slash(wp_json_encode($p['tree'])));
    itfq_flush($p['id']);
    $check = json_decode((string) get_post_meta($p['id'], '_elementor_data', true), true);
    $accs = array(); if (is_array($check)) { itfq_accordions($check, $accs); }
    $n = 0; foreach ($accs as $a) { $n = max($n, count($a['settings']['ekit_accordion_items'])); }
    if ($n === $p['expect']) { itfq_log('PASS', "{$p['label']} (page {$p['id']}): $n questions saved"); } else { itfq_log('FAIL', "{$p['label']} (page {$p['id']}): expected {$p['expect']}, found $n"); $bad++; }
}
wp_cache_flush();
WP_CLI::log("Backup: $backup_file");
WP_CLI::log("Undo: wp eval-file " . __FILE__ . " revert $backup_file");
WP_CLI::log('RESULT: ' . ($bad ? 'APPLIED WITH ERRORS' : 'APPLIED'));
