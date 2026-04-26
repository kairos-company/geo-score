# GEO Score Methodology

This document explains how GEO Score is calculated, why each family is weighted the way it is, what was deliberately excluded, and how the scoring model will evolve.

---

## Scoring Formula

GEO Score evaluates 32 binary criteria. Each criterion either passes or fails -- there are no partial scores.

```
raw_score = sum of points for all passed criteria
normalized_score = round(raw_score / 76 * 100)
```

- **Maximum raw score**: 76 points
- **Normalized score**: 0 to 100

### Example

A site passes 24 of 32 criteria, accumulating 55 raw points:

```
normalized = round(55 / 76 * 100) = 72
```

This site scores **72/100** -- rated "Good."

### Score Tiers

| Range | Rating | Interpretation |
|-------|--------|----------------|
| 80--100 | Excellent | Well prepared for AI engines |
| 60--79 | Good | Some improvements will increase visibility |
| 30--59 | Needs work | Several criteria need attention |
| 0--29 | Critical | Largely invisible to AI engines |

---

## Weight Justification by Family

### JSON-LD -- 25 pts (33% of total)

JSON-LD is the highest-weighted family because structured data is the primary machine-readable knowledge layer on the web. Google's Knowledge Graph consumes JSON-LD directly. When an LLM retrieval system fetches a page, structured data provides unambiguous entity relationships, authorship, citations, and topic declarations that free-text paragraphs cannot.

The 10 criteria in this family cover:
- **Knowledge declaration** (D1--D4): `@graph`, `knowsAbout`, `sameAs` to Wikidata, `isBasedOn` -- these establish what entities exist and how they relate.
- **Citability** (D5--D6): `citation` and `speakable` -- these signal which content is quotable and how.
- **Authorship** (D7--D8): `Person` with `memberOf` and visible byline -- E-E-A-T signals that reinforce trustworthiness for both search engines and LLMs.
- **Freshness** (D9): `dateModified` within 12 months -- stale content is deprioritized by retrieval systems.
- **Validity** (D10): parseable JSON-LD -- broken markup is worse than no markup.

### Bot Access -- 18 pts (24% of total)

If AI crawlers are blocked, nothing else matters. A site with perfect structured data but `Disallow: /` for GPTBot will never enter ChatGPT's retrieval corpus. This family is the gatekeeper.

GPTBot, ClaudeBot, and PerplexityBot each carry 4 points because they represent the three largest AI retrieval systems. CCBot and Google-Extended carry 2 points each -- CCBot feeds Common Crawl (used by many training pipelines) and Google-Extended controls Gemini's access. The `X-Robots-Tag: noai` check (CR9) catches server-level blocks that robots.txt alone wouldn't reveal.

### Infrastructure -- 10 pts (13% of total)

AI retrieval systems crawl at scale. Slow servers get deprioritized or timed out. HTTPS is a baseline trust signal. HTTP/2+ matters for connection efficiency during bulk crawls. These are not GEO-specific criteria -- they are web fundamentals -- but failing them degrades AI discoverability just as it degrades SEO.

TTFB carries the most weight (3 pts) because retrieval pipelines have strict timeout budgets. A 2-second TTFB may cause the fetcher to abandon the request entirely.

### HTML Structure -- 8 pts (11% of total)

LLMs parse HTML to extract content. Clean heading hierarchy, semantic tags, alt text, and descriptive links make extraction reliable. A page with 4 H1 tags, no semantic markup, and "click here" links forces the model to guess at structure -- and guessing leads to hallucination or omission.

Each criterion is weighted 1--2 points because these are individually small signals, but collectively they determine whether a page's content can be accurately extracted.

### Crawlability -- 7 pts (9% of total)

`robots.txt` and sitemap declaration are table stakes. `llms.txt` (3 pts) is weighted highest in this family because it is a GEO-specific signal -- a dedicated machine-readable description of the site designed for LLM consumption. Its adoption among major tech companies (Anthropic, Cloudflare, Vercel) suggests growing importance.

### Semantic Signals -- 6 pts (8% of total)

Citations, statistics, and FAQ schema are content-level signals that the Princeton GEO study identified as correlated with higher LLM citation rates. `blockquote` and inline citations (E1, 3 pts) carry the most weight because they provide explicit source attribution -- exactly what a citing LLM needs.

