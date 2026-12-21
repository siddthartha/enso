# Anton Sadovnikov
**CTO / Lead Backend Developer**

<i class="fa-solid fa-location-dot"></i> Bangkok, Thailand · <i class="fa-solid fa-envelope"></i> [sadovnikoff@gmail.com](mailto:sadovnikoff@gmail.com) · <i class="fa-brands fa-telegram"></i> [Telegram](https://t.me/siddthartha) · <i class="fa-brands fa-linkedin"></i> [LinkedIn](https://www.linkedin.com/in/anton-sadovnikov-developer) · <i class="fa-brands fa-github"></i> [GitHub](https://github.com/siddthartha) · <i class="fa-solid fa-globe"></i> [sadovnikov.space](http://sadovnikov.space/default/docs)

---

## Summary

Backend developer with ~20 years of experience, specialising now in PHP 8+ using _Yii_, _Laravel_, _Lumen_, and pure _PSR-style PHP_. Strong mathematical background and a formal degree in computer science.

Most of my career has been contract-based work (lately mostly with early-stage startups).
Fully remote, full-time, long-term (1+ year minimum) positions only.

Focused on building scalable, asynchronous, and fault-tolerant systems. 
Interested in Machine learning, GIS systems, IoT services, and agentic development. Open-source contributor.

Actively leverages AI coding agents in day-to-day development and explores productivity patterns for AI-assisted workflows. Ready to introduce these practices to small teams or take on a Staff Engineer role for an AI-native product.

**What I offer:**

- **Production hardening of vibe-coded products** — turning AI-generated MVPs into stable, observable, test-covered systems without a rewrite: architecture review, test coverage, CI/CD, logging and monitoring, performance and security fixes.
- **Agent harness engineering** — equipping a codebase for AI coding agents: project context and conventions, sandboxed agent containers with infrastructure access, the required MCP/CLI tools, custom skills and tooling, CI-integrated review agents.

Targeting **Tech Lead**, **Lead Developer**, or **AI Staff Engineer** positions. Interested in modern, technically ambitious products and working alongside strong professionals.

Based in Bangkok, comfortable to work MSK/European timezones.

---

## Experience

### SRE / Architecture Lead, AI-first engineering — [Turkarta](https://turkarta.me)
*Jul 2026 – Present*

AI-first fintech startup: USD virtual cards for travellers, funded in RUB via SBP, shipped as a Telegram Mini App, PWA, and a business cabinet. The founder, with no engineering background, vibe-coded the MVP to its first paying customers. I joined to bring SRE, engineering expertise, and architecture re-engineering to a live product — without stopping feature delivery.

**The stack is Python + React, which I had never written professionally.** Every change was delivered through AI coding agents working under my architectural direction, code review, and verification — a deliberate test of the "experienced engineer + agent" model on a non-native stack, in production, with real money.

- Built the agent operating environment first: sandboxed containers for Claude Code with a persistent project memory, and an MCP control plane giving the agent governed access to Docker, Fly.io, Render, GitHub, New Relic, Playwright
- Pinned the environment in Docker Compose for local and ephemeral setups
- Introduced Playwright e2e acceptance tests (Chromium + WebKit, including the Telegram surface through real auth) in GitHub Actions
- Re-engineered the MVP from single-process to a horizontally scalable runtime: shared cache and locks in Redis to serialise the state machine across processes, split DB pools
- Migrated from Render and Vercel to Fly.io (by the agent, via MCP)
- SRE and observability: daily New Relic APM / NRQL reviews, GitHub CI/CD, deploy status, incident reports with provider tickets, reachability monitoring from Russian ISPs via RIPE Atlas

Stack: `Claude Code` `MCP` `Docker` `Fly.io` `GitHub Actions` `New Relic` `Playwright` `Python` `FastAPI` `PostgreSQL` `Redis` `aiogram` `React`

---

### Lead Backend Developer / Tech Lead — [ApolloRise Tech](https://apollorise.tech)
*Nov 2025 – Jun 2026*

**[Tadestim](https://tadestim.com)** — cloud-based EdTech platform for foreign language learning: media handling, S3 cloud storage, interactive exercises, course purchases via Stripe.

- AI-assisted development using *Qwen Code* and *Claude Code* agents
- Integrated into Agile workflow with CI/CD pipelines
- Delivered to production within 2 months with continuous feature delivery
- Full REST-like JSON API covered with PHPUnit tests and up-to-date OpenAPI documentation

Stack: `PHP` `Laravel` `PostgreSQL` `Redis` `MinIO`

---

### Lead Backend Developer / Tech Lead — [Hyperspace.ai](https://hyperspace.ai)
*Jun 2024 – Oct 2025*

Built an AI platform aggregating popular ML models into a unified web service and mobile application.

- Configured containerisation and CI/CD pipelines (GitHub Actions)
- Implemented API integration tests for CI
- Centralised logging via New Relic
- Integrated notifications from all sources into Telegram via n8n
- Redis-based task queue management with dedicated ML workers
- Built a custom multi-model agent pipeline (GPT-4o · GPT-4o-mini · Flux.1 · SDXL) to generate 10,000 chatbot personas on demand — covering character backstory, system prompts, and AI-generated portraits
- Deployed an internal token smart contract to the Ethereum testnet

Stack: `PHP` `Laravel` `PostgreSQL` `Redis` `Google Cloud`

---

### Lead Backend Developer — Clivetor
*Jan 2023 – Apr 2024*

Designed and developed an image generation service based on StableDiffusion manually hosted in RunPod — [imake.porn](https://imake.porn) *(adult content, NSFW 18+)*.

- Built a Lumen / Swoole microservice with API for running ML pipelines in a serverless environment (RunPod.io): SD, upscale, age detection, face swap, and others

Stack: `PHP` `Lumen` `Swoole` `RunPod` `StableDiffusion`

---

### Lead Backend Developer / CTO — FIT Studio (Startup Development Studio)
*Jun 2021 – Jan 2023*

CTO role: team hiring, process setup, technical leading, production launches across multiple startup projects.

- **[GetPower](https://get-power.ru)** — power bank rental vending service. Async agent system: dispensing stations + mobile clients. Communication via MQTT over Redis. Containerisation, ELK logging, async debugging, production deployment.
  Stack: `PHP` `Redis` `MQTT` `Docker` `ELK`
- **[Loginio](https://loginio.com)** — public and rental transport search service. Team hiring, architecture design, MVP implementation.
  Stack: `PHP` `PostgreSQL` `PostGIS` `Redis` `WebSockets`
- **GolosOnline** — legally significant online voting service. Cloud solution with qualified electronic signatures and blockchain. Deployed HyperLedger cluster, integrated GOST cryptography, set up GitLab CI/CD.
  Stack: `PHP` `Ethereum` `CryptoPro` `Node.js` `Redis` `MongoDB`
- **24Service** — cloud access control system. Video stream monitoring (OpenVidu) and barrier management. Containerisation, API standardisation, OpenVidu client debugging in Dart.
  Stack: `PHP` `Dart` `JavaScript` `WebSockets`

---

### Tech Lead — [Perare](https://perare.io)
*Oct 2019 – May 2021*

Greenfield geospatial startup. Built a land plot sales platform powered by Indonesia's official cadastral registry — and outperformed the government service in both speed and reliability.

- Developed a multithreaded distributed crawler to scrape 70 million geo-polygons from the official registry via proxy rotation; raw data converted from WGS84, validated, cleaned, fixed, and indexed into Elasticsearch
- PHP workers consumed the Elasticsearch index and persisted polygons into PostgreSQL with PostGIS spatial indexes, with metadata stored separately
- Live geosearch across 70M polygons returned results in under 500ms with no caching or vector tile layers
- Under load the service degraded gracefully (slower but alive) while the official government registry went down entirely
- Shipped to production in 4 months; UX and performance surpassed the state cadastral service
- Startup survived and pivoted to geo-analytics

Stack: `PHP` `Yii` `PostgreSQL` `PostGIS` `Elasticsearch` `OpenStreetMap` `MapBox` `GeoJSON` `Node.js` `Docker`

---

### Lead Developer — MoyZhKH
*Nov 2018 – Sep 2019*

Inherited a failing CRM for housing & utilities management companies — 3 years and 10+ engineers had produced a system too slow to use in production. Brought in by the CEO after the entire team was let go.

- Conducted a full technical audit over one sprint to assess viability; recommended refactor over rewrite and assembled a team of 4 (senior frontend, senior backend, mid-level dev, systems analyst)
- Bottleneck #1: no engineering process — no containerisation, no CI/CD, no async collaboration; set up Docker, Bitbucket Pipelines, and a full Agile workflow for a distributed remote team, which proved more effective than their previous on-site setup
- Bottleneck #2: no job queue — unified utility bill (EPD) generation across thousands of apartments per management company had to complete within a strict post-period accounting window; sequential processing made this impossible; resolved with RabbitMQ queue-based distributed computation with parallel job processing across dedicated workers
- Bottleneck #3: monolithic SPA with deeply nested tables and forms taking minutes to load; decomposed into independently loadable modules via webpack code splitting and lazy API loading — effectively a micro-frontend architecture
- Bottleneck #4: single shared database made onboarding new management companies a scaling risk; introduced PostgreSQL sharding via a custom Yii2 behavior integrated transparently into the ORM layer — effectively transforming the product from a single-tenant CRM into a scalable multi-tenant cloud platform capable of serving thousands of companies
- Delivered full refactor in 8 months against a 6–12 month estimate; successfully onboarded first external management companies post-launch — the primary business goal that had been blocked for years

Stack: `Yii2` `PostgreSQL` `RabbitMQ` `Docker` `AureliaJS` `Bitbucket Pipelines`

---

### Backend Developer (Contract) — Various Projects
*Feb 2016 – Sep 2019*

Short-term contracts and project-based engagements across fintech, fitness, and utilities sectors.

- **GlobalPayments** *(Berlin)* — Banking notification service for credit status updates. Resolved billing data integrity issues, queue prioritisation and logging, storage layer unification. Stack: `PHP` `Yii` `MySQL` `RabbitMQ`
- **4warranty.ru** *(Moscow)* — CRM for a warranty repair intermediary between mobile device manufacturers and service centres. Implemented billing, logging, external API integrations, and reporting subsystem. Stack: `PHP` `Yii2`
- **FITBAR / sportmenu.com** *(Moscow)* — Backend architecture and development for a sports nutrition marketplace. Stack: `PHP` `Yii2` `MySQL`

---

### Backend PHP Developer — Bolshaya Zemlya LLC
*Oct 2015 – Feb 2016*

Developed a geo-service ([bigland.ru](https://bigland.ru)): Yandex Maps / Google Maps integration, WGS84 coordinate converter, cadastral polygon rendering.

---

### Freelance Web Developer
*Mar 2005 – Sep 2014*

10+ years of web development across various freelance projects.

---

### Senior Systems Engineer / Programmer — UNET (IPS)
*Jan 1999 – Sep 2002*

Built a prepaid traffic accounting system for a local ISP (Perl + MySQL, ipchains).

---

## Skills

| Category | Technologies |
|---|---|
| **Languages** | `PHP 8+` `Rust` `Node.js` `Shell` `C++` |
| **Frameworks** | `Yii` `Laravel` `Lumen` `Swoole` `RoadRunner` |
| **Databases** | `PostgreSQL` `MySQL` `MongoDB` `PostGIS` |
| **Queue / Cache / Search** | `Redis` `RabbitMQ` `Elasticsearch` `Sphinx` |
| **DevOps** | `Docker` `Docker Compose` `Kubernetes` `Linux` `GitHub Actions` `GitLab CI` `Bitbucket Pipelines` `ELK` `New Relic` `n8n` |
| **Cloud / Storage** | `AWS` `Google Cloud` `RunPod` `MinIO` |
| **Architecture** | `OOP` `async programming` `microservices` `REST API` `WebSockets` `MQTT` |
| **AI / ML** | `OpenAI API` `StableDiffusion` `ML pipelines` `agentic systems` `AI-assisted development` `Claude Code` `Qwen Code` |
| **Blockchain** | `HyperLedger` `Ethereum` `Solidity` |
| **GIS** | `PostGIS` `OpenStreetMap` `MapBox` `GeoJSON` |

---

## Education

**Volodymyr Dahl East Ukrainian National University**

Specialisation: Applied Programmer / Systems Programmer · 1998 – 2003

---

## Languages

- **English** — B2 Upper Intermediate (EFSET 54)
- **Russian / Ukrainian** — Native