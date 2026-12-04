# SCCA block theme

A WordPress block theme that recreates the Skin Cancer College Australasia
website's look: the Mulish font, SCCA purple and orange, and the homepage
sections from the current iMIS RiSE site, each as a reusable block pattern.

## Requirements

* WordPress 6.6 or later (theme.json version 3). CI tests 6.6, the latest
  release and nightly.
* PHP 8.1 or later. CI tests 8.1 to 8.4.

## Install via ZIP

1. In WordPress, go to *Appearance > Themes > Add New Theme > Upload Theme*.
2. Upload `scca-v<version>.zip` from the latest GitHub release (not the
   "Source code" zip, which has the wrong folder name) and click
   *Install Now*, then *Activate*.

## Install manually

Copy the `scca` folder to `wp-content/themes/scca`, then activate it under
*Appearance > Themes*.

## After activating

1. **Logo:** *Appearance > Editor > Patterns > Header*, select the Site Logo
   block and upload `SCCA-logo.webp`.
2. **Menu:** in the same Header part, select the Navigation block and build the
   main menu (About Us, Education, SkinPro CPD, Membership, Accreditation,
   Events, Contact).
3. **Homepage:** *Settings > Reading*, set the homepage to a static page. The
   `front-page.html` template then shows the SCCA sections in order.
4. **Images:** add a background image to each carousel slide and each
   feature card (select the Cover block, then *Add media*).
5. **Placeholders:** replace every `[...]` text: testimonials, the SkinPro CPD
   description, footer contact details, and both acknowledgements. Use SCCA's
   current wording.
6. **Links:** the menu and buttons point to placeholder paths such as
   `/locate-a-doctor/` and `/cart/`. Point the iMIS-hosted ones (shop, cart,
   Locate a Doctor, event registration, profile) at the iMIS site for now.
   The **Member login** link in the top bar and **Portal login** in the
   footer both use `/portal-login/`; point them at the iMIS login page.
7. **Social links:** the *Stay connected* strip and the footer link to the
   LinkedIn, Facebook and Instagram home pages. Replace them with SCCA's
   own profile URLs.

## Sections (block patterns)

All are under *SCCA sections* in the block inserter:

| Pattern | What it is |
|---|---|
| Hero carousel | Rotating slides, each with an image, orange heading, text and button |
| Stay connected | Lavender strip with social links |
| Feature cards | Four image cards with a heading, text and button: 4 across on large screens, 2 on tablets, 1 on phones |
| Latest news | The three newest posts as cards (image, title, excerpt, date, Read more), with an All News button: 3 across, 2 on tablets, 1 on phones |
| SkinPro CPD promotion | Magenta band with a white panel |
| Upcoming events | Heading and a link to the iMIS events calendar |
| Patient resources | Orange band linking to SCAN your Skin |
| Testimonials | Three quote cards |
| Congress hero | Full-width purple banner for Congress pages, with the title and dates (add the Brisbane skyline as the background image) |
| Congress landing | The Congress landing content: a recap intro, a Save the Date band, three call-to-action cards and image placeholders |
| Split banner | Full-width title banner: a purple panel with a small label and heading beside a photo that fills the other half (set the photo as the Cover background) |
| Scan Your Skin landing | The Scan Your Skin home-page body (teal brand): the Accredited Doctor locate bar, "Are You At Risk?", "Did You Know?" (video + stats), the SCAN checklist and "What Should I Know?" |
| Course page | The body of a course page (used with the Course template): introduction + Course Information box, Features, Entry Requirements, intakes, dates, fees, CPD, a three-week timeline, testimonials and FAQs |
| Post grid (hidden) | The same news cards with pagination, used by the blog, archive and search templates |
| Event grid (hidden) | Event cards (image, title, event category, summary, Event details) with pagination, used by the events listing and event category pages |

## News pages

* **News listing** (`home.html`): the page set as *Posts page* under *Settings > Reading*. Create a page called **News** with the address `/news/` (the *Latest news* section's *All News* button and each article's *All news* link go there) and choose it as the Posts page. It shows a purple band with the heading, a short introduction and **topic chips** (the post tags), then the news cards, 12 to a page.
* **Category and topic pages** (`category.html`, `tag.html`, e.g. `/category/news/` or `/tag/advocacy/`): the same band with the category or topic name and its description, then its news cards.
* **News article** (`single.html`): a purple band with the category, title and date (DD/MM/YYYY); the featured image and text at a comfortable reading width; the article's topic chips; previous and next articles; *All news*; then the latest news. News imported by the Wormiss plugin (its iMIS news import) gets its iMIS tags as topics. Members-only articles show their teaser to visitors, as Wormiss decides.

