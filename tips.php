<?php
/**
 * GEO Score — Bilingual tips (EN/FR) for 32 criteria
 * Each criterion has: name, family, pass tip, fail tip
 */
return [

    // ─── Crawlability ────────────────────────────────────────────────────────

    'CR1' => [
        'family' => 'crawlability',
        'name' => ['en' => 'robots.txt present', 'fr' => 'robots.txt présent'],
        'pass' => [
            'en' => 'Your robots.txt is accessible. AI crawlers can discover your crawl directives.',
            'fr' => 'Votre robots.txt est accessible. Les crawlers IA peuvent lire vos directives.',
        ],
        'fail' => [
            'en' => 'No robots.txt found. Without it, AI crawlers have no directives and may crawl unpredictably.',
            'fr' => 'Aucun robots.txt trouvé. Sans lui, les crawlers IA n\'ont aucune directive et peuvent crawler de manière imprévisible.',
        ],
    ],

    'CR2' => [
        'family' => 'crawlability',
        'name' => ['en' => 'Sitemap declared', 'fr' => 'Sitemap déclaré'],
        'pass' => [
            'en' => 'Your sitemap is declared in robots.txt. AI crawlers can discover all your pages efficiently.',
            'fr' => 'Votre sitemap est déclaré dans le robots.txt. Les crawlers IA peuvent découvrir toutes vos pages efficacement.',
        ],
        'fail' => [
            'en' => 'No Sitemap directive found in robots.txt. Declare it so AI crawlers can discover your full site structure.',
            'fr' => 'Aucune directive Sitemap trouvée dans le robots.txt. Déclarez-la pour que les crawlers IA découvrent la structure complète de votre site.',
        ],
    ],

    'CR3' => [
        'family' => 'crawlability',
        'name' => ['en' => 'llms.txt present', 'fr' => 'llms.txt présent'],
        'pass' => [
            'en' => 'Your llms.txt is accessible and well-formed. LLMs can read a structured description of your site in one request.',
            'fr' => 'Votre llms.txt est accessible et bien formé. Les LLM peuvent lire une description structurée de votre site en une seule requête.',
        ],
        'fail' => [
            'en' => 'No llms.txt found. This file gives AI models a machine-readable summary of your site. See llmstxt.org.',
            'fr' => 'Aucun llms.txt trouvé. Ce fichier donne aux modèles IA un résumé lisible de votre site. Voir llmstxt.org.',
        ],
    ],

    // ─── Bot Access ──────────────────────────────────────────────────────────

    'CR4' => [
        'family' => 'bots',
        'name' => ['en' => 'GPTBot allowed', 'fr' => 'GPTBot autorisé'],
        'pass' => [
            'en' => 'GPTBot is allowed. ChatGPT can crawl and cite your content in AI-generated answers.',
            'fr' => 'GPTBot est autorisé. ChatGPT peut crawler et citer votre contenu dans ses réponses.',
        ],
        'fail' => [
            'en' => 'GPTBot is blocked in your robots.txt. ChatGPT cannot crawl your site — your content won\'t appear in its answers.',
            'fr' => 'GPTBot est bloqué dans votre robots.txt. ChatGPT ne peut pas crawler votre site — votre contenu n\'apparaîtra pas dans ses réponses.',
        ],
    ],

    'CR5' => [
        'family' => 'bots',
        'name' => ['en' => 'ClaudeBot allowed', 'fr' => 'ClaudeBot autorisé'],
        'pass' => [
            'en' => 'ClaudeBot is allowed. Claude (Anthropic) can crawl and reference your content.',
            'fr' => 'ClaudeBot est autorisé. Claude (Anthropic) peut crawler et référencer votre contenu.',
        ],
        'fail' => [
            'en' => 'ClaudeBot is blocked in your robots.txt. Claude cannot access your site content.',
            'fr' => 'ClaudeBot est bloqué dans votre robots.txt. Claude ne peut pas accéder au contenu de votre site.',
        ],
    ],

    'CR6' => [
        'family' => 'bots',
        'name' => ['en' => 'PerplexityBot allowed', 'fr' => 'PerplexityBot autorisé'],
        'pass' => [
            'en' => 'PerplexityBot is allowed. Perplexity can crawl your site and include it in search results.',
            'fr' => 'PerplexityBot est autorisé. Perplexity peut crawler votre site et l\'inclure dans ses résultats.',
        ],
        'fail' => [
            'en' => 'PerplexityBot is blocked in your robots.txt. Perplexity cannot reference your content.',
            'fr' => 'PerplexityBot est bloqué dans votre robots.txt. Perplexity ne peut pas référencer votre contenu.',
        ],
    ],

    'CR7' => [
        'family' => 'bots',
        'name' => ['en' => 'CCBot allowed', 'fr' => 'CCBot autorisé'],
        'pass' => [
            'en' => 'CCBot (Common Crawl) is allowed. Your content is accessible to the largest open web corpus used by many AI models.',
            'fr' => 'CCBot (Common Crawl) est autorisé. Votre contenu est accessible au plus grand corpus web ouvert utilisé par de nombreux modèles IA.',
        ],
        'fail' => [
            'en' => 'CCBot is blocked. Common Crawl feeds many AI training datasets — blocking it reduces your visibility across multiple models.',
            'fr' => 'CCBot est bloqué. Common Crawl alimente de nombreux datasets d\'entraînement IA — le bloquer réduit votre visibilité sur plusieurs modèles.',
        ],
    ],

    'CR8' => [
        'family' => 'bots',
        'name' => ['en' => 'Google-Extended allowed', 'fr' => 'Google-Extended autorisé'],
        'pass' => [
            'en' => 'Google-Extended is allowed. Gemini and Google AI features can use your content.',
            'fr' => 'Google-Extended est autorisé. Gemini et les fonctionnalités IA de Google peuvent utiliser votre contenu.',
        ],
        'fail' => [
            'en' => 'Google-Extended is blocked. Gemini and Google AI Overviews cannot reference your content.',
            'fr' => 'Google-Extended est bloqué. Gemini et les AI Overviews de Google ne peuvent pas référencer votre contenu.',
        ],
    ],

    'CR9' => [
        'family' => 'bots',
        'name' => ['en' => 'No noai in X-Robots-Tag', 'fr' => 'Pas de noai dans X-Robots-Tag'],
        'pass' => [
            'en' => 'No restrictive X-Robots-Tag header found. AI bots are not blocked at the HTTP header level.',
            'fr' => 'Aucun header X-Robots-Tag restrictif trouvé. Les bots IA ne sont pas bloqués au niveau des headers HTTP.',
        ],
        'fail' => [
            'en' => 'X-Robots-Tag contains "noai" or "noimageai". This header blocks AI bots from using your content.',
            'fr' => 'X-Robots-Tag contient "noai" ou "noimageai". Ce header empêche les bots IA d\'utiliser votre contenu.',
        ],
    ],

    // ─── Infrastructure ──────────────────────────────────────────────────────

    'A1' => [
        'family' => 'infra',
        'name' => ['en' => 'TTFB < 600ms', 'fr' => 'TTFB < 600ms'],
        'pass' => [
            'en' => 'Fast server response. AI crawlers can fetch your pages efficiently.',
            'fr' => 'Réponse serveur rapide. Les crawlers IA peuvent récupérer vos pages efficacement.',
        ],
        'fail' => [
            'en' => 'Slow server response (TTFB > 600ms). AI crawlers may timeout or deprioritize slow sites.',
            'fr' => 'Réponse serveur lente (TTFB > 600ms). Les crawlers IA peuvent timeout ou dé-prioriser les sites lents.',
        ],
    ],

    'A2' => [
        'family' => 'infra',
        'name' => ['en' => 'Compression enabled', 'fr' => 'Compression activée'],
        'pass' => [
            'en' => 'gzip or Brotli compression is active. Pages are served efficiently to AI crawlers.',
            'fr' => 'La compression gzip ou Brotli est active. Les pages sont servies efficacement aux crawlers IA.',
        ],
        'fail' => [
            'en' => 'No compression detected. Enable gzip or Brotli to reduce page size for faster AI crawling.',
            'fr' => 'Aucune compression détectée. Activez gzip ou Brotli pour réduire la taille des pages.',
        ],
    ],

    'A3' => [
        'family' => 'infra',
        'name' => ['en' => 'HTTPS valid', 'fr' => 'HTTPS valide'],
        'pass' => [
            'en' => 'Your site is served over HTTPS. AI crawlers trust and prioritize secure connections.',
            'fr' => 'Votre site est servi en HTTPS. Les crawlers IA font confiance aux connexions sécurisées et les priorisent.',
        ],
        'fail' => [
            'en' => 'Your site is not served over HTTPS. Most AI crawlers deprioritize or skip insecure sites.',
            'fr' => 'Votre site n\'est pas servi en HTTPS. La plupart des crawlers IA dé-priorisent ou ignorent les sites non sécurisés.',
        ],
    ],

    'A4' => [
        'family' => 'infra',
        'name' => ['en' => 'HTTP/2 or HTTP/3', 'fr' => 'HTTP/2 ou HTTP/3'],
        'pass' => [
            'en' => 'Your server supports HTTP/2+. Faster multiplexed connections for AI crawlers.',
            'fr' => 'Votre serveur supporte HTTP/2+. Connexions multiplexées plus rapides pour les crawlers IA.',
        ],
        'fail' => [
            'en' => 'Your server uses HTTP/1.1. Upgrading to HTTP/2 improves crawl efficiency.',
            'fr' => 'Votre serveur utilise HTTP/1.1. Passer à HTTP/2 améliore l\'efficacité du crawl.',
        ],
    ],

    'A5' => [
        'family' => 'infra',
        'name' => ['en' => 'Security headers', 'fr' => 'Headers de sécurité'],
        'pass' => [
            'en' => 'Security headers (HSTS or CSP) are present. Signals a well-maintained site to AI systems.',
            'fr' => 'Les headers de sécurité (HSTS ou CSP) sont présents. Signal d\'un site bien maintenu pour les systèmes IA.',
        ],
        'fail' => [
            'en' => 'No HSTS or CSP headers found. Adding security headers signals site quality to AI crawlers.',
            'fr' => 'Aucun header HSTS ou CSP trouvé. Ajouter des headers de sécurité signale la qualité du site aux crawlers IA.',
        ],
    ],

    // ─── HTML Structure ──────────────────────────────────────────────────────

    'C1' => [
        'family' => 'html',
        'name' => ['en' => 'Single H1 tag', 'fr' => 'Balise H1 unique'],
        'pass' => [
            'en' => 'Your page has exactly one H1. LLMs use it as the primary topic signal.',
            'fr' => 'Votre page a exactement un H1. Les LLM l\'utilisent comme signal principal du sujet.',
        ],
        'fail' => [
            'en' => 'Your page has zero or multiple H1 tags. Use exactly one H1 to clearly signal the main topic to LLMs.',
            'fr' => 'Votre page a zéro ou plusieurs balises H1. Utilisez exactement un H1 pour signaler clairement le sujet principal aux LLM.',
        ],
    ],

    'C2' => [
        'family' => 'html',
        'name' => ['en' => 'Heading hierarchy', 'fr' => 'Hiérarchie des titres'],
        'pass' => [
            'en' => 'Your heading hierarchy is consistent (no level skipping). LLMs can parse your content structure correctly.',
            'fr' => 'Votre hiérarchie de titres est cohérente (pas de saut de niveau). Les LLM peuvent parser correctement la structure de votre contenu.',
        ],
        'fail' => [
            'en' => 'Heading levels are skipped (e.g., H1 → H3). Fix the hierarchy so LLMs can understand your content outline.',
            'fr' => 'Des niveaux de titres sont sautés (ex : H1 → H3). Corrigez la hiérarchie pour que les LLM comprennent le plan de votre contenu.',
        ],
    ],

    'C3' => [
        'family' => 'html',
        'name' => ['en' => 'Semantic HTML5 tags', 'fr' => 'Balises HTML5 sémantiques'],
        'pass' => [
            'en' => 'Semantic HTML5 elements found (<main>, <article>). LLMs can distinguish content from navigation.',
            'fr' => 'Éléments HTML5 sémantiques trouvés (<main>, <article>). Les LLM peuvent distinguer le contenu de la navigation.',
        ],
        'fail' => [
            'en' => 'No <main> or <article> tags found. Semantic HTML5 helps LLMs extract the relevant content from your page.',
            'fr' => 'Aucune balise <main> ou <article> trouvée. Le HTML5 sémantique aide les LLM à extraire le contenu pertinent de votre page.',
        ],
    ],

    'C4' => [
        'family' => 'html',
        'name' => ['en' => 'Image alt text ≥ 90%', 'fr' => 'Texte alt des images ≥ 90%'],
        'pass' => [
            'en' => 'Most images have alt text. LLMs use alt attributes to understand visual content.',
            'fr' => 'La plupart des images ont un texte alt. Les LLM utilisent les attributs alt pour comprendre le contenu visuel.',
        ],
        'fail' => [
            'en' => 'Too many images lack alt text. Add descriptive alt attributes so LLMs can understand your visual content.',
            'fr' => 'Trop d\'images manquent de texte alt. Ajoutez des attributs alt descriptifs pour que les LLM comprennent votre contenu visuel.',
        ],
    ],

    'C5' => [
        'family' => 'html',
        'name' => ['en' => 'Descriptive links', 'fr' => 'Liens descriptifs'],
        'pass' => [
            'en' => 'Your links use descriptive anchor text. LLMs can understand link context without reading surrounding text.',
            'fr' => 'Vos liens utilisent des ancres descriptives. Les LLM peuvent comprendre le contexte des liens sans lire le texte environnant.',
        ],
        'fail' => [
            'en' => 'Generic link text found ("click here", "read more"). Use descriptive anchors for better LLM comprehension.',
            'fr' => 'Textes de liens génériques trouvés ("cliquez ici", "en savoir plus"). Utilisez des ancres descriptives pour une meilleure compréhension par les LLM.',
        ],
    ],

    'C6' => [
        'family' => 'html',
        'name' => ['en' => 'Structured lists', 'fr' => 'Listes structurées'],
        'pass' => [
            'en' => 'Structured lists found (<ul>, <ol>, <dl>). LLMs parse list content more accurately than free-form text.',
            'fr' => 'Listes structurées trouvées (<ul>, <ol>, <dl>). Les LLM parsent le contenu en liste plus précisément que le texte libre.',
        ],
        'fail' => [
            'en' => 'No structured lists found. Use <ul>, <ol>, or <dl> to help LLMs parse enumerated content.',
            'fr' => 'Aucune liste structurée trouvée. Utilisez <ul>, <ol> ou <dl> pour aider les LLM à parser le contenu énuméré.',
        ],
    ],

    // ─── JSON-LD ─────────────────────────────────────────────────────────────

    'D1' => [
        'family' => 'jsonld',
        'name' => ['en' => 'JSON-LD @graph', 'fr' => 'JSON-LD @graph'],
        'pass' => [
            'en' => 'JSON-LD uses @graph structure. LLMs can parse multiple linked entities from a single structured data block.',
            'fr' => 'Le JSON-LD utilise la structure @graph. Les LLM peuvent parser plusieurs entités liées depuis un seul bloc de données structurées.',
        ],
        'fail' => [
            'en' => 'No JSON-LD @graph found. Using @graph lets you declare multiple entities (Organization, Person, WebPage) in one block.',
            'fr' => 'Aucun @graph JSON-LD trouvé. Utiliser @graph permet de déclarer plusieurs entités (Organization, Person, WebPage) en un seul bloc.',
        ],
    ],

    'D2' => [
        'family' => 'jsonld',
        'name' => ['en' => 'knowsAbout', 'fr' => 'knowsAbout'],
        'pass' => [
            'en' => 'knowsAbout property found. LLMs use this to understand what topics your organization is an authority on.',
            'fr' => 'Propriété knowsAbout trouvée. Les LLM utilisent cela pour comprendre sur quels sujets votre organisation fait autorité.',
        ],
        'fail' => [
            'en' => 'No knowsAbout in your JSON-LD. Add it to your Organization schema to declare your areas of expertise.',
            'fr' => 'Aucun knowsAbout dans votre JSON-LD. Ajoutez-le à votre schema Organization pour déclarer vos domaines d\'expertise.',
        ],
    ],

    'D3' => [
        'family' => 'jsonld',
        'name' => ['en' => 'sameAs Wikidata', 'fr' => 'sameAs Wikidata'],
        'pass' => [
            'en' => 'sameAs links to Wikidata found. This anchors your entity in the knowledge graph that LLMs rely on.',
            'fr' => 'Liens sameAs vers Wikidata trouvés. Cela ancre votre entité dans le graphe de connaissances utilisé par les LLM.',
        ],
        'fail' => [
            'en' => 'No sameAs link to Wikidata. Linking to your Wikidata entity helps LLMs disambiguate your organization.',
            'fr' => 'Aucun lien sameAs vers Wikidata. Lier votre entité Wikidata aide les LLM à désambiguïser votre organisation.',
        ],
    ],

    'D4' => [
        'family' => 'jsonld',
        'name' => ['en' => 'isBasedOn', 'fr' => 'isBasedOn'],
        'pass' => [
            'en' => 'isBasedOn property found. Citing sources in structured data strengthens your content\'s credibility for LLMs.',
            'fr' => 'Propriété isBasedOn trouvée. Citer des sources en données structurées renforce la crédibilité de votre contenu pour les LLM.',
        ],
        'fail' => [
            'en' => 'No isBasedOn found. Add source references in JSON-LD to signal content grounding to LLMs.',
            'fr' => 'Aucun isBasedOn trouvé. Ajoutez des références sources en JSON-LD pour signaler l\'ancrage factuel de votre contenu aux LLM.',
        ],
    ],

    'D5' => [
        'family' => 'jsonld',
        'name' => ['en' => 'citation', 'fr' => 'citation'],
        'pass' => [
            'en' => 'Citation property found in JSON-LD. LLMs use explicit citations as trust signals.',
            'fr' => 'Propriété citation trouvée dans le JSON-LD. Les LLM utilisent les citations explicites comme signaux de confiance.',
        ],
        'fail' => [
            'en' => 'No citation property in JSON-LD. Adding citations helps LLMs verify and trust your content.',
            'fr' => 'Aucune propriété citation dans le JSON-LD. Ajouter des citations aide les LLM à vérifier et faire confiance à votre contenu.',
        ],
    ],

    'D6' => [
        'family' => 'jsonld',
        'name' => ['en' => 'speakable', 'fr' => 'speakable'],
        'pass' => [
            'en' => 'Speakable markup found. Voice assistants and LLMs know which parts of your page are best suited for spoken answers.',
            'fr' => 'Balisage speakable trouvé. Les assistants vocaux et LLM savent quelles parties de votre page conviennent le mieux aux réponses vocales.',
        ],
        'fail' => [
            'en' => 'No speakable markup. Add it to help voice assistants and LLMs select the best excerpt to read aloud.',
            'fr' => 'Aucun balisage speakable. Ajoutez-le pour aider les assistants vocaux et LLM à sélectionner le meilleur extrait à lire.',
        ],
    ],

    'D7' => [
        'family' => 'jsonld',
        'name' => ['en' => 'Person memberOf', 'fr' => 'Person memberOf'],
        'pass' => [
            'en' => 'Person with memberOf found. LLMs can link authors to their organizations, strengthening E-E-A-T signals.',
            'fr' => 'Person avec memberOf trouvé. Les LLM peuvent lier les auteurs à leurs organisations, renforçant les signaux E-E-A-T.',
        ],
        'fail' => [
            'en' => 'No Person with memberOf. Link authors to your Organization in JSON-LD to strengthen authority signals.',
            'fr' => 'Aucun Person avec memberOf. Liez les auteurs à votre Organisation en JSON-LD pour renforcer les signaux d\'autorité.',
        ],
    ],

    'D8' => [
        'family' => 'jsonld',
        'name' => ['en' => 'Person schema + byline', 'fr' => 'Schema Person + signature'],
        'pass' => [
            'en' => 'Person schema with visible byline found. LLMs can attribute content to identified authors.',
            'fr' => 'Schema Person avec signature visible trouvé. Les LLM peuvent attribuer le contenu à des auteurs identifiés.',
        ],
        'fail' => [
            'en' => 'No Person schema or visible author byline. Identifying authors helps LLMs evaluate content expertise.',
            'fr' => 'Aucun schema Person ou signature d\'auteur visible. Identifier les auteurs aide les LLM à évaluer l\'expertise du contenu.',
        ],
    ],

    'D9' => [
        'family' => 'jsonld',
        'name' => ['en' => 'Recent dateModified', 'fr' => 'dateModified récent'],
        'pass' => [
            'en' => 'Content was modified within the last year. LLMs prioritize fresh content in their answers.',
            'fr' => 'Le contenu a été modifié dans la dernière année. Les LLM priorisent le contenu récent dans leurs réponses.',
        ],
        'fail' => [
            'en' => 'dateModified is missing or older than 1 year. Keep your structured data dates current — freshness matters to LLMs.',
            'fr' => 'dateModified est absent ou date de plus d\'un an. Gardez les dates de vos données structurées à jour — la fraîcheur compte pour les LLM.',
        ],
    ],

    'D10' => [
        'family' => 'jsonld',
        'name' => ['en' => 'Valid JSON-LD syntax', 'fr' => 'Syntaxe JSON-LD valide'],
        'pass' => [
            'en' => 'All JSON-LD blocks are valid with proper schema.org context. LLMs can parse your structured data reliably.',
            'fr' => 'Tous les blocs JSON-LD sont valides avec un contexte schema.org correct. Les LLM peuvent parser vos données structurées de manière fiable.',
        ],
        'fail' => [
            'en' => 'Invalid JSON-LD detected (syntax error or missing @context). Fix it so LLMs can read your structured data.',
            'fr' => 'JSON-LD invalide détecté (erreur de syntaxe ou @context manquant). Corrigez-le pour que les LLM puissent lire vos données structurées.',
        ],
    ],

    // ─── Semantic ────────────────────────────────────────────────────────────

    'E1' => [
        'family' => 'semantic',
        'name' => ['en' => 'Citations / blockquote', 'fr' => 'Citations / blockquote'],
        'pass' => [
            'en' => 'Citations or blockquotes found. Quoting sources signals well-researched content to LLMs.',
            'fr' => 'Citations ou blockquotes trouvées. Citer des sources signale un contenu bien documenté aux LLM.',
        ],
        'fail' => [
            'en' => 'No <blockquote> or <cite> found. Adding citations strengthens the perceived authority of your content.',
            'fr' => 'Aucun <blockquote> ou <cite> trouvé. Ajouter des citations renforce l\'autorité perçue de votre contenu.',
        ],
    ],

    'E2' => [
        'family' => 'semantic',
        'name' => ['en' => 'Statistical density', 'fr' => 'Densité statistique'],
        'pass' => [
            'en' => 'Your content includes data points and statistics. LLMs favor content backed by numbers.',
            'fr' => 'Votre contenu inclut des données chiffrées et des statistiques. Les LLM favorisent le contenu appuyé par des chiffres.',
        ],
        'fail' => [
            'en' => 'Low density of statistics. Adding numbers, percentages, and data points makes your content more citable by LLMs.',
            'fr' => 'Faible densité de statistiques. Ajouter des chiffres, pourcentages et données rend votre contenu plus citable par les LLM.',
        ],
    ],

    'E3' => [
        'family' => 'semantic',
        'name' => ['en' => 'FAQPage schema', 'fr' => 'Schema FAQPage'],
        'pass' => [
            'en' => 'FAQPage schema found. LLMs can directly extract Q&A pairs to answer user queries.',
            'fr' => 'Schema FAQPage trouvé. Les LLM peuvent extraire directement les paires Q&R pour répondre aux requêtes des utilisateurs.',
        ],
        'fail' => [
            'en' => 'No FAQPage schema. If your page has Q&A content, wrapping it in FAQPage structured data makes it directly extractable by LLMs.',
            'fr' => 'Aucun schema FAQPage. Si votre page contient du contenu Q&R, l\'encapsuler en données structurées FAQPage le rend directement extractible par les LLM.',
        ],
    ],

    // ─── GEO Signals ─────────────────────────────────────────────────────────

    'G1' => [
        'family' => 'geo',
        'name' => ['en' => 'Extended llms.txt', 'fr' => 'llms.txt étendu'],
        'pass' => [
            'en' => 'Your llms.txt uses structured sections (## headings). LLMs can navigate your site description efficiently.',
            'fr' => 'Votre llms.txt utilise des sections structurées (## titres). Les LLM peuvent naviguer efficacement dans la description de votre site.',
        ],
        'fail' => [
            'en' => 'Your llms.txt lacks structured sections. Add ## headings to organize products, services, and key pages.',
            'fr' => 'Votre llms.txt manque de sections structurées. Ajoutez des titres ## pour organiser produits, services et pages clés.',
        ],
    ],

    'G2' => [
        'family' => 'geo',
        'name' => ['en' => 'LLMs.txt in robots.txt', 'fr' => 'LLMs.txt dans robots.txt'],
        'pass' => [
            'en' => 'Your robots.txt references llms.txt or a sitemap-llm. AI crawlers can discover your LLM-specific resources.',
            'fr' => 'Votre robots.txt référence llms.txt ou un sitemap-llm. Les crawlers IA peuvent découvrir vos ressources spécifiques LLM.',
        ],
        'fail' => [
            'en' => 'No LLMs.txt directive in robots.txt. Add "LLMs.txt: https://yoursite.com/llms.txt" to robots.txt.',
            'fr' => 'Aucune directive LLMs.txt dans le robots.txt. Ajoutez "LLMs.txt: https://votresite.com/llms.txt" au robots.txt.',
        ],
    ],
];
