#!/usr/bin/env python3
"""Check an indigenetech.ca post.html (Classic-editor HTML) before delivery.

Usage: python3 check_post.py path/to/post.html

ERRORs break the page or the site's content rules and must be fixed.
WARNINGs need a look: fix them, or be ready to explain why they are fine.
Exit code 1 if there are errors.
"""
import html
import json
import re
import sys
from html.parser import HTMLParser

KNOWN_PATHS = {
    "/", "/about-us/", "/contact-us/", "/blog/",
    "/enterprise-custom-software-development/", "/app-development/", "/custom-vr-development/",
    "/erp-solutions/", "/blockchain-solutions/", "/cloud-solutions/", "/ai-ml-development/",
    "/web-development/", "/it-staff-augmentation/", "/it-consulting/",
    "/blog/indigenetech-joins-ccib/",
    "/blog/guide-to-mobile-app-development/",
    "/blog/how-certified-indigenous-business-teams-build-enterprise-software/",
    "/blog/how-indigenous-owned-businesses-can-build-scalable-mobile-apps/",
    "/blog/guide-to-indigenous-owned-and-operated-businesses/",
    "/blog/indigenous-owned-and-operated-tech-businesses/",
    "/blog/how-to-showcase-your-indigenous-business-to-a-global-market/",
    "/blog/indigenous-tech-solutions-shaping-the-future-of-innovation/",
    "/blog/digital-tools-empowering-indigenous-communities-entrepreneurs/",
    "/blog/indigenous-owned-business/",
    "/blog/how-technology-is-helping-indigenous-businesses-grow/",
    "/blog/erp-for-economic-development-corporations/",
    "/blog/data-governance-questions-technology-vendor/",
    "/blog/indigenous-owned-software-partner-checklist/",
    "/blog/ai-readiness-indigenous-organizations/",
    "/blog/erp-modernization-planning/",
}
SITE = re.compile(r"^https?://(www\.)?indigenetech\.ca", re.I)

ALLOWED_TAGS = {"p", "h2", "h3", "ul", "ol", "li", "table", "thead", "tbody", "tr", "th", "td",
                "a", "strong", "em", "code", "blockquote", "br"}
ALLOWED_ATTRS = {"a": {"href", "target", "rel"}}
BLOCK_LEVEL = {"p", "h2", "h3", "ul", "ol", "table", "blockquote"}
BANNED = [
    "in today's fast-paced", "in today’s fast-paced", "in conclusion", "game-changer", "game changer",
    "revolutionize", "unlock the power", "delve", "cutting-edge", "ever-evolving", "look no further",
    "unleash", "supercharge", "in the realm of", "it's no secret", "it’s no secret", "seamlessly",
    "harness the power", "elevate your", "rapidly evolving", "digital landscape", "the future is here",
    "revolutionary", "unprecedented", "it's not just about", "it’s not just about", "next-gen",
    "future-ready", "empower your business to thrive",
]
# Keyword stuffing seen on the current site; one mention of an exact name can be fine, repetition is not.
STUFFING = ["certified aboriginal business", "aboriginal business and indigenous business",
            "indigenous technology solutions", "indigenous owned and operated business"]
US_TO_CA = {"color": "colour", "behavior": "behaviour", "favor": "favour", "labor": "labour",
            "honor": "honour", "neighbor": "neighbour", "center": "centre", "catalog": "catalogue",
            "defense": "defence", "modeling": "modelling", "traveling": "travelling", "canceled": "cancelled",
            "labeled": "labelled", "fulfill": "fulfil"}
UK_TO_CA = {"organisation": "organization", "organise": "organize", "optimise": "optimize",
            "optimisation": "optimization", "summarise": "summarize", "prioritise": "prioritize",
            "analyse": "analyze", "recognise": "recognize", "minimise": "minimize", "maximise": "maximize",
            "customise": "customize", "standardise": "standardize", "centralise": "centralize",
            "authorise": "authorize", "authorisation": "authorization", "categorise": "categorize"}
STAT = re.compile(r"\d[\d,.]*\s?(%|percent\b|x\b|×)|[$£€]\s?\d|\b\d+\s?(hours?|days?|weeks?|minutes?)\s+(saved|faster|less|of time)", re.I)

errors, warnings = [], []
def err(m): errors.append(m)
def warn(m): warnings.append(m)


