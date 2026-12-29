# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/2.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.1.7] - 2026-12-28

### Fixed

- Dropdown menus show every item. The fifth item and anything after it stayed invisible.

## [2.1.6] - 2026-12-28

### Fixed

- Post titles turn gold on hover when a post list sits inside a page, like a homepage hero. They stayed white before.

### Changed

- Links in posts, pages, and comments turn the lighter gold on hover instead of white, and the underline still slides in. That color comes from the theme's link settings now, so you can change it in Styles.

## [2.1.5] - 2026-12-28

### Changed

- Buttons, post cards, project cards, and project feature boxes stay put on hover. Buttons change color and cards get the gold border; the lift and the button shadow are gone.

## [2.1.4] - 2026-12-06

### Fixed

- Cleaner markup for VideoPress players. The 2.1.3 fix wrote the video's shape into the player's style once for every block around it; now it's written once.

## [2.1.3] - 2026-12-06

### Fixed

- Videos from VideoPress fit the page on a phone. The player kept its 640px width and pushed the whole page sideways; now it fills the column and keeps the video's shape, portrait videos included.

## [2.1.2] - 2026-12-06

### Fixed

- Embeds like the Likes widget stay see-through in dark mode. Since 2.1.0 they sat on a white strip, because the browser painted a light backdrop behind any iframe whose color scheme didn't match the page.

## [2.1.1] - 2026-12-06

### Fixed

- The Light Dark Toggle stays on the header row at tablet widths. It used to drop to a line of its own when the row ran out of room; now the navigation wraps its own items instead.

## [2.1.0] - 2026-12-06

### Added

- With the Light Dark Toggle block from Automattic Special Projects, your visitors can switch between the dark palette and the Light style variation. The theme draws the toggle as a sun and moon icon, and the new palette washes down the page when it changes.
- A visitor's choice follows them from page to page with no flash of the other palette, and the toggle's label names the mode it switches to. With reduced motion turned on, the switch is instant.

### Fixed

- The Light style variation's gold is a little darker, so links pass AA contrast on the light background.

## [2.0.1] - 2026-11-18

### Added

- The ET Book license now ships with the font, in `assets/fonts/et-book/LICENSE`.

### Changed

- The footer pattern shows your site's own tagline instead of a fixed line about the theme.

### Fixed

- A link color you set on a block, such as Details or Group, now shows on its links. The theme's own link color used to override it.
- Links in the Light style variation use its darker gold, so they're readable against the light background. They used the dark palette's gold before.
- The LICENSE file now holds the GPLv2 text, matching the theme's GPLv2 or later license. It held the GPLv3 text before.

## [2.0.0]

### Changed

- **Breaking:** Projects moved to the Tufte Projects plugin. Install it to keep your projects, fields, and templates; the theme no longer registers them.
- Status posts now show in the blog loop like any other post. A plugin like Tufte Formats can keep them out.
- Every post format is supported and styled, with or without a plugin.
- The footer now loads from a pattern with a small theme credit link, and its year no longer uses a shortcode.
- Text in the theme's patterns is translatable.

### Removed

- The prerender and Threads script tweaks are gone from the theme.

## [1.10.0]

### Changed

- Projects is moving to its own plugin, Tufte Projects. This release is the bridge: when the plugin is active, the theme steps aside and the plugin takes over, with no change to your projects, fields, or templates.

### Removed

- Two leftover one-time routines that ran on every page load, the page template reset and the Additional CSS cleanup. A page template you save in the Site Editor now stays saved.

## [1.9.4]

### Fixed

- Theme styles no longer leak into the editor's sidebars and modals. Inline code in plugin panels, such as Jetpack Social's {title} and {url} placeholders, is readable again.

## [1.9.3]

### Removed

- The background job that requested pages every four minutes. The site no longer schedules any cron events of its own.

### Fixed

- A long URL pasted into a note wraps onto the next line instead of pushing the page wider than a phone screen.

## [1.9.2]

### Added

- Pages on the live site stay in the host's page cache, so a first click on a page nobody visited recently no longer waits on a full render. A background job requests the main pages every four minutes; add `define( 'TUFTE_BLOCKS_CACHE_WARM', false );` to `wp-config.php` to turn it off.

## [1.9.1]

### Changed

- Pages load faster when you click through the site. Internal links now prerender after a short hover, the main body font is preloaded, and the Threads embed script no longer blocks the page.

## [1.9.0]

### Added

- A query block shows notes when its Post format filter is set to Status.

### Changed

- Notes are posts in the Status format. They stay out of the blog loop, archives, search, and the main feed, and have their own list at /type/status/ with its own feed.
- Notes hide their generated titles.

## [1.8.1]

### Fixed

- Microformats now work on the front page and other static pages with post lists, and on the notes list. Each post and note in a list is an h-entry with its name, link, and date.