## Course Education Pathway

* **Course Education Pathway** (section pattern): a purple title band, the introduction with a *Find your Course* box (links jump to each level), then a section each for Introductory, Essential, Advanced and Capstone courses and the Fellowship pathway. Each section has the Wormiss **Open events** block (Wormiss 0.47.0 or later) set to that level's event category, so it lists the events still open for enrolment, soonest first, and drops each one once its iMIS registration closes. Make the event categories *Introductory*, *Essential*, *Advanced*, *Capstone* and *Fellowship* (as sub-categories of Course; their slugs must be those words) and give events those types; change a section's type in the block's settings.

## Board page and member profiles

* **Board page** (page template): a grey band with the page's title, the page's own text (for example the introduction beside the *Relevant documents* box pattern), then a card for every published page under it: the member's photo in a circle, their name and their role, each linking to their profile. Cards follow the pages' *Order* (Page attributes), then the title.
* **Board member** (page template): a purple band with *Back to Our Board* (the page it sits under) and the member's photo in a circle beside their name and role in white, then their biography (the page's text), all lined up with the header.

To set it up: give the *Our Board* page the **Board page** template. For each member, add a page with *Our Board* as its **Parent**, the **Board member** template, their photo as the **Featured image**, their role (e.g. President) in the **Excerpt** box, their biography as the page's text, and an **Order** number (1 for the President, 2 for the next, and so on). The member then appears on the Board page by themselves; take them off by unpublishing their page. In the Site Editor the grid's preview lists every page; on the site it lists only the pages under the one shown.

* **Relevant documents** (section pattern): a purple box headed "Relevant documents" with a button per document; change each button's text and link.

## Congress microsite

The Australasian Skin Cancer Congress section has its own chrome, like Scan Your Skin. It uses SCCA's purple and orange (no separate colours), so the content area keeps the usual purple headings.

* **Congress** (page template): a purple hero with the page's title and *Excerpt* over the **Featured image**, then the page's content, between the **Header (Congress)** and **Footer (Congress)** parts. The header has a Register button, search and the Congress menu (Congress, Program, Speakers, Sponsors, Venue, Registration); the footer has Quick Links, contact details, the Acknowledgement of Country and the legal links.
* **Congress hero** and **Congress landing** (section patterns, under *SCCA sections*): the hero is the purple banner with the title and dates; the landing is the whole home-page content — a recap, a Save the Date band, the three call-to-action cards, and placeholders for the feature image and gallery.

To set it up: create the Congress pages (landing at `/congress/`, then `program`, `speakers`, `sponsors`, `venue`, `registration`, `call-for-speakers` under it) and give each the **Congress** template. On the landing page, insert the **Congress landing** pattern and replace the image placeholders (the dashed tiles) with real photos and a Gallery block. Set the Congress logo in the header part's **Image block** and the white SCCA logo and Accredited badge in the footer part. Point the **Registration** links at the iMIS registration page if registration stays in iMIS. Add the Brisbane skyline as the hero's background image and lower its overlay to let it show.

### Per-brand logos: use an Image block, not Site Logo

Set each brand's logo with an **Image block** in that brand's header — **Header (Congress)** or **Header (Scan Your Skin)**. In the Site Editor, open the header part, select the logo note, replace it with an **Image** block (the + button → Image → upload), and upload that brand's logo. The image is stored in that header part only, so the brands stay independent.

