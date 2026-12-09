<div align="center">

# University Website

### WordPress Programs Module

A responsive custom WordPress theme featuring a React-powered admin interface, dynamic programme filtering, registration forms and REST API-based click tracking.

![WordPress](https://img.shields.io/badge/WordPress-7.2-21759B?style=for-the-badge&logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)
![React](https://img.shields.io/badge/React-Admin_UI-087EA4?style=for-the-badge&logo=react&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

![Composer](https://img.shields.io/badge/Composer-Dependencies-885630?style=flat-square&logo=composer&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Responsive-1572B6?style=flat-square&logo=css3&logoColor=white)
![Git](https://img.shields.io/badge/Git-Version_Control-F05032?style=flat-square&logo=git&logoColor=white)
![Status](https://img.shields.io/badge/Status-Locally_Tested-2E7D32?style=flat-square)

[Overview](#overview) ·
[Website Preview](#website-preview) ·
[Features](#features) ·
[Installation](#installation) ·
[Architecture](#architecture) ·
[REST API](#rest-api) ·
[Click Tracking](#click-tracking) ·
[Testing](#testing)

</div>

---

## Overview

A custom WordPress theme developed for the TPOTS practical assessment, based on the supplied university website Figma design.

The project focuses on modular architecture, responsive interfaces, native WordPress APIs, maintainable code and secure data handling.

A classic theme was selected to provide direct control over PHP templates, frontend layouts and custom routing without relying on page builders or third-party WordPress plugins.

<div align="center">

| Programmes | Programme Types | Tracking Records |
| :---: | :---: | :---: |
| **10** | **2** | **172** |
| Published | Undergraduate & Postgraduate | Recorded Events |

</div>

## Website Preview

A responsive university website designed to provide a consistent browsing experience across desktop, tablet and mobile devices.

<div align="center">

<table>
    <tr>
        <th>Desktop</th>
        <th>Tablet</th>
        <th>Mobile</th>
    </tr>
    <tr>
        <td width="50%" valign="top">
            <a href="screenshots/desktop-homepage.png">
                <img src="screenshots/desktop-homepage.png" alt="Desktop homepage preview" width="100%">
            </a>
        </td>
        <td width="30%" valign="top">
            <a href="screenshots/tablet-programmes.png">
                <img src="screenshots/tablet-programmes.png" alt="Tablet programme listing preview" width="100%">
            </a>
        </td>
        <td width="20%" valign="top">
            <a href="screenshots/mobile-programme-details.png">
                <img src="screenshots/mobile-programme-details.png" alt="Mobile programme detail preview" width="100%">
            </a>
        </td>
    </tr>
    <tr>
        <td align="center"><sub>Homepage</sub></td>
        <td align="center"><sub>Programme Listing</sub></td>
        <td align="center"><sub>Programme Details</sub></td>
    </tr>
</table>

<sub>Click any screenshot to view it in full resolution.</sub>

</div>

<details>
<summary><strong>View WordPress theme preview</strong></summary>

<br>

<div align="center">
    <img src="screenshot.png" alt="University Theme preview in WordPress" width="800">
</div>

</details>

---

## Features

| Module | Functionality |
|---|---|
| **Custom Theme** | Responsive homepage, header, footer and programme layouts |
| **Content Management** | Custom post type, hierarchical taxonomy and REST-enabled metadata |
| **React Admin UI** | Repeatable content sections, media selection and reordering |
| **Custom Routing** | Programme archive, taxonomy and detail URLs |
| **Reusable Components** | Shared programme cards and listing templates |
| **Interactivity API** | Dynamic filtering, mobile navigation, slider and registration popup |
| **Registration Form** | Frontend and server-side validation, international phone validation and confirmation |
| **Click Tracking** | Delegated events, REST API validation and protected JSON Lines storage |
| **Accessibility** | Keyboard navigation, focus states, accessible labels and announcements |
| **Performance** | Optimized WebP images, compiled assets and minimal frontend dependencies |

## Technology Stack

| Layer | Technology |
|---|---|
| CMS | WordPress |
| Backend | PHP |
| Admin Interface | React, @wordpress/element |
| Build Tool | @wordpress/scripts |
| Frontend | HTML5, CSS3, JavaScript ES6+ |
| State Management | WordPress Interactivity API |
| Data Communication | WordPress REST API |
| Database | MySQL / MariaDB |
| Dependencies | Composer, npm |
| Phone Validation | libphonenumber-for-php-lite |
| Development Environment | XAMPP |
| Version Control | Git & GitHub |

## Installation

### Requirements

| Dependency | Requirement |
|---|---|
| WordPress | 6.8 or later |
| PHP | 8.1 or later, subject to Composer requirements |
| Database | MySQL or MariaDB |
| Web Server | Apache with .htaccess support |
| Composer | Required for PHP dependencies |
| Node.js | 22, for rebuilding admin assets |
| npm | Required for admin build tools |

Development environment: WordPress 7.2, PHP 8.3 and XAMPP.

Required PHP extensions must satisfy `composer.lock`, including DOM and iconv. The mbstring extension is recommended.

### 1. Clone the repository

```bash
git clone https://github.com/mrkushal-web/university-wordpress.git university-theme
```

During development, the latest implementation is available on the `feature/programs-module` branch. Once the integration workflow is complete, the final version will be available on `main`.

Place the theme inside:

```text
wp-content/themes/university-theme/
```

### 2. Install PHP dependencies

Run the following command from the theme directory:

```bash
composer install --no-dev --prefer-dist
```

### 3. Activate the theme

- Open the WordPress administration dashboard.
- Navigate to Appearance → Themes.
- Activate University Theme.
- Navigate to Settings → Permalinks.
- Select Post name and save.

### 4. Import sample content

Import the supplied database or WXR export.

Verify the following after importing:

- Published programmes and taxonomy assignments.
- Featured images and media attachments.
- Programme metadata and content sections.
- Primary and Footer menu assignments.
- Site title and privacy policy configuration.

A database export together with the uploads directory is recommended for a complete local migration.

### 5. Build admin assets

Compiled React assets are included in `build/admin/`.

To regenerate the assets:

```bash
npm ci
npm run build
```

For development mode:

```bash
npm start
```

Frontend JavaScript modules are loaded directly by WordPress and do not require the React build process.

---

## Architecture

The theme separates content registration, custom routing, reusable templates, interactive functionality and tracking into dedicated modules.

```mermaid
flowchart TD
    A[WordPress Core] --> B[Custom Theme]
    B --> C[PHP Templates]
    B --> D[Programs Module]
    B --> E[React Admin UI]
    B --> F[Interactivity API]
    B --> G[Click Tracking]

    D --> H[CPT and Taxonomy]
    D --> I[REST Meta Fields]
    D --> J[Custom Routing]

    F --> K[Programme Filtering]
    F --> L[Registration Form]
    F --> M[Navigation and Slider]

    G --> N[REST Endpoint]
    N --> O[Protected JSON Lines Log]
```

### Folder Structure

<details>
<summary><strong>View complete theme folder structure</strong></summary>

<br>

```text
university-theme/
├── assets/
│   ├── fonts/
│   ├── images/
│   └── js/
│       ├── interactivity.js
│       └── tracking.js
├── build/
│   └── admin/
├── inc/
│   ├── post-types.php
│   ├── custom-fields.php
│   ├── routing.php
│   ├── programme-filter.php
│   ├── lead-form.php
│   ├── lead-handler.php
│   ├── tracking.php
│   └── tracking-template-hooks.php
├── screenshots/
│   ├── desktop-homepage.png
│   ├── tablet-programmes.png
│   └── mobile-programme-details.png
├── src/
│   └── admin/
├── template-parts/
│   ├── programme-card.php
│   └── programme-listing.php
├── .gitignore
├── archive-program.php
├── composer.json
├── composer.lock
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── package.json
├── package-lock.json
├── README.md
├── screenshot.png
├── single-program.php
├── style.css
├── TASK-UNDERSTANDING.md
└── taxonomy-program-type.php
```

</details>

### Module Responsibilities

| File / Directory | Responsibility |
|---|---|
| `functions.php` | Theme initialization, assets and PHP includes |
| `inc/post-types.php` | Custom post type and taxonomy |
| `inc/custom-fields.php` | REST-enabled programme metadata |
| `inc/routing.php` | Custom rewrite rules |
| `inc/programme-filter.php` | Programme listing endpoint |
| `inc/lead-form.php` | Registration popup |
| `inc/lead-handler.php` | Server-side form validation |
| `inc/tracking.php` | Tracking helper, validation and log storage |
| `inc/tracking-template-hooks.php` | Tracking attributes for generated links |
| `src/admin/` | React admin source files |
| `build/admin/` | Compiled admin assets |
| `template-parts/` | Reusable programme components |
| `assets/js/interactivity.js` | Frontend interactive functionality |
| `assets/js/tracking.js` | Delegated click tracking |
| `screenshots/` | Responsive website previews |
| `screenshot.png` | WordPress theme preview |
| `style.css` | Styling and responsive layouts |

## Programs Module

### Content Structure

| Property | Value |
|---|---|
| Custom Post Type | `program` |
| Post Type Label | Programs |
| Rewrite Slug | `programmes` |
| Taxonomy | `program-type` |
| Taxonomy Type | Hierarchical |
| Taxonomy Terms | Undergraduate, Postgraduate |

### Custom Fields

| Field | Meta Key | Data Type |
|---|---|---|
| Academic Year | `academic_year` | String |
| Duration | `duration` | String |
| Content Sections | `content_sections` | Array |

Content sections support a title, description and optional image.

Metadata is registered using `register_post_meta()` with REST support, sanitization and permission checks.

### React Admin Interface

The custom programme editor supports:

- Adding and removing content sections.
- Reordering sections.
- Collapsing and expanding individual sections.
- WordPress Media Library integration.
- Academic year and duration management.
- REST-enabled metadata saving.

### Sample Programmes

| Undergraduate | Postgraduate |
|---|---|
| Bachelor of Computer Applications (BCA) | Master of Computer Applications (MCA) |
| Bachelor of Engineering (B.E.) | Master of Engineering (M.E.) |
| Bachelor of Business Administration (BBA) | Master of Business Administration (MBA) |
| Bachelor of Science (B.Sc.) | Master of Science (M.Sc.) |
| Bachelor of Commerce (B.Com.) | Master of Commerce (M.Com.) |

### Frontend Routes

| Route | Description |
|---|---|
| `/programmes/` | All programmes grouped by programme type |
| `/programmes/undergraduate/` | Undergraduate programmes |
| `/programmes/postgraduate/` | Postgraduate programmes |
| `/programmes/{program-slug}/` | Programme detail page |

Custom rewrite rules support the required URL structure, with context-aware page headings and breadcrumbs.

### Reusable Programme Cards

A shared PHP template renders the featured image, programme title, academic year and duration.

| Desktop | Tablet | Mobile |
| :---: | :---: | :---: |
| 3 Columns | 2 Columns | 1 Column |

Cards include accessible links, image alternative text, keyboard focus states and tracking attributes.

### Programme Detail Page

Each individual programme page includes:

- Programme title and featured image.
- Programme type and archive link.
- Academic year and duration.
- Main programme content.
- Dynamic content sections.
- Apply Now and Enquire Now controls.
- Back to Programmes navigation.
- Click tracking integration.

---

## WordPress Interactivity API

The frontend uses the native WordPress Interactivity API without jQuery.

| Component | Functionality |
|---|---|
| Navigation | Responsive mobile menu |
| Hero Slider | Previous, next and pagination controls |
| Registration Popup | Opening, closing and focus management |
| Dynamic Fields | Programme, country and city selection |
| Registration Form | Validation, loading, errors and confirmation |
| Programme Filtering | REST fetching and dynamic content updates |

Programme filtering updates the URL using `history.pushState()` without requiring a full-page reload.

Browser Back and Forward navigation restores the appropriate filter state. Filter links continue working when JavaScript is disabled.

Loading, empty and error states are included.

## REST API

### Programme Listing

| Method | Endpoint |
|---|---|
| `GET` | `/wp-json/programs/v1/listing?filter=all` |
| `GET` | `/wp-json/programs/v1/listing?filter=undergraduate` |
| `GET` | `/wp-json/programs/v1/listing?filter=postgraduate` |

The endpoint returns server-rendered programme listing content and programme counts.

### Click Tracking

| Method | Endpoint |
|---|---|
| `POST` | `/wp-json/programs/v1/track` |

The tracking endpoint accepts validated JSON click-event payloads from logged-in and anonymous visitors.

## Registration Form

The registration popup includes programme selection, personal information, country and city selection, international phone validation and email validation.

```mermaid
flowchart LR
    A[Form Submission] --> B[Frontend Validation]
    B --> C[AJAX Request]
    C --> D[Server Validation]
    D -->|Valid| E[Thank You]
    D -->|Invalid| F[Error Message]
    F --> A
```

Implemented functionality:

- Dynamic programme selection.
- Automatic international phone country codes.
- Client-side and server-side validation.
- International phone validation through Composer.
- Duplicate submission prevention while a request is in progress.
- 30-second request timeout.
- Loading and error states.
- Thank-you confirmation.
- Form reset after successful validation.

The registration form demonstrates validation and confirmation functionality.

---

## Click Tracking

The reusable `program_track_attr()` PHP helper generates click-event payloads using `wp_json_encode()` and `esc_attr()`.

A delegated JavaScript listener captures tracked elements and transmits their payloads using the Fetch API with `keepalive: true`.

```mermaid
flowchart LR
    A[User Click] --> B[data-track Attribute]
    B --> C[JavaScript Listener]
    C --> D[REST API]
    D --> E[Payload Validation]
    E --> F[JSON Lines Log]
```

Tracking does not block normal navigation and supports dynamically rendered programme cards without rebinding listeners.

### Tracked Elements

- Programme cards.
- Programme filter links.
- Breadcrumb links.
- Programme type links.
- Apply Now and Enquire Now.
- Back to Programmes.
- Header and footer navigation.
- Hero slider controls.
- Registration form controls.

### Security Controls

| Protection | Implementation |
|---|---|
| Request Verification | REST nonce |
| Payload Validation | Strict JSON structure and allowed fields |
| Event Validation | Link and button event allowlist |
| Request Limits | Maximum payload size |
| Privacy | No form values, cookies, full IP addresses or query strings recorded |
| File Writing | Exclusive locking with `LOCK_EX` |
| Directory Protection | `.htaccess` and `index.php` |
| Log Capacity | Configurable 10 MiB default limit |

The REST nonce provides basic request verification but does not replace authentication or production rate limiting.

### Log Storage

```text
wp-content/uploads/logs/data-track.log
```

The log directory and protection files are created automatically.

```text
uploads/
└── logs/
    ├── .htaccess
    ├── index.php
    └── data-track.log
```

Each tracking event is appended as one JSON line with a server-generated timestamp.

The log path and capacity can be customized using the following filters:

| Filter | Purpose |
|---|---|
| `university_tracking_log_path` | Customize the log file location |
| `university_tracking_max_bytes` | Customize the maximum log capacity |

Apache access rules restrict direct access to the log. Other web servers require an equivalent server-level deny rule.

The log should be archived manually before reaching its configured capacity. Additional server-side rate limiting is recommended for production deployment.

Generated logs are excluded from Git and supplied separately.

### Sample Tracking Records

The following 14 records were collected during local development and regression testing.

Original timestamps, page URLs and payloads have been preserved. Timestamps are recorded in UTC.

<details>
<summary><strong>View 14 recorded JSON Lines events</strong></summary>

<br>

```jsonl
{"timestamp":"2026-12-09T17:50:15+00:00","page_url":"/university/programmes/bachelor-of-computer-applications-bca/","payload":{"type":"click","event":"link","link":{"label":"programmes"},"content_data":{"sectionName":"breadcrumb","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-09T17:50:34+00:00","page_url":"/university/programmes/","payload":{"type":"click","event":"link","link":{"label":"social-x"},"content_data":{"sectionName":"footer","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-09T18:59:22+00:00","page_url":"/university/programmes/bachelor-of-engineering-b-e/","payload":{"type":"click","event":"link","link":{"label":"programme-type-3"},"content_data":{"sectionName":"breadcrumb","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-09T19:48:29+00:00","page_url":"/university/","payload":{"type":"click","event":"button","button":{"label":"previous-slide"},"content_data":{"sectionName":"homepage-hero","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-09T19:48:37+00:00","page_url":"/university/","payload":{"type":"click","event":"button","button":{"label":"apply-now"},"content_data":{"sectionName":"header","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-09T19:48:51+00:00","page_url":"/university/programmes/","payload":{"type":"click","event":"link","link":{"label":"filter-undergraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-09T19:48:54+00:00","page_url":"/university/programmes/undergraduate/","payload":{"type":"click","event":"link","link":{"label":"filter-postgraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-09T19:48:57+00:00","page_url":"/university/programmes/postgraduate/","payload":{"type":"click","event":"link","link":{"label":"programme-25"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-09T19:49:01+00:00","page_url":"/university/programmes/master-of-business-administration-mba/","payload":{"type":"click","event":"link","link":{"label":"apply-now"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-09T19:49:03+00:00","page_url":"/university/programmes/master-of-business-administration-mba/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-09T19:49:39+00:00","page_url":"/university/","payload":{"type":"click","event":"button","button":{"label":"close-enquiry-form"},"content_data":{"sectionName":"lead-form","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-09T19:50:57+00:00","page_url":"/university/programmes/master-of-business-administration-mba/","payload":{"type":"click","event":"link","link":{"label":"back-to-programmes"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-09T19:51:05+00:00","page_url":"/university/programmes/postgraduate/","payload":{"type":"click","event":"link","link":{"label":"filter-all"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-09T19:52:24+00:00","page_url":"/university/","payload":{"type":"click","event":"button","button":{"label":"submit-enquiry-form"},"content_data":{"sectionName":"lead-form","uiComponent":"componentButton"}}}
```

</details>

> The supplied log contains 172 parseable JSON records, including one initial manual endpoint test. Tracking records represent click events rather than successful registration submissions.

---

## Security, Accessibility & Performance

<details>
<summary><strong>Security</strong></summary>

<br>

- Nonce verification and REST permission callbacks.
- Capability checks for programme metadata updates.
- Server-side validation and input sanitization.
- Context-appropriate output escaping.
- Strict tracking payload validation.
- Protected log storage and file locking.
- Request size and log capacity restrictions.
- Programme and taxonomy relationship validation.

</details>

<details>
<summary><strong>Accessibility</strong></summary>

<br>

- Semantic HTML and accessible form labels.
- Skip to Content navigation.
- Keyboard navigation and visible focus states.
- Image alternative text.
- Accessible breadcrumbs.
- Native HTML dialog functionality.
- Live announcements for interactive states.
- Reduced-motion support.
- Responsive layouts.

</details>

<details>
<summary><strong>Performance</strong></summary>

<br>

- Optimized WebP images.
- Appropriate image loading priorities.
- Reusable PHP templates.
- Compiled React admin assets.
- Native browser APIs.
- Removal of unused JavaScript.
- Delegated click tracking.
- Asset versioning for cache management.

</details>

## Testing

The optimized theme was tested in the local WordPress development environment.

| Functionality | Status |
|---|:---:|
| Responsive homepage and navigation | Passed |
| Homepage hero slider | Passed |
| Custom React programme editor | Passed |
| Programme archive and detail routes | Passed |
| Dynamic programme filtering | Passed |
| Browser history navigation | Passed |
| Registration popup | Passed |
| Form validation | Passed |
| International phone validation | Passed |
| Thank-you confirmation | Passed |
| Click tracking | Passed |
| PHP and JavaScript syntax checks | Passed |

Additional isolated PHP and JavaScript checks were reported as passing. These checks complement local WordPress runtime testing rather than replace it.

### Tracking Validation

| Test | Expected HTTP Status |
|---|:---:|
| Valid tracking request | `201 Created` |
| Invalid tracking payload | `400 Bad Request` |
| Missing nonce | `403 Forbidden` |
| Direct log file access | `403 Forbidden` |

---

## Git Workflow

The project follows a structured feature-branch development workflow.

### Branch Structure

```mermaid
flowchart TD
    A[main] --> B[uat]
    B --> C[dev]
    C --> D[feature/programs-module]
```

### Integration Workflow

```mermaid
flowchart LR
    A[feature/programs-module] -->|Pull Request| B[dev]
    B -->|Pull Request| C[uat]
    C -->|Pull Request| D[main]
```

Development changes are organized into incremental feature, fix, documentation and refactoring commits.

The final optimization commit is `95071bd`.

Integration is pending at this documentation revision. Changes reach integration branches through pull requests rather than direct commits.

All four branches and the merged pull request history will be retained for review.

Compiled assets are committed, while `node_modules/`, `vendor/` and generated log files are excluded.

## Decisions & Limitations

- A classic theme provides direct control over custom templates, routing and frontend layouts.
- REST API-based programme filtering was implemented as an additional enhancement.
- Both detail-page CTAs reuse the existing registration popup.
- The registration form demonstrates validation and confirmation without storing or emailing submissions.
- Phone validation checks number structure and type, not ownership or active service.
- Country and city options use a limited demonstration dataset.
- The fixed tracking log filename takes precedence over the conflicting daily filename instruction.
- Logs use a configurable storage limit instead of automatic daily rotation.
- Sample programme information, contact details and navigation destinations require verification before production use.

## Plan vs Actual

The original development plan is available in [TASK-UNDERSTANDING.md](TASK-UNDERSTANDING.md).

| Planned Approach | Final Implementation |
|---|---|
| Classic WordPress theme | Implemented using modular PHP templates |
| React programme editor | Implemented with repeatable content sections |
| Custom programme routing | Implemented with context-aware templates |
| Interactivity API filtering | Extended to navigation, slider and registration form |
| REST click tracking | Implemented with validation, file protection and storage limits |
| Responsive Figma implementation | Extended with accessible desktop and mobile layouts |
| Form validation | Enhanced using international phone validation through Composer |

## Final Verification

- [x] Custom WordPress theme
- [x] Ten published sample programmes
- [x] React admin interface
- [x] Custom programme routing
- [x] Reusable programme cards
- [x] WordPress Interactivity API
- [x] Click tracking REST endpoint
- [x] Protected tracking logs
- [x] Responsive frontend
- [x] Code optimization and local testing
- [x] WordPress theme preview
- [x] Desktop, tablet and mobile documentation previews
- [ ] Final compiled asset verification
- [ ] Database or WXR export
- [ ] Pull request integration

---

<div align="center">

### Developer

**Kushal Mukherjee**

WordPress Development · Frontend Development · Custom Theme Development

[![GitHub](https://img.shields.io/badge/GitHub-mrkushal--web-181717?style=for-the-badge&logo=github)](https://github.com/mrkushal-web)

---

<sub>University Website — WordPress Programs Module</sub>

</div>