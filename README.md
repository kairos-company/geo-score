# GEO Score

**Free AI-readability audit for any website.**

32 criteria across 7 families measure how discoverable, parseable, and citable your site is by ChatGPT, Claude, Gemini, and Perplexity.

[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/releases/8_1_0.php)
[![License: MIT](https://img.shields.io/badge/License-MIT-green)](LICENSE)
[![Criteria](https://img.shields.io/badge/Criteria-32-blue)](#the-32-criteria)
[![GitHub Stars](https://img.shields.io/github/stars/kairos-company/geo-score?style=flat&color=yellow)](https://github.com/kairos-company/geo-score/stargazers)
[![GitHub Forks](https://img.shields.io/github/forks/kairos-company/geo-score?style=flat&color=blue)](https://github.com/kairos-company/geo-score/network/members)
[![Last Commit](https://img.shields.io/github/last-commit/kairos-company/geo-score)](https://github.com/kairos-company/geo-score/commits/main)
[![Issues](https://img.shields.io/github/issues/kairos-company/geo-score)](https://github.com/kairos-company/geo-score/issues)

---

## Sample output

```text
$ php geo-score.php https://example.com

  GEO Score: 93/100
  Domain:   example.com
  Duration: 132ms

  Crawlability          7/7   ████████████████████ 100%
  Bot Access           18/18  ████████████████████ 100%
  Infrastructure       10/10  ████████████████████ 100%
  HTML Structure        8/8   ████████████████████ 100%
  JSON-LD              22/25  ██████████████████░░  88%
  Semantic              4/6   █████████████░░░░░░░  67%
  GEO Signals           2/2   ████████████████████ 100%

  ✓ CR1  2/2  robots.txt present
  ✓ CR2  2/2  Sitemap declared
  ✓ CR3  3/3  llms.txt present
  ✓ CR4  4/4  GPTBot allowed
  ✓ CR5  4/4  ClaudeBot allowed
  ...
  ✗ D3   0/3  sameAs Wikidata
              → No sameAs link to Wikidata. Linking to your Wikidata
                entity helps LLMs disambiguate your organization.
  ...
  ✗ E2   0/2  Statistical density
              → Low density of statistics. Adding numbers, percentages,
                and data points makes your content more citable by LLMs.
```

Run it on your own site in a single command — see [Quick Start](#quick-start).

---

## Table of Contents

- [What is GEO?](#what-is-geo)
- [Quick Start](#quick-start)
- [Requirements](#requirements)
- [The 32 Criteria](#the-32-criteria)
- [Scoring](#scoring)
- [What We Deliberately Excluded](#what-we-deliberately-excluded)
- [What We Don't Know Yet](#what-we-dont-know-yet)
- [Use as a Library](#use-as-a-library)
- [Online Version](#online-version)
- [References](#references)
- [Contributing](#contributing)
- [License](#license)

---

## What is GEO?

**GEO -- Generative Engine Optimization** -- is the practice of making websites discoverable, citable, and recommendable by AI language models. Where SEO targets search engine crawlers and ranking algorithms, GEO targets the retrieval and generation pipelines of systems like ChatGPT, Claude, Gemini, and Perplexity. The goal is the same -- visibility -- but the audience is fundamentally different: a language model that reads, understands, and synthesizes your content before presenting it to a human.

**Why it matters now.** ChatGPT surpassed 883 million users. Perplexity is growing rapidly as a search replacement. Google's AI Overviews are live in most markets, synthesizing answers directly from indexed content. A growing share of "searches" never reach a traditional results page -- the AI answers the question inline. If your site cannot be parsed, understood, and cited by these systems, you are invisible to an expanding segment of information retrieval.

**GEO and SEO are complementary, not competing.** SEO ensures crawlers can index your pages and ranking signals push you to the top. GEO ensures language models can extract structured knowledge from your pages and choose to cite you. A page that ranks #1 on Google but has no structured data, no semantic markup, and blocks AI crawlers will be ignored by ChatGPT. Conversely, a page optimized for LLMs but invisible to Google won't be in the retrieval corpus at all. The two disciplines reinforce each other.

---

## Quick Start

```bash
# Scan any website
php geo-score.php https://example.com

# JSON output for CI/CD pipelines
php geo-score.php https://example.com --json

# French tips and recommendations
php geo-score.php https://example.com --lang=fr
```

---

## Requirements

- **PHP 8.1+**
- **cURL extension** (enabled by default on most installations)
- **DOM extension** (libxml -- enabled by default on most installations)

---

## The 32 Criteria

GEO Score evaluates 32 criteria organized into 7 families. Each criterion has a point value reflecting its relative importance for AI discoverability.

```mermaid
pie title 76 points distributed across 7 families
    "JSON-LD" : 25
    "Bot Access" : 18
    "Infrastructure" : 10
    "HTML Structure" : 8
    "Crawlability" : 7
    "Semantic Signals" : 6
    "GEO Signals" : 2
```

### Crawlability (7 pts) -- Can AI crawlers find your content?

| Code | Criterion | Points | What it checks |
|------|-----------|--------|----------------|
| CR1 | robots.txt present | 2 | HTTP 200 on `/robots.txt` |
| CR2 | Sitemap declared in robots.txt | 2 | `Sitemap:` directive exists in robots.txt |
| CR3 | llms.txt present and well-formed | 3 | HTTP 200 on `/llms.txt` with valid structure |

### Bot Access (18 pts) -- Are AI bots allowed to crawl?

| Code | Criterion | Points | What it checks |
|------|-----------|--------|----------------|
| CR4 | GPTBot allowed | 4 | robots.txt does not `Disallow: /` for `GPTBot` |
| CR5 | ClaudeBot allowed | 4 | robots.txt does not `Disallow: /` for `ClaudeBot` |
| CR6 | PerplexityBot allowed | 4 | robots.txt does not `Disallow: /` for `PerplexityBot` |
| CR7 | CCBot allowed | 2 | robots.txt does not block `CCBot` (Common Crawl) |
| CR8 | Google-Extended allowed | 2 | robots.txt does not block `Google-Extended` (Gemini training) |
| CR9 | No noai in X-Robots-Tag | 2 | HTTP headers do not contain `X-Robots-Tag: noai` or `noimageai` |

### Infrastructure (10 pts) -- Is your server fast and secure enough?

| Code | Criterion | Points | What it checks |
|------|-----------|--------|----------------|
| A1 | TTFB < 600ms | 3 | Time to first byte under 600 milliseconds |
| A2 | Compression (gzip/brotli) | 2 | Response uses `Content-Encoding: gzip` or `br` |
| A3 | HTTPS valid | 2 | Valid TLS certificate, no errors |
| A4 | HTTP/2 or HTTP/3 | 2 | Server supports HTTP/2 or HTTP/3 protocol |
| A5 | Security headers (HSTS/CSP) | 1 | `Strict-Transport-Security` or `Content-Security-Policy` present |

### HTML Structure (8 pts) -- Can LLMs parse your page structure?

| Code | Criterion | Points | What it checks |
|------|-----------|--------|----------------|
| C1 | Single H1 tag | 2 | Exactly one `<h1>` element on the page |
| C2 | Heading hierarchy (no skips) | 2 | No skipped heading levels (e.g., H1 to H3 without H2) |
| C3 | Semantic HTML5 tags | 1 | Uses `<article>`, `<section>`, `<nav>`, `<main>`, or `<aside>` |
| C4 | Image alt text >= 90% | 1 | At least 90% of `<img>` elements have non-empty `alt` attributes |
| C5 | Descriptive link text | 1 | No "click here" or "read more" as sole anchor text |
| C6 | Structured lists | 1 | Uses `<ul>`, `<ol>`, or `<dl>` for list content |

### JSON-LD (25 pts) -- Do you declare structured knowledge?

| Code | Criterion | Points | What it checks |
|------|-----------|--------|----------------|
| D1 | JSON-LD with @graph | 4 | `<script type="application/ld+json">` containing `@graph` |
| D2 | knowsAbout property | 3 | JSON-LD includes `knowsAbout` on a Person or Organization |
| D3 | sameAs Wikidata link | 3 | `sameAs` array includes a `wikidata.org` URL |
| D4 | isBasedOn property | 3 | JSON-LD includes `isBasedOn` linking to source material |
| D5 | citation property | 2 | JSON-LD includes `citation` references |
| D6 | speakable markup | 2 | JSON-LD includes `speakable` with CSS selectors or XPaths |
| D7 | Person with memberOf | 2 | Person schema includes `memberOf` linking to an Organization |
| D8 | Person schema + visible byline | 2 | Person in JSON-LD and a matching visible author byline in HTML |
| D9 | dateModified < 12 months | 2 | `dateModified` exists and is within the last 12 months |
| D10 | Valid JSON-LD syntax | 2 | JSON-LD parses without syntax errors |

### Semantic Signals (6 pts) -- Does your content signal authority?

| Code | Criterion | Points | What it checks |
|------|-----------|--------|----------------|
| E1 | Citations / blockquote | 3 | Uses `<blockquote>`, `<cite>`, or inline citations |
| E2 | Statistical density >= 1/200 words | 2 | At least one number/statistic per 200 words of body text |
| E3 | FAQPage schema | 1 | JSON-LD includes `FAQPage` type with `Question`/`Answer` pairs |

### GEO Signals (2 pts) -- Are you adopting emerging AI-readiness standards?

| Code | Criterion | Points | What it checks |
|------|-----------|--------|----------------|
| G1 | Extended llms.txt (## sections) | 1 | `llms.txt` contains markdown-style `##` section headers |
| G2 | LLMs.txt referenced in robots.txt | 1 | robots.txt contains a reference or link to `/llms.txt` |

---

## Scoring

- **Raw score**: sum of all passed criteria (maximum 76 points)
- **Normalized score**: `round(raw / 76 * 100)` -- a score out of 100

### Score tiers

| Range | Rating | Interpretation |
|-------|--------|----------------|
| 80--100 | Excellent | Your site is well prepared for AI engines |
| 60--79 | Good | Some improvements will boost your AI visibility |
| 30--59 | Needs work | Several criteria need attention |
| 0--29 | Critical | Your site is largely invisible to AI engines |

---

## What We Deliberately Excluded

Two families from the full Kairos audit are excluded from GEO Score:

- **JS Rendering** (B1--B4, 12 pts) -- Requires a headless browser (Chromium) to measure SSR ratio, content visibility without JavaScript, blocking modals, and time-to-content. This dependency would make GEO Score impossible to run as a lightweight CLI tool.

- **Domain Authority** (DA, 12 pts) -- Requires access to backlink authority APIs to measure link-based domain strength. This is a paid, proprietary data source that cannot be bundled in an open-source tool.

These criteria are available in [Daily Assistant](https://kairos-platform.com/daily-assistant.html), which runs the full 40+ criteria audit with daily monitoring, headless rendering, and authority scoring.

---

## What We Don't Know Yet

Transparency matters. Here is what remains unproven or uncertain:

- **No proof of direct causation.** We don't have evidence that these criteria directly cause LLM citations. The [Princeton GEO study](https://arxiv.org/abs/2311.09735) tested content-level strategies (fluency, citations, statistics). GEO Score tests the infrastructure layer. The two complement each other, but the causal chain from infrastructure to citation is not proven end-to-end.

- **llms.txt adoption is circumstantial.** No LLM has publicly confirmed it uses `llms.txt` in its retrieval pipeline. Adoption is growing -- Anthropic, Cloudflare, and Vercel publish their own -- but the signal that LLMs actively consume these files during retrieval is circumstantial, not confirmed.

- **Content-Signal is an IETF draft.** The Content Signals specification is not a ratified standard. There is no guarantee that AI companies will implement or respect it.

- **JSON-LD properties may not be parsed by LLMs.** Properties like `knowsAbout`, `isBasedOn`, `citation`, and `speakable` are read by Google's Knowledge Graph. We have no evidence that ChatGPT, Claude, or Perplexity parse them during retrieval. We test for them because they are the best available proxy for structured knowledge representation.

- **This is an empirical bet.** We implement the standards that the most credible actors are converging toward -- before definitive proof exists. The alternative is to wait for proof and arrive late. We chose to move early and be transparent about the uncertainty.

---

## Use as a Library

```php
require_once 'geo-score.php';

$result = geoScore('https://example.com', 'en');

echo $result['score'];    // 73
echo $result['domain'];   // example.com

foreach ($result['checks'] as $check) {
    echo $check['key'] . ': ' . ($check['passed'] ? 'PASS' : 'FAIL') . "\n";
}
```

The `geoScore()` function returns an associative array:

```php
[
    'score'   => 73,          // Normalized 0-100
    'raw'     => 55,          // Raw points out of 76
    'max'     => 76,          // Maximum possible
    'domain'  => 'example.com',
    'url'     => 'https://example.com',
    'checks'  => [            // Array of 32 check results
        [
            'key'    => 'CR1',
            'name'   => 'robots.txt present',
            'family' => 'crawlability',
            'points' => 2,
            'passed' => true,
            'tip'    => '...',
        ],
        // ...
    ],
]
```

---

## Online Version

Try GEO Score without installing anything:

- **English**: [kairos-platform.com/geo-score.html](https://kairos-platform.com/geo-score.html)
- **French**: [kairos-platform.com/fr/geo-score.html](https://kairos-platform.com/fr/geo-score.html)

For the full 40+ criteria audit with JS rendering analysis, domain authority scoring, multi-page crawl, and daily monitoring:

- **Daily Assistant**: [kairos-platform.com/daily-assistant.html](https://kairos-platform.com/daily-assistant.html)

---

## References

- [GEO: Generative Engine Optimization](https://arxiv.org/abs/2311.09735) -- Princeton / Georgia Tech / IIT Delhi / Allen Institute, 2023
- [IsItAgentReady](https://isitagentready.com/) -- Cloudflare's agent-readiness test suite
- [RFC 8288 -- Web Linking](https://www.rfc-editor.org/rfc/rfc8288)
- [RFC 9727 -- Well-Known URI for API Catalog](https://www.rfc-editor.org/rfc/rfc9727)
- [Content Signals](https://contentsignals.org/) -- IETF draft for AI content usage preferences
- [llms.txt](https://llmstxt.org/) -- Machine-readable site description for LLMs
- [Agent Skills Discovery](https://agentskills.io/) -- Cloudflare's agent skills RFC

---

## Contributing

PRs are welcome for:

- **New criteria** -- with justification and references to a spec, RFC, or empirical study
- **Weight adjustments** -- with data supporting the change
- **New bot user-agents** -- as AI companies launch new crawlers
- **Bug fixes** -- in checkers or scoring logic
- **Translations** -- tips are already available in EN/FR; more languages welcome

Please open an issue first for new criteria or weight changes so we can discuss the rationale before implementation.

---

## License

MIT -- see [LICENSE](LICENSE)

---

## About

Built by [Kairos Company](https://kairos-platform.com) -- SEO and GEO as one discipline.
