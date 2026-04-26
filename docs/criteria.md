# GEO Score Criteria Reference

Complete documentation for all 32 criteria. Each entry includes what is checked, why it matters for LLM discoverability, how to fix a failure, and the relevant specification or study.

---

## Crawlability (7 pts)

Can AI crawlers find your content?

### CR1 -- robots.txt present (2 pts)

- **Scope:** Sitewide
- **Check:** HTTP GET on `/robots.txt` returns status 200.
- **Why it matters:** `robots.txt` is the first file any crawler reads. AI retrieval systems (GPTBot, ClaudeBot, PerplexityBot) check it before fetching any page. A missing robots.txt forces crawlers to make assumptions about access permissions. Some crawlers may proceed cautiously; others may skip the site.
- **How to fix:** Create a `/robots.txt` file at your domain root. At minimum:
  ```
  User-agent: *
  Allow: /
  ```
- **Reference:** [RFC 9309 -- Robots Exclusion Protocol](https://www.rfc-editor.org/rfc/rfc9309)

### CR2 -- Sitemap declared in robots.txt (2 pts)

- **Scope:** Sitewide
- **Check:** `robots.txt` contains a `Sitemap:` directive pointing to a valid URL.
- **Why it matters:** A sitemap tells crawlers which URLs exist and when they were last modified. Without it, crawlers must discover pages by following links -- slower and incomplete. AI retrieval systems use sitemaps to prioritize fresh content.
- **How to fix:** Add to your `robots.txt`:
  ```
  Sitemap: https://yourdomain.com/sitemap.xml
  ```
  Ensure the sitemap URL returns valid XML.
- **Reference:** [sitemaps.org protocol](https://www.sitemaps.org/protocol.html)

### CR3 -- llms.txt present and well-formed (3 pts)

- **Scope:** Sitewide
- **Check:** HTTP GET on `/llms.txt` returns status 200 and the file contains structured content.
- **Why it matters:** `llms.txt` is a machine-readable file designed specifically for LLM consumption. It provides a concise, structured overview of the site -- what it is, what it offers, and where to find key content. Anthropic, Cloudflare, Vercel, and others already publish theirs.
- **How to fix:** Create `/llms.txt` following the [llms.txt specification](https://llmstxt.org/). Include a title line, description, and links to key pages.
- **Reference:** [llmstxt.org](https://llmstxt.org/)

---

## Bot Access (18 pts)

Are AI bots allowed to crawl your site?

### CR4 -- GPTBot allowed (4 pts)

- **Scope:** Sitewide
- **Check:** `robots.txt` does not contain `User-agent: GPTBot` with `Disallow: /`.
- **Why it matters:** GPTBot is OpenAI's crawler used for ChatGPT's retrieval pipeline and training. Blocking GPTBot means your content cannot appear in ChatGPT responses. Given ChatGPT's 883M+ user base, this is the single highest-impact bot access decision.
- **How to fix:** Remove any `Disallow: /` rule under `User-agent: GPTBot`. You can selectively disallow specific paths while keeping the rest accessible.
- **Reference:** [OpenAI -- GPTBot documentation](https://platform.openai.com/docs/bots/gptbot)

### CR5 -- ClaudeBot allowed (4 pts)

- **Scope:** Sitewide
- **Check:** `robots.txt` does not contain `User-agent: ClaudeBot` with `Disallow: /`.
- **Why it matters:** ClaudeBot is Anthropic's crawler. Blocking it prevents your content from appearing in Claude's responses. Claude is increasingly used as a search and research tool in enterprise contexts.
- **How to fix:** Remove any `Disallow: /` rule under `User-agent: ClaudeBot`.
- **Reference:** [Anthropic -- ClaudeBot documentation](https://docs.anthropic.com/en/docs/about-claude/models)

### CR6 -- PerplexityBot allowed (4 pts)

- **Scope:** Sitewide
- **Check:** `robots.txt` does not contain `User-agent: PerplexityBot` with `Disallow: /`.
- **Why it matters:** Perplexity is a search engine built on LLM retrieval. It fetches, reads, and cites web pages in real time. Blocking PerplexityBot removes your site from Perplexity's answer pipeline entirely.
- **How to fix:** Remove any `Disallow: /` rule under `User-agent: PerplexityBot`.
- **Reference:** [Perplexity -- Bot documentation](https://docs.perplexity.ai/guides/how-to-manage-your-online-presence-with-perplexity)

### CR7 -- CCBot allowed (2 pts)

- **Scope:** Sitewide
- **Check:** `robots.txt` does not block `CCBot`.
- **Why it matters:** CCBot crawls for Common Crawl, the largest open web corpus. Many LLM training datasets are derived from Common Crawl. Blocking CCBot reduces the likelihood your content appears in training data, which affects how well LLMs "know" your domain.
- **How to fix:** Remove any `Disallow: /` rule under `User-agent: CCBot`.
- **Reference:** [Common Crawl](https://commoncrawl.org/)

### CR8 -- Google-Extended allowed (2 pts)

- **Scope:** Sitewide
- **Check:** `robots.txt` does not block `Google-Extended`.
- **Why it matters:** `Google-Extended` controls whether Google can use your content for Gemini and AI Overviews. Blocking it opts you out of Google's AI features while still allowing regular search indexing.
- **How to fix:** Remove any `Disallow: /` rule under `User-agent: Google-Extended`.
- **Reference:** [Google -- Google-Extended documentation](https://developers.google.com/search/docs/crawling-indexing/overview-google-crawlers#google-extended)

### CR9 -- No noai in X-Robots-Tag (2 pts)

- **Scope:** Sitewide
- **Check:** HTTP response headers do not contain `X-Robots-Tag: noai` or `X-Robots-Tag: noimageai`.
- **Why it matters:** `X-Robots-Tag: noai` is a server-level directive that tells AI crawlers not to use the content. Unlike robots.txt (which controls access), this header controls usage after access. Some CDNs and security plugins add this header by default.
- **How to fix:** Check your server configuration, CDN settings, and any security plugins. Remove `noai` or `noimageai` from `X-Robots-Tag` headers.
- **Reference:** [Google -- Robots meta tag and X-Robots-Tag](https://developers.google.com/search/docs/crawling-indexing/robots-meta-tag)

---

## Infrastructure (10 pts)

Is your server fast and secure enough for AI retrieval?

### A1 -- TTFB < 600ms (3 pts)

- **Scope:** Sitewide
- **Check:** Time to first byte is under 600 milliseconds.
- **Why it matters:** AI retrieval systems crawl thousands of pages per query cycle. Slow servers get deprioritized or timed out. A TTFB over 600ms suggests the server may be too slow for reliable bulk retrieval. Search engines also use TTFB as a ranking factor.
- **How to fix:** Enable server-side caching, use a CDN, optimize database queries, upgrade hosting if necessary. Static sites naturally have low TTFB.
- **Reference:** [web.dev -- Time to First Byte](https://web.dev/articles/ttfb)

### A2 -- Compression (gzip/brotli) (2 pts)

- **Scope:** Sitewide
- **Check:** HTTP response includes `Content-Encoding: gzip` or `Content-Encoding: br`.
- **Why it matters:** Compression reduces transfer size by 60--80%. AI crawlers fetching thousands of pages benefit massively from compression. Uncompressed responses waste bandwidth and increase crawl time.
- **How to fix:** Enable gzip or Brotli compression in your web server configuration. Most modern servers (Apache, Nginx) support this natively.
- **Reference:** [MDN -- Content-Encoding](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Content-Encoding)

### A3 -- HTTPS valid (2 pts)

- **Scope:** Sitewide
- **Check:** The site serves content over HTTPS with a valid TLS certificate.
- **Why it matters:** HTTPS is a baseline trust signal. AI retrieval systems may deprioritize or skip HTTP-only sites. Browsers mark HTTP sites as "Not Secure," which also affects user trust when AI responses link to your pages.
- **How to fix:** Install a TLS certificate (Let's Encrypt is free). Configure your server to redirect HTTP to HTTPS.
- **Reference:** [Let's Encrypt](https://letsencrypt.org/)

### A4 -- HTTP/2 or HTTP/3 (2 pts)

- **Scope:** Sitewide
- **Check:** Server supports HTTP/2 or HTTP/3 protocol.
- **Why it matters:** HTTP/2 and HTTP/3 enable multiplexing, header compression, and faster connection setup. AI crawlers benefit from these improvements when fetching multiple resources from the same domain.
- **How to fix:** Most modern hosting providers support HTTP/2 by default. Check your server configuration. HTTP/3 requires QUIC support.
- **Reference:** [RFC 9113 -- HTTP/2](https://www.rfc-editor.org/rfc/rfc9113)

### A5 -- Security headers (HSTS/CSP) (1 pt)

- **Scope:** Sitewide
- **Check:** Response includes `Strict-Transport-Security` or `Content-Security-Policy` headers.
- **Why it matters:** Security headers signal a well-maintained site. While AI crawlers don't directly evaluate security posture, these headers correlate with professional infrastructure that is more likely to be reliable and trustworthy.
- **How to fix:** Add headers in your server configuration:
  ```
  Strict-Transport-Security: max-age=31536000; includeSubDomains
  Content-Security-Policy: default-src 'self'
  ```
  Test carefully -- CSP can break functionality if misconfigured.
- **Reference:** [MDN -- Strict-Transport-Security](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Strict-Transport-Security)

---

## HTML Structure (8 pts)

Can LLMs parse your page structure accurately?

### C1 -- Single H1 tag (2 pts)

- **Scope:** Per-page
- **Check:** The page contains exactly one `<h1>` element.
- **Why it matters:** The H1 is the primary topic signal for the page. Multiple H1 tags create ambiguity about what the page is about. LLMs use heading structure to determine the main topic and subtopics for extraction and citation.
- **How to fix:** Ensure each page has exactly one `<h1>`. Use `<h2>` through `<h6>` for subsections.
- **Reference:** [WCAG -- Headings and Labels](https://www.w3.org/WAI/WCAG21/Understanding/headings-and-labels.html)

### C2 -- Heading hierarchy (no skips) (2 pts)

- **Scope:** Per-page
- **Check:** Heading levels do not skip (e.g., no H1 followed directly by H3 without an H2).
- **Why it matters:** A clean heading hierarchy creates an implicit outline. LLMs use this outline to understand content structure. Skipped levels suggest disorganized content and make it harder for models to identify section boundaries.
- **How to fix:** Audit your heading levels. Every H3 should be preceded by an H2, every H4 by an H3, and so on.
- **Reference:** [W3C -- Heading hierarchy](https://www.w3.org/WAI/tutorials/page-structure/headings/)

### C3 -- Semantic HTML5 tags (1 pt)

- **Scope:** Per-page
- **Check:** The page uses at least one of: `<article>`, `<section>`, `<nav>`, `<main>`, or `<aside>`.
- **Why it matters:** Semantic tags explicitly communicate content roles. `<main>` tells the parser where the primary content is. `<article>` marks a self-contained piece. `<nav>` marks navigation. Without these, the LLM must infer structure from div nesting and class names -- less reliable.
- **How to fix:** Wrap your primary content in `<main>`, use `<article>` for blog posts or standalone content, `<nav>` for navigation, and `<section>` for thematic groups.
- **Reference:** [MDN -- HTML5 Semantic Elements](https://developer.mozilla.org/en-US/docs/Glossary/Semantics#semantic_elements)

### C4 -- Image alt text >= 90% (1 pt)

- **Scope:** Per-page
- **Check:** At least 90% of `<img>` elements have non-empty `alt` attributes.
- **Why it matters:** LLMs cannot see images (yet). Alt text is the only textual representation of visual content. Missing alt text means the LLM has a blind spot on your page. The 90% threshold allows for decorative images where empty alt is intentional.
- **How to fix:** Add descriptive `alt` attributes to all content images. Use `alt=""` for purely decorative images (this is valid and does not fail the check).
- **Reference:** [WCAG -- Non-text Content](https://www.w3.org/WAI/WCAG21/Understanding/non-text-content.html)

### C5 -- Descriptive link text (1 pt)

- **Scope:** Per-page
- **Check:** No anchor elements use only "click here," "read more," "here," or "learn more" as their text content.
- **Why it matters:** LLMs extract links and their text to understand relationships between pages. "Click here" tells the model nothing about the destination. "Read our methodology" tells it exactly what it will find.
- **How to fix:** Replace generic link text with descriptive text. Instead of `<a href="/method">click here</a>`, use `<a href="/method">read our scoring methodology</a>`.
- **Reference:** [WCAG -- Link Purpose](https://www.w3.org/WAI/WCAG21/Understanding/link-purpose-in-context.html)

### C6 -- Structured lists (1 pt)

- **Scope:** Per-page
- **Check:** The page uses `<ul>`, `<ol>`, or `<dl>` elements for list content.
- **Why it matters:** Lists are a common format for LLM-generated answers. If your source content uses proper list markup, LLMs can extract and reproduce the structure faithfully. Lists created with line breaks and dashes are harder to parse.
- **How to fix:** Use `<ul>` for unordered lists, `<ol>` for ordered/numbered lists, and `<dl>` for definition lists. Avoid simulating lists with `<br>` or `<p>` tags.
- **Reference:** [MDN -- HTML List Elements](https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/ul)

---

## JSON-LD (25 pts)

Do you declare structured knowledge that machines can extract?

### D1 -- JSON-LD with @graph (4 pts)

- **Scope:** Per-page
- **Check:** The page contains a `<script type="application/ld+json">` block with an `@graph` array.
- **Why it matters:** `@graph` allows you to declare multiple entities (Organization, Person, WebPage, Article) in a single structured block. This is the richest way to express entity relationships. Google's Knowledge Graph reads it directly. LLM retrieval systems can extract unambiguous entity data from it.
- **How to fix:** Add JSON-LD to your page:
  ```html
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      { "@type": "Organization", "name": "Your Company", ... },
      { "@type": "WebPage", "name": "Page Title", ... }
    ]
  }
  </script>
  ```
- **Reference:** [Schema.org -- JSON-LD](https://schema.org/docs/datamodel.html)

### D2 -- knowsAbout property (3 pts)

- **Scope:** Per-page
- **Check:** JSON-LD includes a `knowsAbout` property on a `Person` or `Organization` entity.
- **Why it matters:** `knowsAbout` explicitly declares topical expertise. Instead of forcing an LLM to infer what your organization knows about, you state it directly. This is the structured-data equivalent of a topic authority signal.
- **How to fix:** Add `knowsAbout` to your Organization or Person schema:
  ```json
  {
    "@type": "Organization",
    "knowsAbout": ["SEO", "Generative Engine Optimization", "AI Search"]
  }
  ```
- **Reference:** [Schema.org -- knowsAbout](https://schema.org/knowsAbout)

### D3 -- sameAs Wikidata link (3 pts)

- **Scope:** Per-page
- **Check:** JSON-LD includes a `sameAs` property with a URL pointing to `wikidata.org`.
- **Why it matters:** Wikidata is the structured knowledge base behind Wikipedia. Linking your entity to Wikidata via `sameAs` establishes an unambiguous identity connection. Knowledge Graphs use these links for entity disambiguation. LLMs trained on Wikipedia data can resolve the connection.
- **How to fix:** Create a Wikidata entry for your organization (if eligible), then add:
  ```json
  {
    "@type": "Organization",
    "sameAs": ["https://www.wikidata.org/wiki/Q12345"]
  }
  ```
- **Reference:** [Schema.org -- sameAs](https://schema.org/sameAs)

### D4 -- isBasedOn property (3 pts)

- **Scope:** Per-page
- **Check:** JSON-LD includes an `isBasedOn` property linking to source material.
- **Why it matters:** `isBasedOn` explicitly declares the sources behind your content. This is a provenance signal -- it tells retrieval systems that your content is grounded in verifiable sources, not fabricated. It aligns with E-E-A-T principles.
- **How to fix:** Add `isBasedOn` to your Article or WebPage schema:
  ```json
  {
    "@type": "Article",
    "isBasedOn": "https://arxiv.org/abs/2311.09735"
  }
  ```
- **Reference:** [Schema.org -- isBasedOn](https://schema.org/isBasedOn)

### D5 -- citation property (2 pts)

- **Scope:** Per-page
- **Check:** JSON-LD includes a `citation` property.
- **Why it matters:** The `citation` property provides structured bibliographic references. LLMs that cite sources can use these references to provide attribution. It also signals academic rigor and verifiability.
- **How to fix:** Add `citation` to your Article schema:
  ```json
  {
    "@type": "Article",
    "citation": [
      {
        "@type": "ScholarlyArticle",
        "name": "GEO: Generative Engine Optimization",
        "url": "https://arxiv.org/abs/2311.09735"
      }
    ]
  }
  ```
- **Reference:** [Schema.org -- citation](https://schema.org/citation)

### D6 -- speakable markup (2 pts)

- **Scope:** Per-page
- **Check:** JSON-LD includes a `speakable` property with CSS selectors or XPaths.
- **Why it matters:** `speakable` identifies which sections of a page are most suitable for text-to-speech or direct quotation. It was designed for voice assistants, but the same signal tells LLMs which content is most "quotable" -- concise, self-contained, and factual.
- **How to fix:** Add `speakable` to your WebPage or Article schema:
  ```json
  {
    "@type": "WebPage",
    "speakable": {
      "@type": "SpeakableSpecification",
      "cssSelector": [".article-summary", "h1"]
    }
  }
  ```
- **Reference:** [Schema.org -- speakable](https://schema.org/speakable)

### D7 -- Person with memberOf (2 pts)

- **Scope:** Per-page
- **Check:** JSON-LD contains a `Person` entity with a `memberOf` property linking to an `Organization`.
- **Why it matters:** Linking a Person to an Organization via `memberOf` establishes institutional affiliation. This is an E-E-A-T signal: the author is not anonymous but belongs to a known entity. Knowledge Graphs use this to build entity relationships.
- **How to fix:** Add `memberOf` to your Person schema:
  ```json
  {
    "@type": "Person",
    "name": "Jane Doe",
    "memberOf": {
      "@type": "Organization",
      "name": "Your Company"
    }
  }
  ```
- **Reference:** [Schema.org -- memberOf](https://schema.org/memberOf)

### D8 -- Person schema + visible byline (2 pts)

- **Scope:** Per-page
- **Check:** A `Person` entity exists in JSON-LD AND a matching author name is visible in the page's HTML content.
- **Why it matters:** JSON-LD alone is invisible to users. A visible byline confirms that the structured data is truthful. This cross-validation between markup and visible content is a trust signal for both search engines and AI retrieval systems.
- **How to fix:** Ensure every article has both: (1) a `Person` entity in JSON-LD with the author's name, and (2) a visible byline in the HTML (e.g., "By Jane Doe").
- **Reference:** [Google -- Article structured data](https://developers.google.com/search/docs/appearance/structured-data/article)

### D9 -- dateModified < 12 months (2 pts)

- **Scope:** Per-page
- **Check:** JSON-LD contains a `dateModified` property with a date within the last 12 months.
- **Why it matters:** Freshness is a retrieval signal. Pages with stale `dateModified` values may be deprioritized. LLMs prefer current information. A page last modified 3 years ago on a fast-moving topic will be treated as potentially outdated.
- **How to fix:** Update the `dateModified` in your JSON-LD whenever you make meaningful content changes. Do not fake dates -- update content genuinely.
- **Reference:** [Schema.org -- dateModified](https://schema.org/dateModified)

### D10 -- Valid JSON-LD syntax (2 pts)

- **Scope:** Per-page
- **Check:** All `<script type="application/ld+json">` blocks parse as valid JSON without syntax errors.
- **Why it matters:** Invalid JSON-LD is ignored entirely. A single missing comma or unclosed bracket means all your structured data is invisible. Worse than having no JSON-LD at all, because you think you have it.
- **How to fix:** Validate your JSON-LD with [Google's Rich Results Test](https://search.google.com/test/rich-results) or [Schema.org Validator](https://validator.schema.org/). Common errors: trailing commas, unescaped quotes, missing brackets.
- **Reference:** [JSON specification](https://www.json.org/)

---

## Semantic Signals (6 pts)

Does your content signal authority and verifiability?

### E1 -- Citations / blockquote (3 pts)

- **Scope:** Per-page
- **Check:** The page contains `<blockquote>`, `<cite>`, or inline citation patterns.
- **Why it matters:** The Princeton GEO study found that content with explicit citations is more likely to be cited by generative engines. Blockquotes and `<cite>` elements provide structured attribution that LLMs can extract and verify.
- **How to fix:** When referencing external sources, use `<blockquote>` for quoted text and `<cite>` for source attribution. Inline citations (e.g., "(Smith, 2023)") also count.
- **Reference:** [GEO: Generative Engine Optimization](https://arxiv.org/abs/2311.09735) -- Section on citation optimization

### E2 -- Statistical density >= 1/200 words (2 pts)

- **Scope:** Per-page
- **Check:** The body text contains at least one number or statistic per 200 words.
- **Why it matters:** The Princeton GEO study identified statistical density as a positive signal for LLM citation. Numbers and statistics make content more concrete, verifiable, and quotable. "Revenue grew 340%" is more citable than "revenue grew significantly."
- **How to fix:** Include specific numbers, percentages, dates, and measurements in your content. Replace vague qualifiers with concrete data points.
- **Reference:** [GEO: Generative Engine Optimization](https://arxiv.org/abs/2311.09735) -- Section on statistical optimization

### E3 -- FAQPage schema (1 pt)

- **Scope:** Per-page
- **Check:** JSON-LD includes a `FAQPage` type with `Question` and `Answer` pairs.
- **Why it matters:** FAQ schema provides pre-formatted question-answer pairs. LLMs answering user questions can extract these directly. Google displays FAQ rich results. The question-answer format aligns naturally with how users query AI assistants.
- **How to fix:** Add FAQPage structured data:
  ```json
  {
    "@type": "FAQPage",
    "mainEntity": [
      {
        "@type": "Question",
        "name": "What is GEO?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "GEO is Generative Engine Optimization..."
        }
      }
    ]
  }
  ```
- **Reference:** [Google -- FAQ structured data](https://developers.google.com/search/docs/appearance/structured-data/faqpage)

---

## GEO Signals (2 pts)

Are you adopting emerging AI-readiness standards?

### G1 -- Extended llms.txt (## sections) (1 pt)

- **Scope:** Sitewide
- **Check:** The `/llms.txt` file contains markdown-style `##` section headers, indicating an extended, well-structured description.
- **Why it matters:** A minimal `llms.txt` with just a title and URL is better than nothing, but an extended version with sections (e.g., `## About`, `## Products`, `## Documentation`) provides richer context for LLMs. Early adopters like Anthropic and Cloudflare use the extended format.
- **How to fix:** Expand your `llms.txt` with `##` sections describing different aspects of your site:
  ```
  # Your Site Name

  > Brief description

  ## About
  Company description...

  ## Products
  - [Product A](https://...)
  - [Product B](https://...)
  ```
- **Reference:** [llmstxt.org -- Extended format](https://llmstxt.org/)

### G2 -- LLMs.txt referenced in robots.txt (1 pt)

- **Scope:** Sitewide
- **Check:** `robots.txt` contains a reference or link to `/llms.txt`.
- **Why it matters:** Cross-referencing `llms.txt` from `robots.txt` ensures crawlers that read `robots.txt` (which is all of them) discover the LLM-specific file. Without this reference, a crawler must know to look for `llms.txt` independently.
- **How to fix:** Add a comment or directive in your `robots.txt`:
  ```
  # LLMs: see /llms.txt for AI-readable site description
  # https://yourdomain.com/llms.txt
  ```
- **Reference:** [llmstxt.org](https://llmstxt.org/)