class Walker(HTMLParser):
    """Collects top-level elements, headings and links, and flags disallowed markup."""

    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.stack, self.top, self.headings, self.links = [], [], [], []
        self.cur_text, self.cur_links, self.cur_tag = [], [], None
        self.comments, self.loose_text = [], []

    def handle_starttag(self, tag, attrs):
        if tag not in ALLOWED_TAGS:
            err("<%s> is not allowed (see the HTML format section)" % tag)
        for k, v in attrs:
            if k not in ALLOWED_ATTRS.get(tag, set()):
                err("attribute %s=%r on <%s> is not allowed (no classes, styles or ids)" % (k, (v or "")[:30], tag))
        if tag == "a":
            href = dict(attrs).get("href", "")
            self.links.append(href)
            if self.stack:
                self.cur_links.append(href)
            if self.cur_tag == "h2":
                err("link inside an H2: H2s must be plain text (the theme builds the table of contents from them)")
        if tag in ("strong", "em", "code") and self.cur_tag == "h2":
            err("<%s> inside an H2: H2s must be plain text" % tag)
        if not self.stack:
            if tag not in BLOCK_LEVEL:
                err("<%s> at top level: wrap text in <p>, lists in <ul>/<ol>" % tag)
            self.cur_tag, self.cur_text, self.cur_links = tag, [], []
        if tag == "br":
            return
        self.stack.append(tag)

    def handle_endtag(self, tag):
        if tag == "br":
            return
        if not self.stack or self.stack[-1] != tag:
            err("mismatched </%s> (open: %s)" % (tag, "/".join(self.stack) or "none"))
            if tag in self.stack:
                while self.stack and self.stack.pop() != tag:
                    pass
            return
        self.stack.pop()
        if not self.stack:
            text = " ".join("".join(self.cur_text).split())
            self.top.append((self.cur_tag, text, list(self.cur_links)))
            if self.cur_tag in ("h2", "h3"):
                self.headings.append((int(self.cur_tag[1]), text))
            self.cur_tag = None

    def handle_data(self, data):
        if self.stack:
            self.cur_text.append(data)
        elif data.strip():
            self.loose_text.append(data.strip())

    def handle_comment(self, data):
        self.comments.append((data, bool(self.stack)))


def check_faq(comment):
    m = re.fullmatch(r"\s*wp:rank-math/faq-block\s+(\{.*\})\s*/\s*", comment, re.S)
    if not m:
        err("only the self-closing Rank Math FAQ block comment is allowed: <!-- wp:rank-math/faq-block {...} /-->")
        return 0, 0, []
    try:
        data = json.loads(m.group(1))
    except ValueError as e:
        err("FAQ block JSON is invalid: %s" % e)
        return 0, 0, []
    qs, ids, words, links = data.get("questions", []), set(), 0, []
    for q in qs:
        for k in ("id", "title", "content"):
            if not str(q.get(k, "")).strip():
                err("FAQ question missing %s: %r" % (k, str(q.get("title", ""))[:50]))
        if q.get("visible") is not True:
            err('FAQ question needs "visible": true: %r' % str(q.get("title", ""))[:50])
        if not re.fullmatch(r"[a-z0-9\-]+", str(q.get("id", ""))):
            err("FAQ id must be lowercase letters, digits and hyphens: %r" % q.get("id"))
        if q.get("id") in ids:
            err("duplicate FAQ id %r" % q.get("id"))
        ids.add(q.get("id"))
        content = str(q.get("content", ""))
        links += re.findall(r'href="([^"]+)"', content)
        txt = html.unescape(re.sub(r"<[^>]+>", " ", str(q.get("title", "")) + " " + content))
        words += len(txt.split())
        if STAT.search(txt) and not re.search(r'href="https?://', content):
            warn("number with no linked source in FAQ answer: %r" % txt.strip()[:90])
    return len(qs), words, links


