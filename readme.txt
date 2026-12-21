=== Unapp ===
Contributors: colorlib
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.7.1
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Tags: blog, one-column, rtl-language-support, wide-blocks, block-patterns, block-styles, custom-colors, custom-logo, custom-menu, editor-style, featured-images, full-site-editing, style-variations, template-editing, threaded-comments, translation-ready

Unapp is a free lightweight block theme with nineteen starter sites, built entirely for the WordPress Site Editor.

== Description ==

Unapp is a modern, block-based WordPress theme for presenting an app, SaaS product or startup. Everything is built with core blocks and configured through theme.json, so the whole site — colors, fonts, spacing, header, footer and every landing-page section — can be edited visually in the Site Editor without touching code.

**WooCommerce**

Unapp ships its own shop, product, cart, checkout, order-confirmation and product-search templates, plus storefront patterns and a Shop starter site, so a store looks like the rest of your site rather than like the plugin's defaults.

**Starter sites**

Appearance → Starter Sites walks you through three steps — the starter, your name and look, and any plugin it needs — and offers nineteen complete designs, each with its own palette, typeface, home page, supporting pages and menu: SaaS & app, Portfolio, Church, Blog & magazine, Fitness studio, Restaurant, Agency, Shop, Property, Practice, Courses, Conference, Finance & advisory, Home Services, Cleaning, Salon & Barber, Coach & Consultant, Photographer and Nonprofit. Applying one creates the pages and sets your front page. No page, post or image is ever deleted — switching starter adds new pages and leaves your old ones in the Pages list — and the styles, header and footer it replaces are kept as revisions.

**What's included**

* **180+ section patterns** covering everything a product site needs: five heroes, nine feature layouts, testimonials, logo clouds, ratings, case studies, press, three pricing layouts, FAQ, five calls to action, timeline, values, careers, offices, security, changelog, documentation, contact and more.
* **13 full-page starters** — SaaS landing page, Features, Pricing, Customers, About, Contact, Careers, Help centre, Changelog, Legal, Coming soon and two more — inserted from the pattern modal when you create a page.
* **Twenty-two pattern categories** in the inserter — one per job (Heroes, Features, Social proof, Pricing, Calls to action, Content & blog, Company, Utility, Full pages) and one per starter's kind of business — so a big library stays findable.
* Section styles for any Group, Columns or Column: Card, Soft background, Dark, Gradient, Frosted glass, Outline and Elevated — switch the look of a section with one click.
* Block styles: Checklist, Dashed, Numbered steps and Two columns (List); Device frame, Browser frame and Framed (Image); Testimonial card (Quote); FAQ card (Details); Comparison (Table); Gradient line (Separator); Text link with arrow (Button); Divided (Columns).
* **Mix-and-match styles**: twelve colour palettes × five typography presets = 60 combinations, plus twelve curated looks that pair a palette with its typeface. Switch either independently from Appearance → Editor → Styles.
* **Five typography presets** with self-hosted variable fonts: Poppins & Nunito, Inter, Fraunces & Inter, Space Grotesk & Inter, and Manrope.
* **Twenty templates**, six of them for WooCommerce, including author, category, tag and date archives, plus Page and Post layouts with a sidebar.
* **WordPress 7.0 blocks** used where they belong: a native Accordion FAQ, breadcrumbs on posts and pages, result counts on archives and reading time in post meta — all degrading quietly on WordPress 6.6–6.9.
* Blog, archive, search, single, page, no-title page and 404 templates with comments and pagination.
* Consistent content styling: block and classic (shortcode) content share the same alignment ladder, captions, galleries, tables, code and vertical rhythm.
* Six locally hosted font families — Poppins, Nunito, Inter, Fraunces, Space Grotesk and Manrope — with no external requests, plus fluid typography and a consistent spacing scale.
* No jQuery, no icon fonts, no framework. Front-end JavaScript is three small scripts — the stat counter, the monthly/yearly price switch and the dark-mode toggle — each loaded only on pages that use it.

== Installation ==

1. In your WordPress dashboard go to Appearance → Themes → Add New → Upload Theme.
2. Upload the zip file, click Install Now, then Activate.
3. On a brand-new install Unapp immediately creates a "Home" page (the landing page, template "Page (No Title)") and a "Blog" page and assigns them under Settings → Reading. Both are ordinary pages: edit the front page like any other page, or open Appearance → Editor for the header, footer, colors and templates.
4. On a site that already has content — a static front page or a blog of latest posts — nothing changes on activation; a notice on the Dashboard/Themes screen offers a one-click "Set up the Unapp front page" instead. You can always switch back under Settings → Reading.

