# GEO Score FAQ

Frequently asked questions about GEO Score -- what it is, how it works, and where it fits in the AI-readability landscape.

---

### What is GEO Score?

GEO Score is a free, open-source CLI tool that audits any website against 32 criteria measuring AI-readiness. It checks whether your site is discoverable, parseable, and citable by AI language models like ChatGPT, Claude, Gemini, and Perplexity. You get a score from 0 to 100 with per-criterion pass/fail results and actionable recommendations.

---

### How is the score calculated?

Each of the 32 criteria has a point value. When a criterion passes, its points are added to the raw score. The maximum raw score is 76 points. The final score is normalized to 0--100:

```
score = round(raw_points / 76 * 100)
```

There are no partial scores -- each criterion either passes (full points) or fails (zero points). See [methodology.md](methodology.md) for the full breakdown.

---

### Why 32 criteria and not more?

GEO Score includes every criterion from the full Kairos audit that can be checked with a single HTTP request and HTML parsing -- no headless browser, no third-party API keys, no paid data sources. This constraint keeps the tool lightweight (PHP + cURL + DOM, zero dependencies) while covering the vast majority of actionable signals.

Two families are excluded:

- **JS Rendering** (4 criteria, 12 pts) -- requires Chromium to measure SSR ratio, content-without-JS, blocking modals, and time-to-content.
- **Domain Authority** (1 criterion, 12 pts) -- requires a proprietary backlink API.