## [1.8.0]

### Added

- Posts carry microformats2 markup (h-entry and h-feed), so sites that receive your webmentions can show your name, date, and content. Nothing changes on screen.
- Filter `tufte_blocks_author_url` to change where the author card points.

## [1.7.3]

### Fixed

- The Fediverse follow card fits phone screens, with the full name and handle showing and the button underneath.

## [1.7.2]

### Fixed

- The Fediverse follow dialog styles now win over the plugin's, so the dark theme colors apply.

## [1.7.1]

### Fixed

- The Fediverse follow dialog is readable on the dark theme, with light text and a gold button.

## [1.7.0]

### Changed

- Webmentions and pingbacks in your comments now link to the post that mentioned you, with a "Read on" button in place of Reply.

### Fixed

- Reply no longer sends readers off to the other site on a mention.

## [1.6.0]

### Added

- Project pages show a "Built with" row in Details, listing each tool with its icon.
- The bundled tool icons (Antigravity, Claude, Cursor, Gemini, and Telex) are registered as a "Tufte Blocks" icon collection, so they show up in the core Icon block on WordPress 7.1 and later.
- A tool with no uploaded icon falls back to the bundled icon that matches its slug.

## [1.5.2]

### Changed

- The Webmention form under your comments now matches the comment form, with the same field, fonts, and gold button.

## [1.5.1]

### Changed

- Inline code now reads as a small monospace chip on the surface color, on the front end and in the editor.
- The features pattern opens on its heading without the "What it does" label above it.
- Project patterns spell "color" the American way.

### Fixed

- Project banners no longer show a caption under the featured image.

## [1.5.0]

### Added

- The Projects post type with synced GitHub and WordPress.org details, archive and single templates, and patterns for features, install steps, and FAQs.

## [1.3.0] - 2026-02-27

### Added

- A "Tufte Hero" style for the Featured Image block that sets the image in the right margin beside the post title and metadata, the classic Tufte margin figure. It shows in the margin at 1200px and wider, and stacks below the title on narrower screens.

### Changed

- The single post template uses a left-aligned content column, with a wide hero group around the title, metadata, and featured image.

## [1.2.0] - 2026-02-27

### Changed

- Links inside query loops (post titles, dates, categories, and excerpts) change color on hover instead of drawing an animated underline. The "Continue reading" link keeps its underline, and links in regular paragraphs are unchanged.
- Post title links change color only, on the front end and in the editor.

## [1.1.0] - 2026-02-27

### Added

- Homepage pattern styles: post cards lift with a gold border on hover, and note rows line up behind a fixed-width date column. The whole card or row is clickable.

### Fixed

- Wide-aligned blocks display at their full width in the block editor.

## [1.0.1] - 2026-02-21

### Fixed

- The header and footer show on single post and page templates again when the theme is installed from the release zip or under a different folder name.

## [1.0.0] - 2026-02-20

### Added

- First release of Tufte Blocks, a typography-first block theme inspired by Edward Tufte's design principles, set in ET Book with an optimal line length and generous margins.
- A dark palette with gold accents by default, plus a light style variation you can switch to in Appearance › Editor › Styles.
- Block patterns for the header, footer, about card, reading list, newsletter call to action, syllabus, testimonial, stats row, and more.
- Full site editing, so you can change templates and styles in the Site Editor.

[Unreleased]: https://github.com/dhanson-wp/tufte-blocks/compare/v2.1.7...HEAD
[2.1.7]: https://github.com/dhanson-wp/tufte-blocks/compare/v2.1.6...v2.1.7
[2.1.6]: https://github.com/dhanson-wp/tufte-blocks/compare/v2.1.5...v2.1.6
[2.1.5]: https://github.com/dhanson-wp/tufte-blocks/compare/v2.1.4...v2.1.5
[2.1.4]: https://github.com/dhanson-wp/tufte-blocks/compare/v2.1.3...v2.1.4
[2.1.3]: https://github.com/dhanson-wp/tufte-blocks/compare/v2.1.2...v2.1.3
[2.1.2]: https://github.com/dhanson-wp/tufte-blocks/compare/v2.1.1...v2.1.2
[2.1.1]: https://github.com/dhanson-wp/tufte-blocks/compare/v2.1.0...v2.1.1
[2.1.0]: https://github.com/dhanson-wp/tufte-blocks/compare/v2.0.1...v2.1.0
[2.0.1]: https://github.com/dhanson-wp/tufte-blocks/releases/tag/v2.0.1
[1.3.0]: https://github.com/dhanson-wp/tufte-blocks/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/dhanson-wp/tufte-blocks/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/dhanson-wp/tufte-blocks/compare/v1.0.1...v1.1.0
[1.0.1]: https://github.com/dhanson-wp/tufte-blocks/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/dhanson-wp/tufte-blocks/releases/tag/v1.0.0