**Building the landing page by hand**

Create a page, choose the "Home landing page" pattern from the pattern modal (Patterns → Pages), set the template to "Page (No Title)" and select it under Settings → Reading → A static page. Developers can disable the automatic setup with `add_filter( 'unapp_auto_setup_front_page', '__return_false' );`.

== Documentation ==

Full documentation ships in the docs/ folder of the theme's repository:

* getting-started.md — install, starter sites, editing, forms, changing the look
* design-tokens.md — the spacing scale, radii, type roles and widths every pattern uses
* extending.md — child theme, adding a starter site, adding patterns, changing the form

A ready-made child theme is in the repository's child-theme/ folder (https://github.com/ColorlibHQ/unapp).

== Updates ==

Unapp is distributed outside the WordPress.org directory, so it carries an Update URI header and checks https://updates.colorlib.com twice a day through the hook WordPress provides for exactly that. Updates then appear in Dashboard → Updates like any other theme.

The check sends the theme version, your WordPress and PHP versions, your locale, whether the site is multisite, and a one-way hash of the site URL so installs can be counted as sites rather than requests. It sends no site name, no email address and no personal data. Add the `unapp_check_for_updates` filter returning false to switch the check off, or `unapp_update_payload` to trim what it sends. See docs/updates.md.

== Accessibility ==

Unapp aims to meet the WordPress accessibility-ready requirements and WCAG 2.1 level AA where a theme can influence the outcome.

* Every colour palette meets AA contrast for body text, buttons and muted text; button labels were chosen for contrast rather than looks.
* A skip link, one main/header/footer landmark per page, and a continuous heading outline with no skipped levels.
* A single, high-contrast focus ring on every interactive element, which switches to the section's own text colour on dark and gradient backgrounds.
* Full keyboard operation: the navigation, its mobile overlay, the accordion, the lightbox and every form control are reachable and operable by keyboard alone.
* Motion respects `prefers-reduced-motion`: the stat counter does not animate and its final values are already in the markup.
* Text can be resized to 200% and reflows to a single column without loss of content or function.
* Images in patterns carry alt text or are marked decorative; no content is conveyed by colour alone.
* The dark reading mode keeps every palette above 4.5:1 on the dark ground; the closest is 4.85:1.

**How this was tested.** A scripted keyboard pass tabs through the front page, the shop and the blog: 54, 70 and 45 stops respectively, every one of them visible and carrying a focus indicator, with no keyboard traps. Landmarks, heading order, alt text, form labels and empty links are checked on every template. Colour contrast is computed from the palette files for body text, muted text and button labels, in both reading modes.

If you find an accessibility barrier, please report it on the theme's support forum so it can be fixed.

== One-page setup and business profile ==

The final setup step previews your selected homepage sections, business details, logo, colors, typography and main action before applying them. Choose an optional main action in Name and look; preview it at desktop, tablet or mobile widths. Preview and import share content generation. The homepage preview is private, uses a permission-checked POST and changes no live content or settings. Supporting-page links, external actions, purchase controls and submissions are inactive. Build my site applies and publishes the choices shown in the setup summary.

The wizard's optional homepage section picker lets you omit unneeded sections while preserving the introduction, closing action and final notice. Navigation and homepage links account for omitted sections. Full-site supporting pages remain included. Choose Start guided content pass in Finish your website to review the sections actually saved: open each section or its images in the native editor, save changes, refresh the guide and mark it reviewed. New sections have clear List View names. Reviews reset for edited sections and never silently approve the rest of your site.

Appearance → Finish your website is the return point after setup: business details, branding, homepage editing, contact forms and launch checks, with a suggested next step. Its main-action selector connects generated header, hero and closing buttons to calls, email, bookings, quotes or your WooCommerce Shop page. It preserves secondary links and directly edited buttons. Call/email actions follow Business profile updates; Keep starter buttons restores original actions. All editing remains native to WordPress.

Full website matches the live demo layout, including supporting pages and a Blog page. Choose One-page website for section navigation. The theme uses your own posts and products by default. On a test site, choose Include demo content in Quick setup or the final wizard step to publish example posts and download photos from colorlibhub.com. Shop adds six out-of-stock products priced in the store currency. Review examples in Finish your website. Undo retains media and categories. Colors, fonts, location, services and opening hours are optional; Shop still requires WooCommerce and its store pages.

