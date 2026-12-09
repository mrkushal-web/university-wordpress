# University Website – Programs Module

A classic WordPress theme for the TPOTS practical assessment. The theme uses PHP templates, a React-based programme editor, the WordPress Interactivity API and a REST-based click tracker. A classic theme was chosen for direct control over the supplied Figma layouts and routing without a page builder or custom plugin.

## Setup

- Use WordPress 6.8 or later (the development environment uses WordPress 7.2), PHP 8.1 or later, a database supported by WordPress, and Apache with `.htaccess` access rules enabled. PHP must meet the requirements in `composer.lock`, including DOM and iconv; mbstring is recommended. Enable the required PHP extensions before installing dependencies.
- Place this theme in `wp-content/themes/university-theme`. From the theme directory, run `composer install --no-dev --prefer-dist` to install the locked phone-number validation dependency. `vendor/` is not committed or included in the source ZIP.
- Activate University Theme. Under Settings → Permalinks, select Post name and save. Import the supplied database or WXR sample data. If using WXR, verify attachments, term descriptions, menu assignments and featured images after import; media must also be accessible to the importer. A database export plus the uploads directory is the more reliable option for a local migration.
- Assign the Primary Menu and Footer Menu under Appearance → Menus. Set the site title and privacy policy as needed. The homepage uses `front-page.php`. The sample programme descriptions, contact details and some navigation/social destinations are demonstration content; replace them with verified information before a public launch.

## React build

Compiled editor assets in `build/admin/` are committed so the editor works without Node.js on the web server. To regenerate them, use Node.js 22 and npm:

```sh
npm ci
npm run build
```

Use `npm start` during editor development. Frontend modules in `assets/js/` are loaded directly by WordPress and do not require the React build. Keep `node_modules/` and `vendor/` out of Git.

## Structure

| Path | Purpose |
|---|---|
| `functions.php` | Theme setup, assets and includes |
| `inc/post-types.php`, `inc/routing.php` | Programme CPT, taxonomy and URL rules |
| `inc/custom-fields.php`, `src/admin/`, `build/admin/` | REST meta and custom React editor |
| `template-parts/` | Shared listing and programme card |
| `inc/programme-filter.php` | Public listing REST endpoint |
| `assets/js/interactivity.js` | Navigation, slider, form and filters |
| `inc/lead-form.php`, `inc/lead-handler.php` | Registration form and server-side validation |
| `inc/tracking.php`, `inc/tracking-template-hooks.php`, `assets/js/tracking.js` | Click payloads, tracking endpoint and log |

Programme routes: `/programmes/`, `/programmes/undergraduate/`, `/programmes/postgraduate/` and `/programmes/{program-slug}/`. The listing endpoint is `GET /wp-json/programs/v1/listing?filter=all` (or `undergraduate`/`postgraduate`). The filter uses real links, REST-rendered cards and browser history.

## Tracking

`program_track_attr()` builds the JSON payload. Delegated JavaScript sends clicks to `POST /wp-json/programs/v1/track` using `fetch` with `keepalive`. The route is accessible to anonymous visitors because programme browsing does not require login. A REST nonce, strict payload and path validation, request size limits and an allowlist of fields reduce malformed requests; the nonce is not authentication or a substitute for rate limiting. No form values, cookies, full IP addresses or query strings are recorded by the tracking code.

The default log is `wp-content/uploads/logs/data-track.log`. It is created with a deny rule and an `index.php`; confirm HTTP 403 when accessing the file directly. On non-Apache hosting, configure an equivalent server-level deny rule before enabling tracking. Prefer a non-public directory via the `university_tracking_log_path` filter when deploying. Entries are appended as JSON Lines with an exclusive lock. The fixed filename takes precedence over the conflicting daily filename instruction. A 10 MiB default size cap (filter `university_tracking_max_bytes`) prevents indefinite growth; archive the log manually before it reaches capacity. Production deployments should additionally impose server-side request rate limits. Generated logs must remain outside Git and be shared separately.

### Sample tracking records

**Submission checklist:** Paste at least 10 genuine JSON Lines records from the final local `data-track.log` here before merging. Do not use fabricated entries. Include cards, filters, breadcrumbs, detail type links, Back to Programmes, Apply Now and Enquire Now.

## Decisions and limitations

- The registration form demonstrates client/server validation and the supplied thank-you design; it does not store or email lead submissions. Both detail CTAs reuse that modal. A real application or lead processing system is outside this demonstration. Phone validation checks number structure and type, not ownership or active service. The country/city list is limited to the supplied demo options.
- REST filtering was implemented as an optional enhancement. The React editor uses WordPress REST meta permissions, the editor's authenticated REST nonce flow and server-side sanitization. Logs are capped rather than automatically rotated.
- Sample course names, durations, text and contact information are illustrative and not verified university offerings.
- AI assistance was used in planning, code drafting, debugging, review and content preparation. Submit the separate AI prompts document required by the brief.

## Git workflow

Development is on `feature/programs-module`, created from `dev` (which branches from `uat`, which branches from `main`). Complete and merge pull requests in this order: feature → dev → uat → main. Do not commit directly to the integration branches. Retain the feature branch and all three merged PRs for review. Add their links and actual merge details here after completion.

## Plan vs Actual

The classic theme, React editor and tracking structure followed the initial plan. The frontend module was expanded to cover navigation, the hero slider and the lead form as well as programme filtering. Composer was added for international phone validation. The lead form remains a validation-only demonstration and the tracking log uses the fixed filename specified in the brief.

## Final checks

Before submitting: test the site logged in and logged out; confirm ten published programmes and five per type; test editor add/remove/reorder/collapse/save, all four routes, no-JS filter links, back/forward navigation, loading/error/empty states, keyboard navigation and mobile layout. Verify valid tracking returns 201, invalid payload 400, missing nonce 403, and direct log access 403. Verify normal form validation, timeout and success after installing Composer dependencies. Complete the separate export, log samples, AI prompts document and PR workflow.
