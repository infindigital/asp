# ASP Editorial — WordPress Theme

A bilingual (English + Kannada) editorial / journalism theme for Abdussalam
Puthige, Editor-in-Chief of *Varthabharathi*. It reproduces the magazine-style
layout of the static site as a dynamic classic WordPress theme: a featured hero,
a Popular/Recent digest, bilingual article columns, a Q&A section, a
Quran-in-Kannada block, a Latest Posts feed, and a category archive with
language filters.

## Install

1. Zip the `asp-editorial` folder (or use the provided `asp-editorial.zip`).
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose the
   zip, **Install**, then **Activate**.
3. (CLI alternative) copy the `asp-editorial` folder into
   `wp-content/themes/` and activate under Appearance → Themes.

Requires WordPress 6.0+ and PHP 7.4+.

## Recommended setup

The theme works immediately (empty sections fall back to curated demo content),
but to drive it with real content:

### Categories (slugs matter)

Create these **category slugs** — the homepage and sidebar query them by slug:

| Slug | Used for |
| --- | --- |
| `english` | English article column on the homepage |
| `kannada` | Kannada (ಕನ್ನಡ) article column |
| `qa` | "Question and Answer" section |
| `quran-in-kannada` | "Quran in Kannada" cards |
| `video` | "Featured Video" sidebar card |
| `articles` | Optional — target of the "View All" link |

### Language detection

A post is treated as **Kannada** if it's in the `kannada` category/tag, as
**English** if in `english`, otherwise it's auto-detected from Kannada script
in the title. This drives the language badge and the archive filter pills.

### Menus

- **Appearance → Menus**: create a menu and assign it to **Primary Menu**
  (Home, Articles, Q & A, Quran in Kannada, Video, About) and optionally
  **Footer Menu**. Without a menu, a sensible fallback is shown.

### Social links

**Appearance → Customize → Social Links**: paste profile URLs for Facebook, X,
Instagram, YouTube, WhatsApp and an email address. Icons appear in the footer
and the sidebar author card (About page included). Blank fields are hidden.

### Popular vs Recent

The homepage digest (and the sidebar "Popular Posts") rank **Popular** by real
engagement — **page views first, then comment count, then recency** — while
**Recent** is simply the newest posts. Views are counted automatically on each
single-post visit (stored in the `asp_views` post meta); a fresh site shows the
newest posts under Popular until views accumulate.

### About page

**Activating the theme automatically creates a published "About" page** (slug
`about`) and the nav links to it — so `/about/` works right away, showing the
full styled biography (early life, Career, languages) via `page-about.php`.
(If an `about` page already exists, the theme leaves it untouched.)

**Editing the built-in biography — no code.** Go to **Appearance → Customize →
About Page**. There you get two image slots — **Lead image** (top photo) and
**Career image** (beside the Career text) — plus text boxes for the subtitle,
each paragraph, and the two comma-separated language lists. Change them anytime;
the live preview updates as you type. The author sidebar card (role + short bio)
is editable under **Appearance → Customize → Author Card**.

Precedence for the lead photo: a **Featured image** set on the About page wins;
otherwise the **Lead image** Customizer slot is used; otherwise a placeholder.
To replace the whole layout, just add your own content to the About page in the
block editor — that overrides the built-in biography entirely.

### Front page

- **Settings → Reading → Your homepage displays**: either "Your latest posts"
  or a static **Home** page — both use the editorial `front-page.php` template.
- Mark a post **Sticky** (Post → Visibility → Stick to the top) to pin it as
  the hero; otherwise the newest post becomes the hero.

### Images are shown uncropped

Content images (article cards, list thumbnails, the featured image on posts /
pages / About, the Quran cards and the sidebar video) display at their **full,
natural aspect ratio** — nothing is cropped, so card heights vary with each
photo's shape. The registered image sizes use soft-crop (scale-to-fit), so new
uploads are never cropped. **For images uploaded *before* this change**, run a
*Regenerate Thumbnails* plugin once (or re-upload them) so their resized files
are rebuilt uncropped.

Two deliberate exceptions keep their shape: the **homepage hero** (a headline
sits over the photo, so it fills its banner) and the **round profile avatars /
logo** (cropped to a circle).

### Featured images & author

- Set a **Featured image** on each post (used for cards/hero). Posts without one
  fall back to a themed placeholder.
- The sidebar author card uses the **site title/tagline**, the **Custom Logo**
  (Appearance → Customize → Site Identity) for the portrait, and two Customizer
  options: *Author role* and *Author bio* (fall back to Varthabharathi defaults).

## Notes & customization

- **Styling** uses the Tailwind Play CDN with an inline design-token config in
  `header.php`, plus `style.css` for menus, editor content and fallbacks. This
  keeps the theme build-free. For production you may prefer to compile Tailwind
  to a static stylesheet and dequeue the CDN — see `header.php`.
- Fonts: Faustina (headlines), Poppins (UI/body), **Noto Sans Kannada**
  (Kannada script), Source Code Pro (mono), plus Material Symbols icons.
- Palette and typography are also exposed to the block editor via `theme.json`.
- A `screenshot.png` (1200×900) is not bundled; add one to show a preview card
  in **Appearance → Themes**.

## Files

```
asp-editorial/
├── style.css            Theme header + menu/content/fallback CSS
├── theme.json           Editor palette, fonts, layout widths
├── functions.php        Setup, enqueues, widgets, helpers
├── header.php           <head>, Tailwind config, masthead, menus
├── footer.php           Footer + menus
├── sidebar.php          Author / popular / topics / video / widgets
├── front-page.php       Editorial homepage
├── index.php            Blog index fallback
├── archive.php          Category/tag/author/date (Articles layout + filters)
├── single.php           Single article
├── page.php             Static page
├── page-about.php       About / biography page (auto-applies to slug "about")
├── search.php           Search results
├── searchform.php       Search form
├── 404.php              Not found
├── comments.php         Comments + form
├── template-parts/
│   └── content-list.php Horizontal article card
└── assets/js/
    └── interactions.js  Tabs, mobile nav, search, load-more, filters
```
