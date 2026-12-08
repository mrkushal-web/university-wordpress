# Task Understanding
**Candidate:** Kushal Mukherjee  
**Project:** University Website – Programs Module | TPOTS

## 1. Project summary

I will build a responsive university website based on the provided Figma design.
The website will include the homepage, programme listings, detail pages and lead form with a thank-you message.
I will register a Programs post type and taxonomy with ten sample programmes.
A custom React admin panel will manage academic year, duration and repeatable content sections.
I will use the WordPress Interactivity API for filtering and the REST API for click tracking.
The website will use custom code without plugins and follow the required Git workflow.

## 2. Development plan

| Work | Minutes |
|---|---:|
| Task understanding, Git and local setup | 60 |
| CPT, taxonomy and sample content | 30 |
| Custom fields and React admin panel | 75 |
| Figma layouts, lead form and responsive styling | 105 |
| Routing, programme cards and detail pages | 45 |
| Interactivity API filtering | 45 |
| Click tracking and protected logs | 60 |
| Testing, documentation and submission | 60 |
| Total | 480 |

## 3. Theme architecture

I will use a classic theme in XAMPP for direct control over PHP templates and custom functionality. Planned folders: assets/ (CSS and images), inc/ (CPT, meta, routing and tracking), src/ (React and interactivity), build/ (compiled files), and template-parts/ (reusable cards).

## 4. Technical approach

Development: Register program and program-type with Undergraduate and Postgraduate terms. Use register_post_meta() with REST support, React and @wordpress/scripts for the repeater, including media selection, reordering and secure saving. Build the required /programmes routes and responsive cards.

Interactivity: Use the native WordPress Interactivity API for filtering, URL updates, loading and empty states, with working links when JavaScript is disabled.

Tracking: Use a reusable PHP helper for data-track attributes, vanilla JavaScript and a validated REST endpoint. Append JSON Lines with file locking to protected logs, without personal data.

## 5. Assumptions and questions

Assumptions: Mobile layouts and programme detail pages will follow the desktop design style. Category slugs will be reserved to avoid routing conflicts. If no lead storage requirement is confirmed, the form will demonstrate validation and a thank-you state only.

Questions: Should lead submissions be stored or emailed? Where should Apply Now link to? Should logs use the fixed uploads/logs/data-track.log filename or daily files? If no answer arrives, I will use the fixed filename and document the decision.

## 6. Git workflow and risks

Create uat from main, dev from uat, and feature/programs-module from dev. Make small, meaningful commits on the feature branch only. Merge through pull requests: feature → dev → uat → main. Keep logs and node_modules out of Git.

React, routing and filtering may require extra testing. If time is short, I will skip optional bonus features first. The final README will document setup, build, decisions, real tracking samples and any changes to this plan.

## 7. AI declaration

Tool used: ChatGPT (OpenAI). AI assistance was used to review the assessment, understand the Figma screenshot, plan the architecture and draft this document and video script. Further AI use and prompts will be recorded in a separate document for the final submission. Development and testing are planned, not yet completed.