### GEO Signals -- 2 pts (3% of total)

These are emerging standards with no confirmed adoption in LLM retrieval pipelines. They carry minimal weight to avoid penalizing sites that haven't adopted them yet, while rewarding early adopters. As adoption data becomes available, these weights may increase.

---

## What Was Excluded

### JS Rendering (B1--B4, 12 pts in the full audit)

Four criteria require a headless Chromium browser:

| Code | Criterion | What it measures |
|------|-----------|------------------|
| B1 | SSR ratio | % of content visible in raw HTML vs. after JS execution |
| B2 | Content without JS | Does meaningful content exist when JS is disabled? |
| B3 | Blocking modals | Do cookie banners or popups obscure content on load? |
| B4 | Time to content | How long until the main content is rendered? |

**Why excluded:** Bundling Chromium (or requiring Puppeteer/Playwright) would make GEO Score impossible to run as a lightweight `php` CLI command. The dependency footprint would increase from zero to hundreds of megabytes.

### Domain Authority (DA, 12 pts in the full audit)

| Code | Criterion | What it measures |
|------|-----------|------------------|
| DA | Backlink authority score | Domain strength based on backlink profile |

**Why excluded:** Authority scoring requires access to a proprietary backlink database. No free, open-source data source provides reliable domain authority metrics. Including this would either require an API key (breaking the "zero dependencies" principle) or produce unreliable results.

### Impact on Scoring

The full Kairos audit uses 76 + 12 + 12 = 100 raw points. GEO Score uses 76. The normalization formula adjusts: a perfect GEO Score is still 100/100.

---

## Alignment with Daily Assistant

GEO Score uses the same criterion codes as the [Daily Assistant](https://kairos-platform.com/daily-assistant.html) module:

- **CR1--CR9**: identical checks and weights
- **A1--A5**: identical checks and weights
- **C1--C6**: identical checks and weights
- **D1--D10**: identical checks and weights
- **E1--E3**: identical checks and weights
- **G1--G2**: identical checks and weights

Daily Assistant adds:
- **B1--B4**: JS rendering (headless browser)
- **DA**: domain authority (backlink API)
- **Multi-page crawl**: GEO Score audits one URL; Daily Assistant crawls entire sites
- **Daily monitoring**: scheduled re-scans with trend tracking
- **Competitive benchmarking**: compare scores across competitors

If you run GEO Score and Daily Assistant on the same URL, the 32 shared criteria will produce identical pass/fail results.

---

## Versioning

GEO Score criteria will evolve as AI retrieval standards mature. Changes will follow semantic versioning:

- **Patch** (e.g., 1.0.1): bug fixes in checkers, no scoring changes
- **Minor** (e.g., 1.1.0): new criteria added, existing weights unchanged
- **Major** (e.g., 2.0.0): weight redistribution, criteria removed or fundamentally changed

Planned evolutions:
- **Content-Signal header check** -- when the IETF draft reaches RFC status
- **Agent skills discovery** -- when Cloudflare's `/agent.json` or `.well-known/agent.json` gains adoption
- **llms-full.txt** -- extended LLM-readable format with page-level descriptions
- **Weight recalibration** -- as empirical data on LLM retrieval preferences becomes available

---

## Academic References

1. Aggarwal, P., et al. (2023). *GEO: Generative Engine Optimization.* arXiv:2311.09735. Princeton University, Georgia Tech, IIT Delhi, Allen Institute for AI.
   - Establishes that content-level optimization strategies (citations, statistics, fluency) measurably improve visibility in generative engine responses.

2. Nottingham, M. (2017). *RFC 8288 -- Web Linking.* IETF.
   - Foundation for machine-readable link relations used in `llms.txt` and structured data.

3. Polli, R., Wilde, E. (2024). *RFC 9727 -- Well-Known URI for API Catalog.* IETF.
   - Establishes the `.well-known` pattern for machine-discoverable resource catalogs.

4. Content Signals Working Group. (2025). *Content Signals: Expressing Content Usage Preferences.* IETF Draft.
   - Proposed standard for declaring AI content usage preferences via HTTP headers and meta tags.

5. Cloudflare. (2025). *IsItAgentReady: Agent Readiness Testing.*
   - Industry benchmark for evaluating website readiness for AI agent interaction.