Appearance → Business profile updates shared public details created by the wizard on the current starter's pages and footer. Directly edited fields, older pages and other demo copy are preserved. Review your content before launch. Add supporting pages later without rebuilding your homepage or design. An untouched starter menu expands automatically; custom menus stay intact. The latest page addition has a guarded Undo under Starter Sites.

== Make it yours ==

Appearance → Make it yours links to WordPress's native branding, Styles and Navigation tools and offers three header and three footer presets. Preview a layout at desktop, tablet or mobile width before applying it. Presets save ordinary template parts and carry over the current menu, logo size and header action where the selected layout includes them. Applying replaces that part's other content; the latest change can be undone unless the part is subsequently edited. Native revisions are preserved when enabled. Pages, menus and global styles remain separate and editable in WordPress.

== Launch checklist ==

Appearance → Launch checklist checks starter pages, sample contacts, unfinished links and unavailable form selections. It links to affected content and lets you record reviews of business details, contact delivery and mobile behavior. Reviews reset after relevant edits. Checks never publish pages or send a test message. Blog posts and unrelated pages need your own review.

== Frequently Asked Questions ==

= How do I add a contact or newsletter form? =

Open Appearance → Launch checklist → Contact form to choose automatic detection, email-only contact or a specific published form. Supported plugins include WPForms, Contact Form 7, Gravity Forms, Fluent Forms, Forminator, Ninja Forms, Kali Forms, Everest Forms, HappyForms and Jetpack. The choice updates Unapp contact sections without rewriting pages; directly inserted forms keep their own settings. A missing selected form uses the email fallback and is flagged. For a newsletter, add your newsletter plugin's block in place of a Subscribe button.

= How do I change the colors? =

Appearance → Editor → Styles. Pick any of the twelve palettes and five typefaces, or edit the palette. All patterns use palette slugs, so a palette change updates every section.

= Do I need WordPress 7.0? =

No — Unapp runs on WordPress 6.6 and later. A few patterns use blocks that arrived in 7.0 (the Accordion FAQ, breadcrumbs, result counts, reading time). On older versions those patterns are hidden and the blocks render nothing, so the rest of the theme is unaffected.

= Can I use the sections on other pages? =

Yes. Every section is a pattern: open the block inserter, choose the Patterns tab and look under "Unapp" for the whole library, or one of the narrower categories — Heroes, Features, Social proof, Pricing, Calls to action, Content & blog, Company and Utility.

= Where are the placeholder logos and avatars from? =

They are simple SVGs drawn for this theme — invented brand names for the logo cloud and duotone silhouettes for the team and testimonials. Nothing is licensed from a third party, so replace them with your own at any time.

== Changelog ==

= 2.7.1 =
* Add Appearance → Share your site. Administrators can opt in to a private Colorlib review, check status and withdraw without a plugin.

= 2.7.0 =
* Give all 19 starters their own site styles, headers, footers and blog layouts. Refresh 59 supporting pages and the starter previews.
* Choose Quick setup or guided setup. Optionally publish illustrated example posts and, for Shop, out-of-stock WooCommerce products. Leave the checkbox clear to keep your own content.
* Review examples from Finish your website. Undo keeps downloaded images and categories. Existing sites keep their saved layouts.

= 2.6.3 =

* Match the live demo layouts by default with Full website. Shop uses Simple navigation with the main action in the hero. Preserve the starter introduction and omit empty business cards when only a site name is supplied. Existing sites keep their saved layouts.

= 2.6.2 =
* Give all 19 starters distinct opening layouts and refresh the starter finder previews. Saved pages keep their existing designs.
* Bring timetables, support options, service menus and selected work forward. Keep image replacement, section swaps and Undo available in WordPress.

= 2.6.1 =
* Offer 480px and 800px versions of the bundled starter photos. Load layout and block variation CSS on demand. Use a lightweight browser dialog for simple mobile menus and keep WordPress controls for complex navigation. Tested on WordPress 7.2.
* Use a compact header and footer on sites using the default template parts. Saved parts and starter-specific designs remain available.
* Use system body text and one local Poppins weight for default headings, buttons and branding. Keep all five typography presets.
* Load six block styles on demand and compact the CSS in distributed ZIPs. Update the theme description to reflect 19 starters and 232 section patterns.

= 2.6.0 =
* Nineteen free native starters, including Home Services, Cleaning, Salon & Barber, Coach & Consultant, Photographer and Nonprofit.
* Niche finder, personalized preview, one-page/full setup and a unified Finish your website workspace.
* Shared business/service cards, guided page/image editing, native editor return shortcuts and safe section/header/footer swaps with Undo.
* Contact-form selection, launch checklist and separate optional recommendations.
* Original bundled imagery, responsive polish, hardened imports and automated integration/browser checks.



