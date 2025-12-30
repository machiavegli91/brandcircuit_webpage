## ProjectInstructions.md – BrandCircuit Website

### Executive Summary

**Projektziel**: Eine moderne, schnelle, vertrauenswürdige B2B-Website für **BrandCircuit** (Field Activation + Market Access für Premium/Healthy Drinks in Berlin), die:
- **Inbound-Leads** generiert (Brands / Founder / Sales / Distribution Teams).
- BrandCircuit als **“on-the-ground”** Partner positioniert (Spätis in Berlin + selektiv LEH/Supermärkte über Partnernetzwerk).
- Services, Prozess, Proof (Case Studies), und klare Kontaktwege liefert.

**Geschäftskontext (aus `project-overview.md`)**
- Fokus: Berlin, besonders **Berliner Ring** / High-throughput Outlets (80/20).
- Services: Listing Visits, Follow-ups, Placement, Reorder Trigger, Distributor-Coordination, Reporting.
- Ethik: Keine “bad products”, kein aggressiver Druck, langfristige Owner-Relations.
- Pricing: Monatsretainer (z. B. €2.5k–€3k+).

**Erfolgskriterien (messbar)**
- Website ist live auf `brandcircuit.de` mit SSL, DSGVO-Seiten, hoher Performance.
- Lead-Conversion: Kontaktformular / Calendly / Mailto funktionsfähig.
- SEO-Basis: Indexierbar, saubere Meta-Tags, Schema, Sitemap, robots.
- Performance: Lighthouse Performance ≥ 90, Accessibility ≥ 90, Best Practices ≥ 90, SEO ≥ 90 (Startseite).

**Timeline (realistisch)**: 2–3 Wochen bis Launch (ohne komplexes CMS/Portal).

---

## 1. Zielgruppen & UX

### Primäre Zielgruppen
- **Drink Brands (Founder/CEO/CMO/Head of Sales)**: wollen Markteintritt/Market Access + Visibility in Berlin und später DE.
- **Distributoren / Lieferanten**: wollen Pull und ein verlässliches Field-Team.
- **Partner (z. B. LEH-Spezialisten)**: wollen strukturierte Zusammenarbeit.

### UX-Prinzipien
- B2B-Trust: klare Aussagen, konkrete Outcomes, proof, Prozess, Pricing-Range (optional).
- Low-friction Conversion: 1–2 primäre CTAs (“Call buchen”, “Kontakt”).
- Mobile-first: Viele Entscheider lesen Mails/Links mobil.
- Barrierearmut: WCAG AA-orientiert (Kontrast, Fokus, Tastaturbedienung).

---

## 2. Website-Architektur (Sitemap)

### Must-have Seiten
1. **Startseite** (`/`)
2. **Leistungen** (`/services`)
3. **So arbeiten wir** (`/process`)
4. **Case Studies / Kunden** (`/case-studies`)
   - Start mit: **Acqua Reaper** (kurzer Case; später ausbauen)
5. **Über uns** (`/about`)
6. **Kontakt** (`/contact`)
7. **Legal**:
   - **Impressum** (`/impressum`)
   - **Datenschutz** (`/datenschutz`)

### Optional (Phase 2+)
- **FAQ** (`/faq`) – Einwände/Fragen (Kosten, Timing, “Was ist ein Späti?”, Reporting, etc.)
- **Insights/Blog** (`/insights`) – Pull-Mechanismus + SEO
- **Download** (`/deck`) – kurzer One-Pager / PDF (Lead Magnet)

---

## 3. Content- und Messaging-Spezifikation

### Tonalität
- Direkt, präzise, “execution-first”.
- Keine leeren Claims; immer mit Prozess/Proof koppeln.

### Kernbotschaften (Website-weit)
- **On-the-ground execution**: Door-by-door, shelf-by-shelf.
- **Market access**: Zugang über Distributoren + echte Outlets.
- **Berlin wedge**: Top-Outlets innerhalb Berliner Ring, 80/20 Fokus.
- **Maintenance**: Follow-ups + reorders = tatsächliche Bewegung.
- **Ethik**: High-quality products, keine aggressive Sales-Taktik.