These are available in [Daily Assistant](https://kairos-platform.com/daily-assistant.html).

---

### Does a high score guarantee AI citations?

No. A high GEO Score means your site's infrastructure is well-prepared for AI retrieval -- crawlers can access it, bots are allowed, structured data is present, and content is parseable. But citations also depend on:

- **Content relevance** -- is your content the best answer to the query?
- **Content quality** -- is it accurate, well-written, and authoritative?
- **Domain reputation** -- does the LLM's training data include positive signals about your domain?
- **Query context** -- does the user's question align with your content?

GEO Score optimizes the infrastructure layer. Content quality and relevance are your responsibility. Think of it like SEO: technical SEO (fast server, clean markup, valid schema) is necessary but not sufficient for ranking. You also need great content.

---

### What's the difference with Cloudflare's IsItAgentReady?

[IsItAgentReady](https://isitagentready.com/) and GEO Score overlap on some checks (robots.txt, bot access, HTTPS) but differ in scope and philosophy:

| Aspect | GEO Score | IsItAgentReady |
|--------|-----------|----------------|
| **Focus** | AI discoverability and citability | Agent-readiness (API, tools, capabilities) |
| **Criteria** | 32 across 7 families | Varies; focused on agent interaction |
| **JSON-LD depth** | 10 criteria (knowsAbout, sameAs, citation, speakable...) | Minimal structured data checks |
| **Semantic signals** | Citations, statistics, FAQ schema | Not covered |
| **LLM-specific files** | llms.txt (presence + quality) | llms.txt, agent.json |
| **Agent skills** | Not yet (planned) | Core focus |
| **Output** | Numeric score + per-criterion results | Readiness checklist |

The two tools are complementary. IsItAgentReady focuses on whether AI agents can interact with your site (API discovery, tool use). GEO Score focuses on whether AI retrieval systems can read, understand, and cite your content.

---

### Can I add custom criteria?

The criteria are defined in `criteria.php`. You can add new entries by following the existing pattern:

```php
'XX1' => [
    'family'  => 'your_family',
    'name'    => 'Your criterion name',
    'points'  => 2,
    'scope'   => 'sitewide',  // or 'per-page'
],
```

You will also need to implement the corresponding check in the main scoring logic. We welcome PRs for new criteria -- please open an issue first to discuss the rationale, include a reference to a specification or study, and propose a point value.

---

### Why PHP?

Pragmatic reasons:

1. **Zero dependencies.** PHP ships with cURL and DOM extensions enabled. No `npm install`, no `composer require`, no virtual environment. Download one file, run it.
2. **Universal hosting.** PHP runs on virtually every shared hosting plan, VPS, and CI/CD runner. The barrier to entry is as low as possible.
3. **Same stack as the web version.** The online GEO Score tool on kairos-platform.com runs the same scoring logic server-side. One codebase, two interfaces.
4. **Performance is fine.** The bottleneck is network I/O (fetching the target URL), not computation. PHP handles this workload comfortably.

If community demand exists, we are open to ports in other languages. The criteria definitions in `criteria.php` are designed to be easy to translate to any language.

---

### How often should I run GEO Score?

- **After any structural change**: new CMS, redesign, migration, robots.txt update, JSON-LD changes.
- **Monthly**: to catch regressions (e.g., a plugin update that blocks GPTBot, a CDN change that adds `X-Robots-Tag: noai`).
- **After publishing new content**: to verify per-page criteria (heading hierarchy, alt text, JSON-LD validity).

For automated monitoring, [Daily Assistant](https://kairos-platform.com/daily-assistant.html) runs the full audit daily and alerts you to regressions.

---

### Does GEO Score store or transmit my data?

No. GEO Score runs entirely on your machine. It fetches the target URL (just like a browser would) and analyzes the response locally. No data is sent to any server. No analytics, no tracking, no telemetry.

The online version at kairos-platform.com processes the scan server-side and caches the result per domain for 30 minutes (a "Re-scan now" button forces a fresh fetch within that window). No personal data is collected; only the URL, score, and per-check results are stored to power the cache.

---

### Does GEO Score read all `<script type="application/ld+json">` blocks, or only the first one?

All of them. The auditor iterates through every `<script type="application/ld+json">` element in the page, parses each one, and runs every JSON-LD check (D1--D10, E3) recursively across the full set. Properties nested inside `@graph` arrays, `mainEntity`, or any other depth are also detected.

If a JSON-LD criterion is reported as missing while you can see the property in `view-source:`, the most common causes are:

1. **The block fails JSON parsing.** A trailing comma, an unescaped quote, or a stray comment will cause `json_decode` to skip the entire block. Validate each block with `php -r "json_decode(file_get_contents('block.json'), true); echo json_last_error_msg();"` or any online JSON validator.
2. **The property is rendered client-side.** GEO Score uses cURL, not a headless browser. JSON-LD injected by JavaScript after page load is invisible to the auditor (and to most LLM crawlers). Render it server-side or use SSR.
3. **The page exceeds 2 MB.** HTML is truncated at 2 MB to prevent OOM; JSON-LD past that point is dropped. This is rare but possible on heavy pages with inlined CSS/JS.
4. **You're hitting a cached result on the online tool.** See the previous question for cache behavior.

---

### My score is low. Where should I start?

Priority order for maximum impact:

1. **Bot Access (CR4--CR9):** If AI bots are blocked, nothing else matters. Fix this first.
2. **Crawlability (CR1--CR3):** Ensure robots.txt, sitemap, and llms.txt are present.
3. **JSON-LD (D1, D10):** Add valid JSON-LD with `@graph`. Start with Organization and WebPage types.
4. **HTML Structure (C1--C2):** Fix heading hierarchy -- single H1, no skipped levels.
5. **Infrastructure (A1--A3):** TTFB under 600ms, compression enabled, HTTPS valid.

Then iterate on the remaining criteria. Each point matters, but the items above have the highest point values and the most fundamental impact.

---

### Can I use GEO Score in CI/CD?

Yes. Use the `--json` flag to get machine-readable output:

```bash
php geo-score.php https://example.com --json
```

You can pipe this into `jq` or parse it in your pipeline to fail builds below a threshold:

```bash
SCORE=$(php geo-score.php https://example.com --json | jq '.score')
if [ "$SCORE" -lt 60 ]; then
  echo "GEO Score too low: $SCORE"
  exit 1
fi
```

---

### Is GEO Score affiliated with the Princeton GEO study?

No. GEO Score is built by [Kairos Company](https://kairos-platform.com). The name "GEO" refers to Generative Engine Optimization, a term coined by the [Princeton/Georgia Tech/IIT Delhi/Allen Institute study](https://arxiv.org/abs/2311.09735) (2023). We use the term with attribution. Our tool tests infrastructure-level criteria; the study tested content-level strategies. The two are complementary.
