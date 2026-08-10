# TFT WordPress Theme + Plugin — Checkpoint List

Track architecture, pages, and remaining work. Update status as we go.

**Statuses:** `[ ]` todo · `[~]` in progress · `[x]` done · `[-]` skipped / later

---

## 0. Architecture (foundation)

- [x] Create `wordpress-theme/` with `tft` (theme) + `tft-core` (plugin)
- [x] Plugin bootstrap + autoloaded includes
- [x] CPT `treatment` + taxonomy `treatment_category`
- [x] Site Settings admin (general, contact, booking, shortcodes reference)
- [x] Custom meta field API (no ACF)
- [x] Page shortcodes + conditional meta boxes
- [x] Treatment + category meta field groups (structure)
- [x] Custom contact form (plugin, no CF7)
- [x] Theme menus via Appearance → Menus
- [x] Tailwind local compile pipeline
- [x] GitHub public update checker (theme + plugin)
- [x] SEO-friendly template shells (Rank Math compatible)
- [ ] Connect real GitHub repo URL + first release
- [ ] Install on staging and smoke-test

---

## 1. Global chrome

- [x] Header scaffold (utility bar, brand, primary nav, treatment nav)
- [x] Footer scaffold
- [x] Mobile menu (basic toggle)
- [ ] Mega menu / treatment directory (if kept)
- [x] Site Settings wiring (phone, email, address, booking URL, logo)
- [x] Register + document menu locations

---

## 2. Shortcode pages (edit via Pages + shortcode)

| Shortcode | Page | Meta fields | Front-end UI |
|-----------|------|-------------|--------------|
| `[tft_home]` | Home | [x] scaffold | [x] scaffold |
| `[tft_about]` | About | [x] scaffold | [x] scaffold |
| `[tft_contact]` | Contact | [x] scaffold | [x] scaffold |

- [x] Shortcodes listed in Site Settings
- [x] Layout selector / shortcode detection shows correct fields
- [ ] Polish Home / About / Contact UI to match final design

---

## 3. Treatments (CPT)

- [x] Single treatment template + sidebar
- [x] Treatment meta UI (hero, summary, FAQ, CTA, sidebar) — expand sections later
- [ ] Seed / migrate content from existing widgets (page by page)
- [ ] Categories: Aesthetics, Skin Treatments, Body Treatments, Laser, Beauty Treatments, MELINE
- [x] Category hub template (`taxonomy-treatment_category.php`)
- [x] Category term meta (hero, intro, etc.)
- [ ] Polish hub + single treatment design

---

## 4. Blog

- [x] Blog archive UI scaffold
- [x] Single post UI scaffold
- [ ] Categories / search / pagination polish

---

## 5. Contact form

- [x] Front-end form markup + styles (basic)
- [x] Server-side validation + nonce
- [x] Email delivery (admin)
- [ ] Optional auto-reply
- [x] Basic spam protection (honeypot / rate limit)
- [x] Success / error states
- [x] Settings: recipient email, subjects

---

## 6. Design system / Tailwind

- [x] Tokens (colors, fonts Inter + Sora)
- [~] Shared components (buttons, contact form — expand as we build pages)
- [x] Compile CSS for production (`npm run build`)
- [ ] Port visual language from existing `wordpress/tft-custom.css` / prototype

---

## 7. SEO & plugins compatibility

- [ ] Semantic landmarks, headings, alt text patterns
- [ ] Clean titles / archives (no hard-coded SEO plugin conflict)
- [ ] Test Rank Math on staging
- [ ] XML sitemap / robots left to SEO plugin

---

## 8. Deploy & updates

- [ ] Staging install (theme + plugin)
- [ ] Create public GitHub repo
- [x] GitHub Action: zip `tft` + `tft-core` on release
- [x] Updater code (theme + plugin) — needs real repo URL
- [ ] Verify WP Admin → Updates for theme and plugin
- [ ] Migrate staging → live (later)
- [ ] Optional: switch repo to private + token (later)

---

## 9. Content migration (from Elementor widgets)

Work page by page after architecture is solid:

- [ ] Home
- [ ] About
- [ ] Contact
- [ ] Aesthetics hub + treatments
- [ ] Skin Treatments hub + treatments
- [ ] Body Treatments hub + treatments
- [ ] Laser
- [ ] Beauty
- [ ] MELINE
- [ ] Blog

---

## Notes

- Source design reference: `wordpress/*-widget.html`, `assets/`, local HTML prototype.
- Staging first; live migration later.
- No Elementor / ACF / CF7 for core features.