### Content Assets (zu beschaffen/erstellen)
- Logo/Wordmark, Farbpalette, Typografie.
- 5–10 hochwertige Bilder (Berlin/retail/fieldwork) oder Illustrationen.
- 1–2 Case Study Texte (Start: Acqua Reaper).
- Optional: 6–12 “Proof-Kacheln” (z. B. “150+ Spätis besucht”, “Monthly retainer model”, etc.) – nur wenn belastbar.

---

## 4. Feature-Spezifikation

### Startseite (Sektionen)
- Hero: klarer Satz + Subline + 1 primärer CTA.
- “What we do”: 3–5 Service-Kacheln.
- “Where we operate”: Berlin Spätis + selektiv LEH (Edeka/Rewe/Kaufland Kontext, ohne übertriebene Claims).
- “How it works”: 3–6 Steps.
- “Proof / Early clients”: Case Study Teaser.
- Footer: Kontakt, Legal, Social (optional).

### Services
Konkrete Leistungen in verständlichen Modulen:
- Listing Visits (Spätis + ausgewählte Supermärkte)
- Shelf placement & pricing guidance
- Follow-ups & reorder triggering
- Distributor coordination (market access)
- Reporting / transparency

### Case Studies
Jede Case Study als Template:
- Ausgangslage (Before)
- Ziel (Goal)
- Umsetzung (Actions)
- Ergebnis (Results) – wenn Zahlen fehlen: qualitative Ergebnisse + “in progress”.
- Learnings

### Kontakt

- Kontaktformular (Name, Firma, E-Mail, Nachricht, optional Budget).
- Spam-Schutz: Honeypot + Rate Limit (Serverless).
- Optional: Calendly/Cal.com Link (“Call buchen”).
- Optional: WhatsApp/Telefon.

### Tracking / Analytics (DSGVO-konform)
- Default: **kein Tracking** oder minimal (z. B. Plausible / Simple Analytics).
- Cookie-Banner nur falls nötig (je nach Tooling).

---

## 5. Technologie-Stack (Empfehlung)

### Frontend
- Ziel: **Static Site** (Build → HTML/CSS/JS) für Hosting via **All-inkl FTP**.
- Empfehlung: **Astro** + TypeScript (optional React für Komponenten)
- Styling: **TailwindCSS**
- Content: Markdown/MDX für Case Studies und Legal

### Hosting & Deployment
- **All-inkl Shared Hosting** (FTP Upload)
- Deployment: `npm run build` → Upload des Build-Ordners (z. B. `dist/`) per FTP ins Webroot
- Optional: Staging über Subdomain (z. B. `staging.brandcircuit.de`) als separates Verzeichnis

### Forms
- Da FTP/Shared Hosting kein Serverless bietet, zwei robuste Optionen:
  - **Option A (schnell, empfohlen)**: Formspree o. ä. (DSGVO prüfen) + Honeypot
  - **Option B (All-inkl PHP)**: kleines PHP-Mail-Endpoint auf dem Hosting (Rate limit + Honeypot + serverseitige Validierung)

### SEO / Performance
- Meta-Tags pro Seite (Astro/statisch)
- Sitemap + robots.txt
- OpenGraph/Twitter Cards
- Bildoptimierung (Build-time), WebP/AVIF

### Security
- HTTPS (per All-inkl Zertifikat / Let’s Encrypt)
- CSP-Basis + Security Headers (sofern per `.htaccess` möglich)
- Für Kontaktformular:
  - Honeypot immer
  - Rate limiting + Validierung (bei PHP-Endpoint)

---

## 6. Entwicklungsphasen (3 Phasen)

### Phase 1: Konzeption & Design (Woche 1)
**Ziele**
- Informationsarchitektur final
- Wireframes + Style Direction
- Copy-Outline fertig