= 2.5.10 =
* Update requests no longer name the site. WordPress's default User-Agent carries the site address; the update check and core's package download to updates.colorlib.com now send only the theme and WordPress versions, so the one-way site identifier is the only thing that tells installs apart.

= 2.5.9 - 2026-09-18 =
* Fixed: the theme sold three different names for the same three plans. Every pricing pattern now says Starter, Pro and Business.
* Fixed: the header and footer menus rendered as unnamed navigation landmarks, so a screen reader announced both the same way.
* Fixed: the Starter Sites screen described an update check that a copy without the Update URI header never makes.

= 2.5.8 - 2026-09-18 =
* Fixed: the SaaS starter's FAQ offered a trial of a "Team" tier, but its pricing table sells Starter, Pro and Business. The FAQ now names Pro.

= 2.5.7 - 2026-09-17 =
* Fixed: the Finance starter's copy contradicted itself — the home page says the firm has been independent since 1998 while the adviser's biography said she founded it in 2009. She now joined in 2009 and has led it since.

= 2.5.6 - 2026-09-17 =
* Fixed: the SaaS starter's Contact page told visitors to "add your form plugin's block here". It now shows the active form plugin's form, or an email fallback, like every other contact section.
* Fixed: Contact Form 7 fields overflowed a phone-width contact card, and forms did not fill the card on wider screens.

= 2.5.5 - 2026-09-17 =
* Fixed: contact sections could show an administrator-only hint to visitors. Forms are now chosen when the page is displayed, so installing a form plugin later updates every contact page, and pages built with earlier versions are fixed by the update alone.
* Fixed: applying a starter could remove a header or footer customised in the Site Editor and replace the site's newest menu. Starters now keep their own menu, never delete a template part, and save the previous styles, header and footer as revisions.
* Fixed: activating the theme on an existing blog replaced its front page. Automatic setup now runs only on a fresh install; other sites get a one-click offer.
* Fixed: the bundled child theme did not load the parent stylesheet.
* Fixed: after applying a starter the Site Editor listed palettes and fonts twice.
* Fixed: the Midnight palette's buttons and the Conference footer were unreadable; text on gradients, the Dark section style and two hero bands now meet AA contrast in all twelve palettes.
* Fixed: every starter page now has exactly one h1, and every link and button on the starter pages goes somewhere, including the header button, which opens the starter's main page.
* Fixed: six niche pages carried SaaS sections; they have sections written for their business. Email sign-up boxes that were really search forms are now honest email buttons.
* Fixed: the dark-mode toggle was reversed for visitors whose system is set to dark.
* Fixed: the Shop starter could be applied without WooCommerce; WooCommerce templates and patterns are hidden until it is active.
* Fixed: layout details — 20px strips between sections, a stranded card in three-item grids on tablets, the header overflowing on phones, footer menus in capitals, the plain white mobile menu, focus rings on coloured sections, card heights and plan buttons.
* Update checks no longer include the site address in the request.
* Setup wizard: Remove clears the logo, Back keeps what you typed, failures are reported, and plugins that are installed but inactive get an Activate link.
* Faster: theme images carry width and height so they lazy-load, the variable fonts are trimmed to the weights used (72 KB smaller), and the contact form stylesheet loads only where a form is shown.
* Tested with WordPress 7.1.

= 2.5.4 - 2026-09-17 =
* Fixed: the Restaurant and Courses starter descriptions on Appearance > Starter Sites showed a literal \u2019 instead of an apostrophe.
* Fixed: the font credits named two families; the theme bundles six (Poppins, Nunito, Inter, Fraunces, Space Grotesk and Manrope).
* The translation template is regenerated from the current source. It had fallen behind 2.5.x, including the starter descriptions and the update notice.

= 2.5.3 - 2026-08-20 =
* Fixed: a starter site applied through WP-CLI did not apply its palette or typeface. WordPress finds the global styles post through a taxonomy term that wp_insert_post() drops when no user is logged in, so each attempt wrote to a post the site never read.
* Fixed: five niche call-to-action patterns used the category "call to action" where WordPress registers "call-to-action", so they were missing from that group in the inserter.

= 2.5.2 - 2026-08-20 =
* The companion plugin now sends the same update payload as the theme, including the one-way site identifier, so plugin installs can be counted too. It honours the same unapp_check_for_updates opt-out.
* The update disclosure on Appearance → Starter Sites now covers the plugin when it is active.