Do **not** put the brand logo in a **Site Logo** block. The Site Logo is a single, site-wide setting (WordPress's `custom_logo`), so setting it in one header changes it in *every* header that uses it — the main SCCA header included. The main **Header** uses the Site Logo on purpose (it is the primary site brand); the Scan Your Skin and Congress headers deliberately do not, which is what keeps their logos separate. If a brand header is already showing the wrong (shared) logo, open that header part in the Site Editor, remove the Site Logo block, and add an Image block instead. If you had edited the part before this fix, use the part's three-dot menu → **Clear customizations** first so it picks up the current theme version.

## Course pages

A **course** is an information page (a traditional education offering, unlike a one- or two-day event). It is a standalone WordPress page that **links out to the matching iMIS event** for the actual enrolment and management — the course page itself does not run the enrolment.

* **Course** (page template): a purple hero with the course level (the page's **Excerpt**, e.g. *Essential Course*), the title and a *Ready to learn more* button over the **Featured image**, then the page's content, between the usual header and footer.
* **Course page** (section pattern, under *SCCA sections*): the whole body — an introduction beside the **Course Information** box (jump links + *Register Now* / *Submit Course Enquiry*), then Features, Entry Requirements, Upcoming Course Intakes, Course Dates, Course Fees and CPD, the three-week **Course Timeline**, testimonials and the FAQ accordion. The hero, Course Information box and week cards are coloured in the theme's stylesheet, so they stay legible even if a *remove unused CSS* optimiser is active.

To set it up: create the course page, give it the **Course** template, set the **Excerpt** to the course level and a **Featured image**, then insert the **Course page** pattern and fill it in. For **Upcoming Course Intakes**, replace the placeholder with the Wormiss **Open events** block set to this course's event category, and point **Register Now** (and the intakes' Register buttons) at the matching iMIS event, so the live enrolment stays in iMIS.

## Members' blog (Wormiss)

In Appearance > Editor > Templates the Wormiss templates have plain names: *Blog post*, *Blog home*, *Blog category*, *Blog topic*, *Event*, *Events list* and *Event category*, and WordPress's *Blog Home* (the News page) shows as *News list (Blog Home)*. A template edited in the Site Editor before 0.14.1 may keep its old name until it is reset.

* **Blog post** (`single-wormiss_blog.html`, at `/blogs/<post>/`), quiet as on the iMIS blog: the *Blog FAQ* pattern (the blog's introduction with a Blog Code of Conduct link, then the "How does the Skin Cancer Blog work?" and "Can I submit a case to feature on the Blog?" drop-downs; change the text and link in Appearance > Editor), then a column with *Back to posts*, the author, reading time and date beside the post, whose category, title, and author, date (DD/MM/YYYY) and comment count are centred above it; the header picture and text; the category and level badges and topic chips between two rules; the author card (initials, name and biography, Wormiss 0.43.0 or later); the discussion (comments with replies, for readers); previous and next posts. On the right, the *Blog post actions* rail (Wormiss 0.44.0 or later): Like with its count, Save, Comments and Share, staying in view as the post scrolls (above the post on phones). Wormiss decides who sees what (the blog is for members only from Wormiss 0.39.0) and lays posts out with simple Bootstrap-style classes (rows of columns, figures, tables, a solution card, message boxes); the theme gives them its colours. Needs Wormiss 0.40.0 or later for the details column and byline.

* **Blog home** (`archive-wormiss_blog.html`, at `/blogs/`) and **blog category and topic pages** (`taxonomy-wormiss_blog_category.html`, `taxonomy-wormiss_blog_topic.html`), as on the iMIS blog: the *Blog filters* bar (category, subcategories, tags, authors, published date and keyword, and for signed-in members "Saved posts only" from Wormiss 0.44.0, applied as they are chosen, with a newest/oldest sort), then cards from the *Blog grid* pattern, 12 a page: picture, date and author with the comment count, title, summary, the category as a purple badge and its level (subcategory) as an orange one, and topics. Category and topic pages show their name above the filters.

## Event pages (Wormiss)

With the Wormiss plugin active, its Events use their own templates:

* **Single event** (`single-wormiss_event.html`): a purple hero with the event category and title beside the featured image; the page content beside an **Event information** box holding Wormiss's *Event facts* block (when, where, places left, Register) and, for editors only, its *iMIS settings* block; then a grey band with the *CPD information* block. The box and band are hidden when they have nothing to show. Wormiss 0.28.0 or later opens events in the editor inside this template, so editors type the dates, venue, address, places and CPD lines into the page where they appear. No publish date or previous/next links, as neither is the event's.
* **Events listing** (`archive-wormiss_event.html`, at `/events/`) and **event category pages** (`taxonomy-wormiss_event_type.html`, at `/event-type/<type>/`): event cards from the *Event grid* pattern. An event category page with sub-categories (for example Courses with Essential and Advanced under it) shows the *Sub-category buttons* block above the cards: *All Courses*, then a button per sub-category that has events, the one shown filled; on a sub-category's page the same row, with that sub-category filled. The block works for any category-style list and can be added to other category templates.

## Story components and new-story layouts

For news stories and other posts, the block inserter (the **+** button) has two
more pattern sections, built from WordPress's own blocks:

**SCCA story components:** Two columns, Three columns, Card group, Card row, Image with
zoom (opens full size when clicked), Image and text, Video and text (paste a
YouTube or Vimeo link), Jumbotron, Accordion, Table, Event banner and Key
points. Insert one, then replace the `[...]` text and the placeholder images
(add alt text to each image).

**SCCA new story layouts:** News story, Event recap and Member or research
feature: whole-post starting points. Depending on the WordPress version, *Posts
> Add New Post* may offer them straight away; otherwise insert them from the
inserter.

**Card row** is a theme block (also under *Design* in the inserter): a row of
cards that scrolls sideways, with previous and next arrows, and swipe on
phones. Select the card row (List View helps) to set the card size (small,
medium or large: every card the same width, images cropped to the same
height), drop shadow, rounded corners and arrows. Each card is a Group block,
so change its colours in the sidebar; duplicate a card to add another.

**Hiding the featured image on a story:** the featured image still shows on
the news cards, but on the story's own page you can leave it out. Open the
story, then in the sidebar under *Post* select *Template* and choose **Story
without featured image**. Choose the default template (*Single Posts*) to show it again.

These replace the Bootstrap components of the Moodle `tiny_bootstrap` plugin.
Bootstrap itself is not loaded: the theme's own styles cover the same layouts,
and grids collapse at Bootstrap's breakpoints (768px and 992px).

## Column layouts (administrators only)

To arrange a page's content side by side, administrators insert a layout from
**Patterns → SCCA layouts (12-column grid)**. Widths are in twelfths of the page,
as in a Bootstrap grid: 6 + 6, 4 + 8, 8 + 4, 3 + 9, 9 + 3, 4 + 4 + 4,
3 + 3 + 3 + 3 and 3 + 6 + 3. Columns stack one under another on phones.

Any column's width can be set exactly: select the column, then **Grid width →
Columns of 12** in the block settings (widths in a row should add up to 12).

The layouts, the Grid width setting and the Columns block are offered to
administrators only. A layout's columns are inserted locked, and only
administrators can lock or unlock blocks, so other users can edit what is inside
each column but cannot move, remove or add columns. To rearrange a layout, an
administrator unlocks it (the padlock in its toolbar).

## Carousel block

The hero is a **Carousel** block (also in the inserter under *Design*). Each
slide is a Cover block: select one to change its image, overlay colour and
opacity, or text. To add a slide, select the last slide and press *Duplicate*
(or add a Cover block inside the carousel).

Select the carousel itself (use the *List View* or the breadcrumb at the bottom
of the editor) to change its settings in the sidebar:

| Setting | Default |
|---|---|
| Play automatically | On |
| Seconds per slide | 6 |
| Transition (slide or fade) and its length | Slide, 600 ms |
| Minimum height on computers / on phones | 480 px / 420 px (slides grow if their text needs more room) |
| Show arrows, show dots | On, on |
| Name for screen readers | "Featured" |

Leave each slide's own *Minimum height* empty, or it overrides the carousel
height. If autoplay, arrows and dots are all turned off, the slides are shown
one under another, because visitors would otherwise have no way to reach them. In the editor the slides are shown one under another so each can be
edited; on the site they rotate.

Accessibility: autoplay pauses while the mouse is over the carousel or a
keyboard user is inside it, there is always a pause button, and it never plays
automatically for visitors whose device asks for reduced motion.

The **Upcoming events** pattern links out for now. The planned iMIS membership
plugin can later add a live events list read from an iMIS IQA.

## Accessibility note: the accent orange

White text on the brand orange (`#FF772E`) is about 2.6:1 contrast; WCAG AA
needs 4.5:1 for normal text. So buttons and the "Join" band use the
**Accent orange (buttons, accessible)** colour, `#C2410C` (about 5.2:1), and
darken to `#9A3412` on hover. The brand orange is still used where it passes:
the hero heading (large text on purple, 4.2:1) and the patient-resources band
(dark purple text, 5.8:1).

To go back to the brand orange on buttons (not recommended), change the accent
colour under *Appearance > Editor > Styles > Colours > Palette*.

## Development

CI runs on every push and pull request (`.github/workflows/ci.yml`):

* **Static checks:** PHP lint, WordPress Coding Standards (warnings fail),
  PHP 8.1 compatibility, and `tests/check-theme.php`, which checks block
  markup, pattern headers, template references and palette colours.
* **Smoke tests:** installs WordPress, activates the theme, checks every
  pattern, template and part is registered, loads each page type and fails on
  any PHP notice or deprecation.

Run the static checks locally:

```bash
composer install
composer lint
composer phpcs
php tests/check-theme.php
```

### Releasing

1. Bump `Version:` in `style.css` and merge to `main`; wait for CI to pass.
2. Publish a GitHub release tagged `v` + that version (e.g. `v0.1.1`).
3. The *Release zip* workflow checks the tag matches, builds
   `scca-v0.1.1.zip` with a `scca/` folder and attaches it to the release.

## Licence

GNU General Public License v3 or later. See `LICENSE`.

## Third-party

* **Mulish** variable font, version 5.3.0 (via Fontsource), © 2016 The Mulish
  Project Authors, SIL Open Font License 1.1, unmodified.
  https://github.com/googlefonts/mulish — licence in `assets/fonts/OFL.txt`.
  It is bundled locally, so visitors' browsers never contact Google Fonts.
