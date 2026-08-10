# The Finishing Touch — WordPress Theme + Plugin

Custom WordPress stack for staging (then live). No Elementor / ACF / CF7.

```
wordpress-theme/
  CHECKPOINT.md          ← progress tracker
  tft/                   ← theme (Tailwind, templates)
  tft-core/              ← plugin (CPT, fields, shortcodes, settings, form, updates)
  .github/workflows/     ← release zips for WP updates
```

## Install on staging

1. Copy `tft` → `wp-content/themes/tft`
2. Copy `tft-core` → `wp-content/plugins/tft-core`
3. Activate **TFT Core**, then activate **The Finishing Touch** theme
4. **Settings → Permalinks → Save** (flush rewrites)
5. **TFT → Site Settings** — clinic details, booking URL, GitHub repo
6. **Appearance → Menus** — assign Primary, Treatments, Footer, Mobile
7. Create Pages (Home / About / Contact), set **TFT page type**, paste shortcode from Site Settings → Shortcodes
8. **Settings → Reading** — set Home page as front page
9. Create **Treatment Categories** (e.g. Aesthetics) — these are hub pages
10. Add **Treatments** and assign categories

## Tailwind (theme)

```powershell
cd wordpress-theme/tft
npm install
npm run build
npm run dev    # watch while designing
```

Commit the compiled `assets/css/main.css` so staging/live do not need Node.

## Shortcodes

| Shortcode | Use |
|-----------|-----|
| `[tft_home]` | Home page body |
| `[tft_about]` | About page body |
| `[tft_contact]` | Contact page body (+ built-in form) |
| `[tft_contact_form]` | Form only |

Listed under **TFT → Site Settings → Shortcodes**.

## Treatments model

- CPT: `treatment`
- Taxonomy: `treatment_category` (hub / parent pages)
- Unlimited treatments; assign one or more categories
- Single treatment template includes sidebar

## GitHub updates (public repo)

1. Set `Tahawahid/tft` in **TFT → Site Settings → Updates** (or rely on the built-in default)
2. Bump versions, push, then publish a GitHub Release (e.g. tag `v1.1.0`)
3. The workflow zips **from inside** `tft/` and `tft-core/` (no nested folder) and attaches `tft.zip` + `tft-core.zip`
4. WordPress Admin → **Updates** shows theme/plugin updates

### Manual zip (if you ever need it)

Do **not** zip the parent folder. Zip from inside each package:

```powershell
cd tft
Compress-Archive -Path * -DestinationPath ..\tft.zip
cd ..\tft-core
Compress-Archive -Path * -DestinationPath ..\tft-core.zip
```

Archive root should contain `style.css` / `tft-core.php` directly — not `tft/tft/...`.

## SEO

Theme uses `title-tag`, semantic landmarks, and clean templates. Rank Math (or similar) can be added later without fighting hardcoded SEO output.