= 2.5.1 - 2026-08-20 =
* Fixed: the site tagline is displayed again. Every footer now renders it under the site title when one is set, and keeps its written line as a fallback when it is not.
* Fixed: the theme description said six starter sites and 70+ patterns; there are thirteen and 140+.

= 2.5.0 - 2026-08-20 =
* A three-step setup wizard: choose a starter, set the site name, logo, palette and typeface, then install anything the starter needs. Colour and typeface can now be chosen independently of the starter's own pairing.

= 2.4.0 - 2026-08-20 =
* Contact forms that render whichever form plugin you have; WooCommerce templates and a Shop starter; Restaurant and Agency starters; starter pages locked to their content; documentation and a child theme. Fixes a header overflow at 390px and a shop grid that dropped to two columns.

= 2.3.0 - 2026-08-19 =
* Six one-click starter sites with a selector under Appearance → Starter Sites. Forty-six niche patterns and a footer per starter, so every page of every starter is written for that kind of site. One measurement system across all 99 sections, sections that alternate ground by role, redrawn placeholder artwork, four new palettes, and button-contrast fixes in the Midnight and Mono palettes.

= 2.2.0 - 2026-08-19 =
* Colour and typography style variations you can mix (6 × 5), five typography presets with four new variable fonts, author/category/tag/date and sidebar templates, a sidebar template part, a native Accordion FAQ, breadcrumbs, result counts, reading time, sticky-header support, WooCommerce compatibility styles, post formats, RTL-safe CSS and an accessibility statement.

= 2.1.0 - 2026-08-19 =
* 36 new section patterns, 10 new page starters, 11 new block styles, 3 new section styles and 2 new colour variations. See CHANGELOG.md.

= 2.0.0 - 2026-08-18 =
* Complete rewrite as a block theme (Full Site Editing) — see CHANGELOG.md for details.
* Front page and blog page are created and assigned automatically on activation (or via a one-click notice).

= 1.0 =
* Initial release (classic theme).

== Copyright ==

Unapp WordPress Theme, (C) 2018-2026 Colorlib
Unapp is distributed under the terms of the GNU GPL v3 or later.

This theme bundles the following third-party resources:

Poppins font
Copyright 2020 The Poppins Project Authors (https://github.com/itfoundry/Poppins)
License: SIL Open Font License, Version 1.1 — assets/fonts/poppins/OFL.txt
Source: https://fonts.google.com/specimen/Poppins

Nunito font
Copyright 2014 The Nunito Project Authors (https://github.com/googlefonts/nunito)
License: SIL Open Font License, Version 1.1 — assets/fonts/nunito/OFL.txt
Source: https://fonts.google.com/specimen/Nunito

Inter font
Copyright 2020 The Inter Project Authors (https://github.com/rsms/inter)
License: SIL Open Font License, Version 1.1 — assets/fonts/inter/OFL.txt
Source: https://fonts.google.com/specimen/Inter

Fraunces font
Copyright 2018 The Fraunces Project Authors (https://github.com/undercasetype/Fraunces)
License: SIL Open Font License, Version 1.1 — assets/fonts/fraunces/OFL.txt
Source: https://fonts.google.com/specimen/Fraunces

Space Grotesk font
Copyright 2020 The Space Grotesk Project Authors (https://github.com/floriankarsten/space-grotesk)
License: SIL Open Font License, Version 1.1 — assets/fonts/space-grotesk/OFL.txt
Source: https://fonts.google.com/specimen/Space+Grotesk

Manrope font
Copyright 2018 The Manrope Project Authors (https://github.com/sharanda/manrope)
License: SIL Open Font License, Version 1.1 — assets/fonts/manrope/OFL.txt
Source: https://fonts.google.com/specimen/Manrope

Icons in assets/images/icons/ are based on Feather Icons
Copyright (c) 2013-2023 Cole Bemis
License: MIT — https://github.com/feathericons/feather/blob/main/LICENSE

Avatar placeholders in assets/images/avatars/, wordmark logos in assets/images/logos/ and the abstract placeholder images in assets/images/abstract/, and the original product and brand illustrations in assets/images/showcase/ were created for this theme by Colorlib and are released under the theme's GPL license. All names, quotes, prices and other demo content are fictional.

The WebP demonstration scenes in assets/images/showcase/ were created for this theme using OpenAI's image generation tool and are distributed under the theme's GPL license. They depict fictional products, venues, people and properties, not actual businesses or listings. Prompt and encoding details are recorded in .dev/starter-photography.json in the source repository.

Product screenshots and photos in assets/images/ were shipped with the original Unapp theme by Colorlib and are redistributed under the theme's GPL license.