**Deliverables**
- Sitemap + Page outlines
- Design tokens (Farben, Typo, Spacing)
- Komponentenliste (Hero, Cards, Steps, CTA, Footer, Form)

**Acceptance Criteria**
- Alle Must-have Seiten definiert
- Hero-Message + CTA stehen

### Phase 2: Entwicklung & Content Integration (Woche 1–2)
**Ziele**
- Technisches Setup, Seitenbau, responsive Layout
- Content einpflegen (Start, Services, Process, About, Contact, Legal)

**Deliverables**
- Live Staging URL
- Funktionierendes Kontaktformular
- Basis-SEO + Performance Optimierungen

**Acceptance Criteria**
- Lighthouse Scores ≥ 90 (Startseite)
- Form funktioniert End-to-End (inkl. Spam-Schutz)

### Phase 3: Testing, Launch & Übergabe (Woche 2–3)
**Ziele**
- QA, Cross-browser, Accessibility Checks
- Domain, E-Mail Setup, Go-live

**Deliverables**
- Production Deployment
- Launch Checklist dokumentiert
- Übergabe-Notiz (Wie Inhalte geändert werden)

**Acceptance Criteria**
- SSL aktiv, DNS korrekt, kein Broken Link
- Legal Seiten erreichbar

---

## 7. Detaillierte Tasks (Beispiel-Backlog)

### Design / Content
- Finalisiere BrandCircuit Brand basics: Logo, Farben, Typo, Tone.
- Schreibe Copy für: Hero, Services, Process, About.
- Case Study: Acqua Reaper (kurz + “in progress”).

### Development
- Astro Projektsetup, Tailwind, Layout System.
- Komponenten: Hero, FeatureGrid, Steps, Testimonial/Proof, CTA, Footer.
- Pages: `/`, `/services`, `/process`, `/case-studies`, `/case-studies/acqua-reaper`, `/about`, `/contact`, `/impressum`, `/datenschutz`.
- Kontaktformular: Form Provider (Option A) oder PHP-Endpoint (Option B) + Honeypot.
- Sitemap, robots, OG images.

### QA
- Mobile/Tablet/Desktop
- Keyboard navigation + focus states
- Form validation
- Lighthouse audits

---

## 8. Deployment & Launch (Checkliste)

- All-inkl Hosting: Zielverzeichnis (Webroot) festlegen (z. B. `/html`).
- Static Build erzeugen: `npm run build`.
- Build-Output (z. B. `dist/`) per **FTP** ins Webroot hochladen.
- Domain `brandcircuit.de` auf All-inkl Webspace zeigen (DNS beim Domain-Provider / All-inkl).
- SSL aktiv (All-inkl / Let’s Encrypt).
- Kontaktformular:
  - Option A: Form Provider korrekt konfiguriert (Empfänger + Spam-Schutz)
  - Option B: PHP-Endpoint deployed + Empfängeradresse gesetzt
- Redirects (www/non-www) konsistent.
- 404 Seite vorhanden.
- Backup: Repo + lokal gespeicherte Build-Artefakte (optional) + FTP Zugangsdaten sicher.

---

## 9. Offene Punkte (TBD, wenn noch nicht entschieden)

- Exact brand assets (Logo, Farben, Typo).
- Tracking ja/nein und welches Tool.
- E-Mail Versand Provider und Empfängeradressen (z. B. `info@brandcircuit.de`).
- Ob Pricing öffentlich genannt wird oder nur “Retainer-based”.
- Ob Social Links eingebunden werden.

---

## 10. Qualitätsprüfung (Self-Review)

**Vollständigkeit**
- Must-have Seiten vorhanden + Legal
- Kontaktweg funktioniert

**Technische Konsistenz**
- Mobile-first, performance-first, indexierbar

**Umsetzbarkeit**
- Keine unnötigen Abhängigkeiten, schnelle Launch-Route


