# ASP — Abdussalam Puthige Editorial Portal

An editorial / journalism site for Abdussalam Puthige (Editor-in-Chief,
*Varthabharathi*). Bilingual (English + Kannada).

## Pages

- `index.html` — homepage: featured interview, popular/recent digest,
  bilingual article grids, Q&A, Quran-in-Kannada, latest-posts feed,
  and an author/topics/video sidebar.
- `articles.html` — Articles category page: breadcrumb header, language
  filter pills (All / Kannada / English), a full article archive feed,
  and the shared sidebar. Cross-linked with the homepage nav/footer.
- `about.html` — About / biography page: early life and Career sections,
  a languages list, and the shared author/popular/topics/video sidebar.

## Stack

- Static `index.html` — no build step.
- [Tailwind CSS](https://tailwindcss.com) via the Play CDN, with a custom
  Material-style color/typography theme configured inline.
- Google Fonts: Faustina (display/headline), Poppins (UI/body),
  Noto Sans Kannada (Kannada script), Source Code Pro (mono),
  plus Material Symbols icons.
- Vanilla JS for the Popular/Recent tabs, the mobile nav, "Load more",
  and graceful image fallbacks.

## Run

Open `index.html` in a browser, or serve the folder:

```bash
python3 -m http.server 8000
```

Then visit <http://localhost:8000>.

## Notes

- Article images currently point at generated placeholder URLs; swap the
  `src` values in `index.html` for real assets when available. Broken
  images degrade to a themed tint rather than a broken-image icon.
- For production, consider compiling Tailwind to a static stylesheet
  instead of the Play CDN.