def main(path):
    src = open(path, encoding="utf-8").read()
    if re.search(r"<h1[\s>]", src, re.I):
        err("H1 found: the theme prints the title as the only H1; the body must not have one")
    if re.search(r"<script", src, re.I):
        err("<script> found: don't paste JSON-LD into the body (the editor wraps it in <p> and breaks it); use the Rank Math FAQ block")
    if re.search(r"style\s*=|class\s*=", src.split("<!-- wp:rank-math/faq-block")[0]):
        err("inline style or class attribute found")
    if "\u00a0" in src or "\u200b" in src or "&nbsp;" in src:
        warn(" , non-breaking or zero-width space found: use normal spaces")
    body_lines = src.split("<!-- wp:rank-math/faq-block")[0].splitlines()
    for ln in body_lines:
        s = ln.strip()
        if s and not s.startswith("<"):
            err("line starts with text, not a tag: %r (the Classic editor turns line breaks inside an element into <br>; keep each element on one line)" % s[:60])
            break

    w = Walker()
    w.feed(src)
    w.close()
    if w.stack:
        err("unclosed elements at end: %s" % "/".join(w.stack))
    for t in w.loose_text:
        err("text outside any element: %r (wrap it in <p>)" % t[:70])

    faq_q, faq_words, faq_links = 0, 0, []
    for c, nested in w.comments:
        if nested:
            err("comment inside an element; the FAQ block must stand alone")
        n, fw, fl = check_faq(c)
        faq_q += n
        faq_words += fw
        faq_links += fl
    if len(w.comments) > 1:
        err("more than one block comment; use a single FAQ block")
    if w.comments and not src.rstrip().endswith("/-->"):
        err("the FAQ block must be the last thing in the post")

    for tag, text, _ in w.top:
        if tag == "p" and not text:
            err("empty paragraph")
    if not w.top or w.top[0][0] != "p":
        err("the post must start with an intro paragraph")
    h2 = [t for l, t in w.headings if l == 2]
    if not w.headings:
        err("no headings")
    else:
        if w.headings[0][0] != 2:
            err("first heading must be an H2")
        if len(h2) < 3:
            warn("%d H2s: the theme only builds a table of contents with 3 or more" % len(h2))
        elif len(h2) > 11:
            warn("%d H2 sections (aim for 5 to 9)" % len(h2))
        dupes = sorted({t for t in h2 if h2.count(t) > 1})
        if dupes:
            err("duplicate H2 text: %s (the table of contents anchors would collide)" % ", ".join(dupes))
        for l, t in w.headings:
            if not t:
                err("empty H%d" % l)
            if len(t) > 80:
                warn("long heading (%d chars): %r" % (len(t), t[:60]))
    if faq_q == 0:
        warn("no Rank Math FAQ block: fine only if an FAQ would not genuinely help")
    elif not 3 <= faq_q <= 8:
        warn("%d FAQ questions (aim for 4 to 6)" % faq_q)

    all_links = w.links + faq_links
    internal = [h for h in all_links if h.startswith("/") or SITE.match(h)]
    external = [h for h in all_links if h.startswith("http") and not SITE.match(h)]
    for h in internal:
        if SITE.match(h):
            warn("absolute internal link %s: use the relative path so it also works on staging" % h)
        p = SITE.sub("", h).split("#")[0].split("?")[0] or "/"
        if not p.endswith("/"):
            err("internal link %s has no trailing slash (it redirects)" % h)
        elif p not in KNOWN_PATHS:
            err("internal link to unknown path %s (use exact paths from the Site reference)" % h)
    for h in all_links:
        if not (h.startswith("/") or h.startswith("https://") or h.startswith("http://") or h.startswith("mailto:")):
            err("link with an unusable href: %r" % h)
        if "utm_source=chatgpt.com" in h:
            err("tracking leftover utm_source=chatgpt.com in %s: link the clean URL" % h[:80])
    n_int = len(set(internal))
    if not 3 <= n_int <= 8:
        warn("%d distinct internal links (aim for 3 to 6)" % n_int)
    if not external:
        warn("no external links: link the key sources you relied on")

    words = faq_words
    for tag, text, links in w.top:
        words += len(text.split())
        if tag in ("p", "ul", "ol", "table", "blockquote") and STAT.search(text):
            if not any(h.startswith("http") for h in links):
                warn("number with no linked source in the same %s: %r" % (tag, text[:90]))
    plain = " ".join(t for _, t, _ in w.top).lower()
    for phrase in BANNED:
        if phrase in plain:
            warn("filler phrase %r" % phrase)
    for phrase in STUFFING:
        n = plain.count(phrase)
        if n > 1:
            err("keyword stuffing: %r appears %d times" % (phrase, n))
    official = plain
    for name in ("council for aboriginal business", "aboriginal business association",
                 "aboriginal economic development corporation capacity", "aboriginal affairs"):
        official = official.replace(name, "")
    if re.search(r"\baboriginal\b", official):
        warn("'Aboriginal': prefer 'Indigenous' or the specific Nation, unless it is part of an official name or a quoted law")
    n_ind = len(re.findall(r"\bindigenous\b", plain))
    if words and n_ind / max(words, 1) > 0.015:
        warn("'Indigenous' used %d times in ~%d words: use it where it carries meaning, not as a keyword" % (n_ind, words))
    for us, ca in US_TO_CA.items():
        if re.search(r"\b%s(s|ed|ing|al|ally)?\b" % us, plain):
            warn("US spelling %r: the site uses Canadian %r" % (us, ca))
    for uk, ca in UK_TO_CA.items():
        if re.search(r"\b%s(s|d|r|rs|ing|al|ally)?\b" % uk, plain):
            warn("British spelling %r: the site uses Canadian %r" % (uk, ca))
    if re.search(r"\b(our client|one of our clients|we helped|case study:|client results)\b", plain):
        warn("possible client claim: only real, user-confirmed client stories may be used")
    if re.search(r"\b(partnered with|in partnership with|endorsed by|on behalf of the community)\b", plain):
        warn("partnership or endorsement wording: only use if the website already states it")
    if words < 900:
        warn("about %d words: below every format's range (explainers start at 900)" % words)
    elif words > 3000:
        warn("about %d words: above every format's range (3,000 max); cut padding" % words)

    print("Checked %s: ~%d words, %d H2, %d H3, %d internal / %d external links, %d FAQ questions, 'Indigenous' x%d"
          % (path, words, len(h2), len([1 for l, _ in w.headings if l == 3]),
             n_int, len(set(external)), faq_q, n_ind))
    for e in errors:
        print("ERROR   " + e)
    for x in warnings:
        print("WARNING " + x)
    if not errors and not warnings:
        print("OK")
    return 1 if errors else 0


if __name__ == "__main__":
    if len(sys.argv) != 2:
        sys.exit(__doc__)
    sys.exit(main(sys.argv[1]))
