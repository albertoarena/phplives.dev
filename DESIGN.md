---
name: phplives.dev
description: A manifest of real things people shipped with PHP in the last 6 months.
colors:
  prussian-ink: "#12285a"
  signal-orange: "#ff5a1f"
  pale-field: "#e6eaf2"
  field-muted-ink: "#3a4870"
  field-line: "rgba(18,40,90,.18)"
  thermal-white: "#ffffff"
  print-black: "#121212"
  print-grey: "#4a4a46"
  soft-rule: "#d9d9d2"
  perforation: "#b9b9b2"
  band-text: "#f4f7f2"
  band-muted-ink: "#bccbe8"
  night-field: "#0d1d42"
  night-band: "#081330"
  night-label: "#e4e4dc"
  night-text: "#eef1f8"
  night-line: "rgba(238,241,248,.16)"
  night-print-grey: "#42423d"
  night-soft-rule: "#c9c9c0"
  night-perforation: "#a9a9a0"
typography:
  display:
    fontFamily: "Archivo, system-ui, sans-serif"
    fontSize: "clamp(52px, 6cqi, 84px)"
    fontWeight: 850
    lineHeight: 0.94
    letterSpacing: "-0.02em"
    fontVariation: "'wdth' 70"
  headline:
    fontFamily: "Archivo, system-ui, sans-serif"
    fontSize: "clamp(48px, 5.6cqi, 80px)"
    fontWeight: 850
    lineHeight: 0.95
    letterSpacing: "-0.02em"
    fontVariation: "'wdth' 70"
  title:
    fontFamily: "Archivo, system-ui, sans-serif"
    fontSize: "34px"
    fontWeight: 850
    lineHeight: 1
    letterSpacing: "-0.015em"
    fontVariation: "'wdth' 72"
  section:
    fontFamily: "Archivo, system-ui, sans-serif"
    fontSize: "30px"
    fontWeight: 800
    letterSpacing: "-0.01em"
    fontVariation: "'wdth' 75"
  bundle:
    fontFamily: "Archivo, system-ui, sans-serif"
    fontSize: "22px"
    fontWeight: 800
    lineHeight: 1.1
    letterSpacing: "-0.005em"
    fontVariation: "'wdth' 75"
  body:
    fontFamily: "Archivo, system-ui, sans-serif"
    fontSize: "17px"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "Archivo, system-ui, sans-serif"
    fontSize: "11px"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "0.09em"
  route-code:
    fontFamily: "Archivo, system-ui, sans-serif"
    fontSize: "44px"
    fontWeight: 900
    lineHeight: 0.86
    letterSpacing: "0.01em"
    fontVariation: "'wdth' 62"
  mono-date:
    fontFamily: "JetBrains Mono, ui-monospace, monospace"
    fontSize: "27px"
    fontWeight: 600
    letterSpacing: "-0.01em"
    fontFeature: "'tnum'"
  mono-data:
    fontFamily: "JetBrains Mono, ui-monospace, monospace"
    fontSize: "13px"
    fontWeight: 600
    fontFeature: "'tnum'"
rounded:
  sheet: "6px"
  sticker: "5px"
  strip: "4px"
  route: "3px"
  tag: "2px"
spacing:
  gutter: "40px"
  gutter-narrow: "16px"
  block: "16px 18px"
  grid-gap: "32px"
  grid-gap-narrow: "22px"
  stub-gap: "24px 20px"
  stub-gap-narrow: "18px 14px"
  stub-pad: "14px 16px 16px"
  bundle-gap: "52px"
  bundle-gap-narrow: "40px"
  hero-gap: "64px"
  band-gap: "72px"
  section-end: "96px"
components:
  button-cta:
    backgroundColor: "{colors.thermal-white}"
    textColor: "{colors.print-black}"
    rounded: "{rounded.sticker}"
    padding: "0 20px"
    height: "48px"
  toggle-option:
    textColor: "{colors.prussian-ink}"
    rounded: "{rounded.strip}"
    padding: "0 14px"
    height: "36px"
  toggle-option-pressed:
    backgroundColor: "{colors.prussian-ink}"
    textColor: "{colors.pale-field}"
    rounded: "{rounded.strip}"
    padding: "0 14px"
    height: "36px"
  shipping-label:
    backgroundColor: "{colors.thermal-white}"
    textColor: "{colors.print-black}"
    rounded: "{rounded.sheet}"
  label-block:
    padding: "{spacing.block}"
  stub:
    backgroundColor: "{colors.thermal-white}"
    textColor: "{colors.print-black}"
    rounded: "{rounded.sheet}"
    padding: "{spacing.stub-pad}"
  stub-route:
    backgroundColor: "{colors.print-black}"
    textColor: "{colors.thermal-white}"
    rounded: "{rounded.route}"
    padding: "5px 7px 4px"
  bundle-head:
    textColor: "{colors.prussian-ink}"
    typography: "{typography.bundle}"
    padding: "0 0 10px"
  route-code:
    backgroundColor: "{colors.print-black}"
    textColor: "{colors.thermal-white}"
    typography: "{typography.route-code}"
    rounded: "{rounded.route}"
    padding: "8px 10px 7px"
  newest-strip:
    backgroundColor: "{colors.signal-orange}"
    textColor: "{colors.print-black}"
    padding: "9px 18px"
  newest-tag:
    backgroundColor: "{colors.signal-orange}"
    textColor: "{colors.print-black}"
    rounded: "{rounded.tag}"
    padding: "3px 7px"
  manifest-sheet:
    backgroundColor: "{colors.thermal-white}"
    textColor: "{colors.print-black}"
    rounded: "{rounded.sheet}"
  devnull-band:
    backgroundColor: "{colors.prussian-ink}"
    textColor: "{colors.band-text}"
    padding: "88px 0"
  command-strip:
    backgroundColor: "{colors.thermal-white}"
    textColor: "{colors.print-black}"
    typography: "{typography.mono-data}"
    rounded: "{rounded.sticker}"
    padding: "6px 6px 6px 14px"
  search-slip:
    backgroundColor: "{colors.thermal-white}"
    textColor: "{colors.print-black}"
    rounded: "{rounded.sticker}"
    padding: "6px 6px 6px 16px"
    height: "58px"
  copy-button:
    textColor: "{colors.print-black}"
    rounded: "{rounded.strip}"
    padding: "0 14px"
    height: "36px"
  entry-label:
    backgroundColor: "{colors.thermal-white}"
    textColor: "{colors.print-black}"
    rounded: "{rounded.sheet}"
    padding: "20px 24px"
    width: "600px"
  docket:
    backgroundColor: "{colors.thermal-white}"
    textColor: "{colors.print-black}"
    rounded: "{rounded.sheet}"
    width: "600px"
  docket-command-strip:
    backgroundColor: "{colors.soft-rule}"
    textColor: "{colors.print-black}"
    typography: "{typography.mono-data}"
    rounded: "{rounded.sticker}"
  neighbour-stub:
    backgroundColor: "{colors.thermal-white}"
    textColor: "{colors.print-black}"
    rounded: "{rounded.sheet}"
    padding: "16px 26px 14px 16px"
  stub-code:
    backgroundColor: "{colors.print-black}"
    textColor: "{colors.thermal-white}"
    rounded: "{rounded.tag}"
    padding: "4px 6px 3px"
  details-link:
    textColor: "{colors.print-black}"
    height: "24px"
  topic-tag:
    textColor: "{colors.print-black}"
    typography: "{typography.label}"
    rounded: "{rounded.tag}"
    padding: "5px 8px 4px"
---

# Design System: phplives.dev

## Overview

**Creative North Star: "The Shipping Manifest"**

Every project on the site is a parcel that shipped. Its postmark is the proof of the date. The page is a depot: a blue field, a manifest slip, this week's thermal shipping labels, and bundles of label stubs. The labels and stubs are printed in black ink. The visitor reads the line and checks the slip. Then the visitor scans the labels and the bundles: who, what, when, and where to check.

The world is printed, not drawn. Labels are white paper with heavy black print rules, a large inverse routing code per stack, a barcode and a ring postmark. A stub is the top of a label, torn off along its perforation. It keeps the name, the sentence, the maker and the date. Type is one condensed family, Archivo, with a monospace face for dates and tracking data. There are two colours: one Prussian blue ink and one signal orange. The orange marks only the newest parcel.

The design keeps out of the way of the entries. There are no project logos, no screenshots and no art. The one mark is the GitHub mark on the links to the site's own code. The system rejects the showcase grid of logo cards and the awesome-list link dump.

**Key Characteristics:**
- Paper on a blue field: all content sits on paper labels, stubs, sheets and strips.
- Full labels for the entries added last. Stubs for every other entry, in bundles by week and by month.
- Heavy print rules (3px black) split every label into its fields.
- Condensed Archivo display with wide word spacing (.12em).
- JetBrains Mono only for dates and tracking data.
- One signal colour, for one parcel.
- Light and dark themes, with the same Prussian ink in both.
- A print-in, a stamp and a tear-in on load, and nothing else moves.

## Colors

One deep Prussian blue ink, white paper, near-black print and a single signal orange.

### Primary
- **Prussian Ink** (`prussian-ink`): the ink of the whole world. In the light theme it is the type on the field and the background of the /dev/null band. On every label it is the colour of the ring postmark and the cancellation waves, in both themes. It is also the fill of the pressed state in toggles and chips.

### Secondary
- **Signal Orange** (`signal-orange`): marks the newest parcel and nothing else. The newest parcel is the entry that shipped last. When it is on a full label, orange fills the "Newest parcel" strip at the top of that label and colours its postmark (ring, lettering and date). When it is a stub, orange fills a NEWEST tag under the stub's name. It also fills the NEWEST tag in the List view. Text on it is Print Black.

### Neutral
- **Pale Field** (`pale-field`): the light theme background. A pale blue-grey, so the white labels stand out from it.
- **Field Muted Ink** (`field-muted-ink`): secondary text on the field, such as the lede and section notes.
- **Field Line** (`field-line`): hairlines on the field (top bar, footer), toggle group borders, and hover fills.
- **Thermal White** (`thermal-white`): the paper of labels, stubs, the manifest slip, the search slip, the sheets, the dispatch strip, the command strip and the CTA button.
- **Print Black** (`print-black`): the ink on paper. It draws the 3px print rules, the route code blocks and the barcode.
- **Print Grey** (`print-grey`): captions and secondary text on paper (FROM, SHIPPED, date proof, tracking number).
- **Soft Rule** (`soft-rule`): 1px row dividers inside sheets and the slip. On a stub it is the line above the credits row.
- **Perforation** (`perforation`): dashed tear lines (the slip foot, the dispatch posts and the line under a stub's credits row).
- **Band Text** (`band-text`) and **Band Muted Ink** (`band-muted-ink`): text on the /dev/null band.

### Dark theme
The dark theme swaps the field and dims the paper. The ink and the signal stay the same.
- **Night Field** (`night-field`): the dark background, a deep Prussian.
- **Night Band** (`night-band`): the /dev/null band, a darker Prussian, so it still reads as a separate band.
- **Night Label** (`night-label`): the paper, dimmed so it does not glare at night.
- **Night Text** (`night-text`) and **Night Line** (`night-line`): type and hairlines on the night field. Muted text uses Band Muted Ink.
- **Night Print Grey**, **Night Soft Rule** and **Night Perforation**: the paper greys, tuned for the dimmer paper.

The theme follows the device by default. A Light / Dark / System toggle in the top bar sets `data-theme` on the root element and overrides it.

### Named Rules
**The Signal Rule.** Signal Orange marks only the newest parcel, the entry that shipped last: its top strip and postmark on a full label, or its NEWEST tag on a stub, and the NEWEST tag in the List view. It is on one parcel only. The cancellation waves on that label stay blue. The archive has no orange at all. No button, link, hover or focus state is ever orange.

**The One Ink Rule.** The postmark and the waves use Prussian Ink on every label, in both themes. A second blue, or a coloured stack code, breaks the print.

**The Permanent Card Rule.** A share card has no Signal Orange, not even the card of the newest parcel. Other sites keep a shared card for good. The newest parcel does not stay the newest.

## Typography

**Display Font:** Archivo (with system-ui, sans-serif), a variable font with width 62 to 125 and weight 100 to 900.
**Body Font:** Archivo.
**Label/Mono Font:** JetBrains Mono (with ui-monospace, monospace), weights 400 and 600, with tabular numbers.

**Character:** One grotesque family, set condensed and heavy for anything that is a headline, and at normal width for reading. The monospace face is the printer's data: dates, counts, links on the TRACK line, tracking numbers and the terminal command.

### Hierarchy
- **Display** (`display`): the line `PHP delivers. PHP lives!` only. "PHP lives!" sits on a white sticker, turned -1.2deg. The line drops to 54px on narrow screens.
- **Entry name** (850, clamp(40px, 9cqi, 56px), line height .95, width 72%): the project name as the h1 on its own entry page, inside the CONTENTS block. It is the title shape, made bigger. It is not the display line.
- **Headline** (`headline`): page heads on the archive, Privacy, Credits and Feeds pages. The /dev/null band heading uses the same shape at clamp(40px, 4.6cqi, 64px).
- **Title** (`title`): the project name in the CONTENTS block of a label. Sheet and slip heads use the same width at 22px to 26px. The name on a home stub uses it at 22px. The name on a neighbour stub uses it at 24px (20px on narrow screens, clamp(22px, 2cqi, 28px) from 1100px).
- **Section** (`section`): section heads on the field, such as "Shipped since DD/MM/YYYY". They drop to 26px on narrow screens.
- **Bundle** (`bundle`): bundle heads on the field, such as "This week", "Week 43, 19/10 to 25/10" or "September 2026". A month head is 26px. Group head rows in the manifest sheet use the title width (72%) at 19px.
- **Body** (`body`): reading text. The lede is 19px. Read-mode pages (Privacy) use 17px with line height 1.6 and a 65ch measure. On the entry page, the sentence on the label is 19px (17px on narrow screens) and the docket details text is 17px. Docket values are 15px weight 600, maker names 16px weight 700, docket terms 13px weight 600 in Print Grey. The back link is 15px weight 700.
- **Label** (`label`): uppercase field captions on paper (FROM, CONTENTS, SHIPPED, TRACK) and table heads. The neighbour stub caption (Shipped before, Shipped after) uses it too.
- **Route code** (`route-code`): the three-letter stack code (LRV, SYM, NTV, WRD, PHP) in its inverse block. Filter chips and table cells use the same width at 17px to 18px. The chip on a home stub uses it at 22px. On the entry page the code grows to 56px (46px on narrow screens). On a neighbour stub it is 16px.
- **Mono date** (`mono-date`): the shipped date on a label. It is 34px on the entry page (28px on narrow screens).
- **Mono data** (`mono-data`): tracking numbers, link text on the TRACK line, counts, the slip values, the home stub date and the terminal command. Sizes run from 11px to 15px. On the entry page the neighbour stub date and the docket links are 14px, and the label's tracking number is 12px.
- **Details link** (Archivo 700, 13px on a label, 12px in a table row): the only small link that is not mono, because it is a word, not data.

### Named Rules
**The Wide Words Rule.** Every condensed heading (display, headline, title, section, bundle) gets word spacing of .12em. Condensed Archivo runs words together without it.

**The Printer's Data Rule.** JetBrains Mono is for dates and machine data only: dates, counts, tracking numbers, link text on TRACK and the command line. Names, sentences and buttons are Archivo.

**The Date Rule.** Every date on screen is DD/MM/YYYY. The postmark splits it into DD/MM over YYYY.

## Layout

The page is one column of sections inside a 1320px wrap with a 40px side gutter. The root is a size container, so the layout responds to its own width (container queries), not to the viewport.

- **Hero:** two columns (1.4fr and 1fr, 64px gap), aligned to the bottom. It is short: 32px of padding on top and 36px below (28px and 32px on narrow screens). The line is on the left, with the lede, the contribute row and its note under it. The white manifest slip is on the right. Below 1100px it becomes one column and the slip caps at 560px.
- **Section head:** the title on the left, with the note "Newest first." on the same line. The search slip sits below it, across the full width of the wrap, 20px under the note. The tools sit on their own row below the slip, 16px under it, with 24px of space under them (16px on narrow screens): the stack filter and the topic filter on the left, Labels / List / Map at the right end. In the Map view the filters give way to the Sort by group (Stack, Topic). When the row is too narrow, the filters wrap and Labels / List / Map stays at the end.
- **This week:** up to three full labels in one row, with a 32px gap. On a wide screen the first row of labels starts inside the first screen. At 960px and below, the row scrolls sideways with scroll snap. Each column is min(380px, 42%), so the next label shows at the edge. At 700px and below a column is 86% wide, and at 440px and below it is 82% wide, with a 14px gap. While the row scrolls sideways, a marker sits 12px under it. The marker shows "1 / 3" in mono and one short bar for each label. The bar of the label in view is in the field ink. "Swipe for more" follows, until the last label is in view. The marker counts only the labels that the filters show. It hides when fewer than 2 labels show, and it needs its script. The row runs into the side gutter, so labels scroll to the edge of the page. The labels share their row tracks (a subgrid), so FROM, CONTENTS, SHIPPED and TRACK start at the same height on every label in the row. Each block takes the height of the tallest one, and its text stays at the top. The tracking number and the Details link sit at the bottom of the TRACK block.
- **Bundles:** the stubs sit in a grid of 4 columns, with gaps of 24px (rows) and 20px (columns). The grid has 3 columns at 1100px and below. It has 2 columns at 700px and below, with gaps of 18px and 14px. It has 1 column at 440px and below. All these widths are container widths.
- **Weeks share rows:** the week bundles that follow each other sit in one grid with the same columns. Each week spans one column per stub, up to the number of columns. Its stubs use a column subgrid, so they line up with the stubs of the other weeks. The stubs in one row have the same height.
- **Bundle rhythm:** "This week" ends with 64px of space (48px on narrow screens). Bundles are 52px apart (40px on narrow screens). After the last week, the first month bundle starts 72px below (52px on narrow screens).
- **/dev/null band:** full width, 88px top and bottom. Two columns (72px gap) when there are posts. With no posts it is one row: the heading on the left, the CTA and command strip on the right, with less padding (64px).
- **Sheets:** the archive, the List view, Privacy, Credits and Feeds are white sheets inside the wrap. The Privacy sheet caps at 65ch plus padding.
- **Phones:** at 440px and below, the top of the page is shorter, so This week comes sooner. The theme switch is smaller, the line is 48px, the lede is 16px and the hero has less space. The slip has two columns: Parcels and Shipped since, then Last shipped and Archive. Stacks takes the last row, across both columns. The slip terms use the caption style. Topic and Labels / List / Map share one row. In the Map view, Sort by (without its caption) and the views share it. The labels of This week are shorter, so the heading and a whole label fit on one screen. Their blocks have 12px by 14px of padding. The route code is 32px, the name 28px, the sentence 15px and the date 22px. The postmark is 84px and the barcode 30px. The order of the page stays the same as on a wide screen.
- **Narrow screens:** below 700px the gutter drops to 16px and the "Commit it on /dev/null" nav link hides. Below 860px each table row becomes a small grid: date and stack code on top, then name, sentence, maker and link.
- **Rhythm:** sections end with 96px of space (64px on narrow screens). Label blocks have 16px by 18px of padding. A stub has 14px of padding on top, 16px on the sides and 16px at the bottom.

### Entry page (`/entries/{slug}/`)
One page per entry. Top to bottom:
- **Back link:** inside the wrap, with a left arrow. It reads "Back to the manifest", or "Back to the archive" for an archived entry. It is 44px tall. On an archived entry's page, the top nav marks Archive as the current section.
- **Depot:** a full-bleed area outside the wrap, so it runs from page edge to page edge. It clips anything that goes past the sides. It has 16px of space on top and 96px at the end (8px and 64px on narrow screens).
- **Shelf:** a 600px column, centred in the depot. On narrow screens it is the full width minus the gutters (100% minus 80px, then minus 32px below 700px). It holds the entry label, then the docket 28px under it.
- **Neighbour stubs, from 1100px:** absolutely placed beside the label, 210px from the top of the depot. Each stub starts 40px past the page edge, so the edge always cuts its barcode and the stub reads as torn off. It is at most 360px wide, and it always leaves a gap of at least clamp(40px, 5cqi, 96px) before the label. On wide screens the gap grows, and the stub keeps its size.
- **Neighbour stubs, below 1100px:** a two-cell row under the docket, 28px below it, with a 16px gap (12px below 700px). The earlier parcel is always in the left cell and the later one in the right cell. The first and last entries show one stub, in its own cell.
- **Below 700px:** the label blocks drop to 16px by 18px of padding, the postmark to 124px, and the docket's side padding to 18px.

### Built for PHP page (`/built-for-php/`)
A second list, for tools that run, build or check PHP code and are written in another language. It uses the parts of the main page: the hero, the slip, the section head, a Newest bundle with full labels for the 3 tools that shipped last (with no note), and the stubs in week and month bundles. It has no search, no filters, no List or Map view and no /dev/null band.
- **Hero:** the heading is "Built for PHP." The word "for" sits on the white sticker of "PHP lives!", inline with the rest of the line, with small margins. Under the lede, the send row has the paper button "Suggest a tool" (with the GitHub mark) and the bold link "or read the rules". The note under it reads "Built with PHP? It goes on the manifest.", and "the manifest" links to the main page.
- **Slip:** the head reads "Built for PHP" and today's date. The rows are Parcels, Shipped since, Last shipped and Written in ("2 Go, 1 Rust": most common first, then by name). A last row, Built with PHP, links "Back to the manifest" with a right arrow, in the style of the Archive row. The perforated foot is the same.
- **Link card:** the page has its own share card, drawn at build time like the entry cards, at `/built-for-php/card.png`. A white label in the middle square holds "Built for PHP." in the shape of an entry name, the inverse route code of each language on the page (up to 4 in a row) and `phplives.dev/built-for-php` in mono. Without GD the page uses the site card. The description names the languages, most common first: "Tools written in Go, Rust and TypeScript that run, build or check PHP code."
- **No Signal Orange:** no tool is the newest parcel. The page and the tool pages have no orange strip, no NEWEST tag and no orange postmark.
- **Older tools:** a tool older than 6 months leaves the page. Its own page stays.
- **Tool pages (`/built-for-php/{slug}/`):** the entry page, with "Back to Built for PHP". The nav marks Built for PHP as current. The neighbour stubs are tools only. The docket adds a Written in row. The share title is "Name: built for PHP", and the share card shows the language code.
- **Links in:** while the page is on, the nav links to it, and the manifest slip ends with a Built for PHP row: "5 tools in other languages" (or "1 tool in another language") with a right arrow. The build turns the page on only with at least 5 tools.

## Elevation & Depth

Depth is paper lying on a surface. Every sheet of paper (label, slip, search slip, sheet, sticker, CTA, command strip, docket, stub) has one soft drop shadow tinted with Prussian blue. Nothing else casts a shadow. A label lifts 3px on hover, and its shadow grows. On its own entry page the label does not lift, because it is not a link there. Stubs never lift: a home stub keeps its drop shadow, and a neighbour stub keeps the rest shadow. The command strip inside the docket has no shadow, because it is printed on the docket, not laid on it. In the dark theme the shadows are black and deeper.

### Shadow Vocabulary
- **Paper rest** (`--shadow`): every sheet of paper at rest. A 1px contact line plus a long soft fall.
- **Paper lifted** (`--shadow-hi`): a label on hover.
- **Paper drop** (`--shadow-drop`): a stub. It is a `filter: drop-shadow`, so the shadow follows the torn edge. Its fall is shorter than the fall of the paper rest shadow.

### Named Rules
**The Paper Only Rule.** Only paper casts a shadow. The field, the band, toggles and chips stay flat. Hard offset shadows are not part of this world.

## Shapes

Shapes are cut paper: small, tight corners and straight edges. Sheets and labels have a 6px radius. The sticker and the CTA have 5px. The dispatch strip and the small buttons have 4px. The route code has 3px and the NEWEST tag 2px. A stub has 6px corners at the top and a torn edge at the bottom. Nothing is a pill or a circle, except the postmark.

The paper carries print marks, not borders:
- **Print rule:** 3px solid Print Black. It splits label blocks and closes sheet heads and feet.
- **Table rule:** 2px Print Black under table heads and under each group head row.
- **Bundle rule:** 3px solid in the field's text colour, under each bundle head.
- **Soft rule:** 1px Soft Rule between rows.
- **Perforation:** dashed Perforation lines. The slip foot, the docket's share foot and the neighbour stub tear line use 2px dashes. Dispatch posts and the home stub foot use 1px dashes.
- **Torn edge:** the dispatch strip has a scalloped top edge, cut with a radial-gradient mask. A home stub has a scalloped bottom edge, cut the same way (4px circles, every 12px).

### Named Rules
**The Print Rule.** Blocks on paper are split by black print rules, never by gaps or cards inside cards. A label is one sheet with ruled fields.

## Components

### Buttons
Tactile and plain, like a sticker on a box.
- **Shape:** sticker corners (5px).
- **CTA:** "Commit it on /dev/null ↗" on the /dev/null band. White paper with Print Black text, weight 800, 48px tall, with the paper shadow and an inline arrow icon. It rises 1px on hover.
- **Contribute CTA:** the same paper button with the GitHub mark (Octicons, 20px) before the text: "Add your project" in the hero, "See the code on GitHub" in the footer. A bold underlined text link sits next to it for the second route ("or suggest one in an issue", "Read how to contribute").
- **Copy:** in the command strip, and "Copy link" in the docket's share foot. A 2px Print Black outline on paper, weight 800, 36px tall. It shows "Copied" or "Not copied" for 2 seconds, then returns to its own text. A hidden status line tells screen readers the result. It is hidden when the browser has no clipboard.
- **Focus:** a 2px outline in the colour of the text around it, with a 2px to 3px offset.

### Toggles and chips
Segmented groups on the field: the theme toggle (Light, Dark, System), the view toggle (Labels, List, Map), the Map's Sort by (Stack, Topic), the stack filter and the topic filter.
- **Style:** a 1px Field Line border, 6px radius, 3px inner padding. Options are transparent, with weight 600 to 700. They are 32px tall in the theme toggle and 36px in the others.
- **State:** the pressed option fills with the field's text colour and takes the field colour as text. Hover fills with Field Line, on the dropdown too. Keyboard focus is a 2px ring in the field's text colour, 2px out. When a filter is a dropdown, the ring goes around the whole group, never inside it.
- **Stack chips:** "All" plus one chip per stack, up to 6, most common first. Each shows its route code in condensed weight 900 and a mono count. The count follows the other filter and the search, so a chip that leads to nothing says 0. The order never changes. A dropdown's choices count the same way. With more than 6 stacks a native select replaces the chips.
- **Topic filter:** the caption "Topic", then "All" plus one choice per topic, most common first, with a count. A topic shows only when at least 2 entries on the page have it. A topic chip shows its label in Archivo 700, never a route code. With more than 6 topics a native select replaces the chips. When no topic has 2 entries, the topic filter is left out.
- **Stack and topic together:** an entry shows when it has the picked stack and the picked topic. The status line names both: "Showing 3 of 74 parcels: Laravel, Testing."
- **Behaviour:** the state lives in the URL hash (`#q=queue&stack=laravel&topic=testing&view=list`, or `view=map&sort=topic` for the Map sorted by topic). An unknown stack or topic in the hash is ignored. The view is also kept in `localStorage`. Without JavaScript the tools stay hidden. The page then shows the full labels and every bundle of stubs.
- **Filter and bundles:** the filters hide a bundle when none of its entries is left. They also rewrite the parcel count of each bundle. Space between bundles follows only a bundle that shows, so a filtered page starts right under the tools. When nothing is left, the empty views take no room.

### Search slip
A strip of white paper above the filters, on the main page and the archive. It is the only tool on paper, because a visitor types on it.
- **Shape:** Thermal White, sticker corners (5px), the paper rest shadow. 58px tall, with 6px of padding (16px on the left). 54px tall below 700px, with 4px of padding (12px on the left).
- **Inside, left to right:** a magnifier icon (20px, stroke, hidden from screen readers); the caption "Search" in the label style (Print Grey), closed on its right by a 3px Print Black print rule; the input in Archivo 600 at 20px (17px below 700px, so a phone does not zoom in), Print Black, with the placeholder "Project, maker or word" in Print Grey.
- **At the right end:** a "/" key cap while the field is empty (mono 12px, Print Grey, Soft Rule border, 2px at the bottom; hidden below 700px), or a "Clear" button once it has text, in the outline style of the Copy button.
- **Focus:** a 2px ring in the field's text colour around the whole slip, 3px out. No orange.
- **Words:** plain "Search" and "project", never "parcel", so the field says what it does. The status line keeps its own words: "Showing 4 of 112 parcels: “queue”, Laravel."
- **Matching:** each word typed must start a word of an entry (its name, sentence, details, makers, GitHub usernames, package, stack and topics), and every word must match. Case, accents and punctuation do not count. A word of 5 letters or more loses a plural "s". A short list of other words is kept by hand in the script ("ecommerce" and "shop" find E-commerce). Results keep their order, newest first, in their bundles.
- **Keys:** "/" goes to the field, unless the focus is already in a field. Escape clears it. Enter closes the keyboard on a phone.
- **Status line:** while the visitor types, it waits 400ms after the last key, so a screen reader does not read every letter.
- Without JavaScript the slip stays hidden, like the other tools.

### No match
What shows in place of the entries when the search and the filters leave nothing. It is an empty slot on the field, not paper: a 2px dashed Field Line outline, 6px radius, 36px by 32px of padding (24px by 18px below 700px), at most 760px wide.
- **Title** in the bundle style, written by the script: "No project matches “stripe”.", then " in Laravel" when a stack or a topic is picked. With no words typed: "No project matches plain PHP and MCP."
- **Note:** "Check the spelling, or try a shorter word." in Field Muted Ink.
- **Actions:** an outline button in the field's text colour, "Clear the search", or "Clear all filters" when a stack or a topic is picked. Then a bold link, "Is a project missing? Suggest it in an issue", to the issue form.

### Shipping label (signature)
A 4x6 thermal label, one per entry. White paper, 6px radius, paper shadow. The label is its own size container. Its blocks, top to bottom:
1. **Newest parcel strip** (newest only): Signal Orange, uppercase weight 800. It is printed at the top of the FROM block and runs to the paper edge, so it never pushes the other labels in a row down.
   **Archive strip** (an archived entry's own page only): the same strip in Soft Rule grey, never orange, reading "In the archive: over 6 months old". It fits on one line on a phone. The home page never shows an archived entry, so only the entry page has it.
2. **FROM:** one line per maker. The name links to their GitHub. A small mono "/dev/null ↗" link follows when they have a profile there. The route code block sits on the right.
3. **CONTENTS:** the project name (title) and one plain sentence.
4. **SHIPPED:** the mono date, the date proof link, the waves and the ring postmark. The postmark is 118px, turned -9deg, at 90% opacity, with a multiply blend. Its ring reads PHPLIVES.DEV over SHIPPED around the date. The waves fill only the gap between the date and the ring. They hide when the label is narrower than 378px.
5. **Barcode, TRACK and tracking number:** a full-width barcode, then TRACK with the source link and an arrow, then the tracking number in letter-spaced mono. The link always starts on the line below TRACK. A long link breaks only after a `/`, and its last part and the arrow stay on one line. On the home page a Details link sits on the same line as the tracking number, at the right. On the entry page the block also has a QR code cell (see Entry label).

The same label partial is used on the home page and on the entry page.

### Entry label
The shipping label, enlarged on its own entry page. It is 600px wide on the shelf. The blocks have 20px by 24px of padding. The project name is the page's h1, at clamp(40px, 9cqi, 56px). The route code is bigger (56px code, 92px wide block). The date is 34px. The postmark is 150px and the barcode 60px tall. The label does not lift on hover, and it has no Details link. The newest entry's page keeps the Signal Orange strip and the orange postmark.

The last block has a QR code cell at its right, split from the barcode by a 3px print rule, as on a real parcel label. The cell has the caption "Scan" and the QR code of the page's own address, with `https://`. One module is 3px, so the code is 99px wide and a phone reads it from the screen. The code is Print Black on the label paper in both themes. The home page labels have no QR code.

### Share card
The image that shows when someone shares an entry page: the entry's shipping label, 1200x630 PNG. The build draws it with GD at twice the size, then scales it down. It is at `/entries/{slug}/card.png`. The page's `og:image` adds `?v=` and a short hash of what the card shows. Other pages use the site card in `art/`.
- **Field:** Prussian Ink, edge to edge.
- **Label:** a white label, 586px wide, in the middle of the card, with the paper shadow. Its blocks, split by 3px print rules: FROM (the makers, and the route code at the right), CONTENTS (the name), SHIPPED (the mono date and the waves) and a foot with `phplives.dev` in mono. The postmark sits over the bottom-right corner, turned -9deg, in Prussian Ink with a multiply blend.
- **Square-safe middle:** /dev/null crops the card to the 630x630 square in the middle. The whole label sits in that square, so the name, the stack code, the date and `phplives.dev` survive the crop. Outside the square there is only decoration: waves on the left, and `phplives.dev` with the line `PHP delivers. PHP lives!` on the right.
- **Text fitting:** the name is in the title shape (Archivo 850, width 72), up to 88px. It shrinks, or it breaks into two balanced lines. The label grows to fit it. One line wins when it fits at 72% of the two-line size. The makers are one line: one name, two names, or the lead and "and N more". They shrink to fit.
- **Fonts:** fixed copies of Archivo and JetBrains Mono in `assets/fonts/card/`. `bin/card-fonts` makes them from the official variable fonts.
- **Colour:** no Signal Orange (see The Permanent Card Rule).
- **Fallback:** without GD and FreeType, the site still builds and entry pages use the site card.

### README badge
The image a listed project can put in its README, at `/badge.svg`. There is one badge for every entry. The source is `art/badge.svg`.
- **Shape:** a white paper label, 184x20, with a 3px radius and a 1px Print Black edge. On a white page, the black edge outlines the label. On a dark page, the white paper stands out.
- **Content:** a small ring postmark and "FEATURED ON" in the label style, in Prussian Ink. Then "PHPLIVES.DEV" in white, in a Prussian Ink inverse block, in the route code shape.
- **Text as paths:** GitHub shows README images through a proxy that loads no fonts. The text is drawn as outlines from the card fonts, so the badge needs no font.
- **Colour:** no Signal Orange. A badge stays in a README for good, like a share card (see The Permanent Card Rule).

### Docket
A white sheet under the entry label, with the paper shadow and a 6px radius. Its parts, top to bottom:
1. **Sheet head:** "Parcel details" and the tracking number in mono, closed by a print rule.
2. **Details text** (optional): two or three plain sentences, at 17px.
3. **Install** (only when the entry has a package): the command strip with `composer require` and the Copy button. Here the strip is a Soft Rule tint with no shadow.
4. **Facts:** a list of term and value, split by Soft Rule lines. The order is fixed: Made by, Source, Docs, Licence, Topics, Shipped, Date from, Added, Checked, Archived. Docs, Licence and Topics show only when the entry gives them. Archived shows only on an archived entry: the day the daily build moved it, the first day whose cutoff is after its ship date. Topics holds the entry's topic tags. Terms sit in a 110px column (88px on narrow screens). Links carry a small out arrow. Made by lists each maker, with their GitHub and /dev/null links.
5. **Share foot:** a 2px perforation above it. "Share this parcel", the page address in mono, then the "Copy link" and "Share" buttons side by side, in the same outline style. "Copy link" is hidden when the browser has no clipboard. "Share" opens the device's own share menu, and it is hidden when the browser has none. The share card title is "Name: shipped with PHP", without the site name, because cards already show it.
6. **Badge for your README:** under the share foot, split from it by a Soft Rule line. The caption "Badge for your README", the line "Listed here? Add this badge to your README." with the badge image at its right, then the command strip with the badge Markdown and the Copy button. The strip is the same Soft Rule tint as Install, with no shadow. The Markdown wraps, so the whole snippet stays in view. The link goes to the entry page, with no tracking tags.
7. **QR code for this page:** under the badge, split from it by a Soft Rule line. The caption "QR code for this page", the line "Put it on a slide, a poster or a flyer. Scan it with a phone camera to open this page.", then the "Download SVG" and "Download PNG" links, in the same outline style as the share buttons. A preview of the code sits at the right, in the same place as the badge image above. Screen readers skip the preview, because the label already has the code. The files are at `/entries/{slug}/qr.svg` and `qr.png`. Both are Print Black on white, with a quiet zone of 4 modules. The PNG file is about 1000px wide, for print. Without GD, the build writes only the SVG file, and the PNG link is left out.

### Topic tag
A small handling mark in the docket's Topics row, one per topic. It says what the project is for, as a mark printed on the box.
- **Shape:** a 1.5px Print Black outline on paper, 2px radius, 5px by 8px of padding. No fill. Tags wrap in a row with a 6px gap.
- **Type:** the label shape (Archivo 700, 11px, uppercase, .09em letter spacing) in Print Black.
- **Link:** the tag links to the main page filtered by that topic (`/#topic={slug}`). It is a link only when the main page filter has the topic. Otherwise it is plain text. Hover fills it with Soft Rule. Screen readers hear "More entries about {label}".
- **Not a route code:** it is never filled black and never condensed, so it does not read as the stack. It is never orange.

### Neighbour stubs
The tear-off stubs of the parcels shipped just before and just after this one. They show that the list goes on. Each stub is a link.
- **Paper:** Thermal White (Night Label in the dark theme), 6px radius, the rest shadow. No lift, no rotation, no dimming.
- **Barcode:** a vertical barcode drawn from the neighbour's tracking number, on the outer side (left for before, right for after). It takes the full height of the stub. From 1100px it fills the paper from the page edge up to the text, so no blank paper shows between them. The text block is at most 210px wide.
- **Perforation:** a 2px dashed Perforation line on the side that faces the label.
- **Text:** the caption "Shipped before" with a left arrow, or "Shipped after" with a right arrow. Then the name in the title shape, the mono date, a small inverse stack code (2px radius) and the tracking number. The earlier stub is right-aligned, so its text sits next to the label. The name underlines on hover.
- **Placement:** see Layout. From 1100px they sit beside the label and the page edge cuts them. Below 1100px they sit as a row under the docket.

### Details link
A small bold link to the entry page, with a right arrow. On each home label it sits in the foot, beside the tracking number (13px). In the List view and the archive it sits under the source link in the Track column (12px). It is Archivo, not mono. Screen readers hear "Details for {name}".

### Stub (signature)
The top of a label, torn off along its perforation. There is one stub for each entry that does not get a full label. It is white paper with the paper drop shadow. The corners are 6px at the top, and the bottom edge is torn. Its parts, top to bottom:
1. **Name and route code:** the project name is on the left, at 22px and 72% width. The route code is a small inverse chip on the right, without the stack name. A 3px print rule sits under them.
2. **Sentence:** one plain sentence at 14px. It grows to fill the space, so the credits rows of the stubs in one row line up.
3. **Credits row:** a Soft Rule line is above it, and a dashed perforation line is below it. The makers are on the left, in bold. They wrap in their own column. The mono date stays on the right, on one line.
4. **Link:** while the site has no entry pages, "Source ↗" goes to the project's own source. When entry pages exist, "Details →" goes to `/entries/{slug}/`.

A stub has no barcode, postmark, waves or tracking number. It has no orange and no hover lift.

### Bundles
The main page groups the entries in bundles. Each bundle opens with a head on the field: a condensed heading on the left and a mono parcel count on the right, such as "4 parcels". A 3px rule in the field's text colour closes the head. Week heads are 22px and month heads are 26px.
- **This week:** up to 3 full labels. They are the entries added last, newest added first. If one of them is the newest parcel (the entry that shipped last), it is in Signal Orange. Otherwise the newest parcel is a stub with a NEWEST tag. The heading is "This week". When nothing was added this week, the heading is "Added last". This bundle has a note in place of the count. The note says when the labels were added.
- **Weeks:** every other entry is a stub, grouped by the date it shipped. The current week comes first. Each earlier week of the current month follows, such as "Week 40, 01/10 to 04/10". When an earlier week starts in the month before, its title starts on the first of the month. Weeks are ISO weeks in UTC, from Monday to Sunday.
- **Months:** the older entries in the 6-month window are in one bundle per month, such as "September 2026".

### Route code
The stack code printed inverse: Print Black block, white condensed weight 900 code, the stack name in small type below it. The same block, smaller, marks the stack in table rows. On the Built for PHP page and its tool pages, the block holds the tool's language, printed as a file extension: GO, RS, JS, TS, C, CPP or ZIG. Its label for screen readers reads "Written in: Rust", not "Stack: Rust".

### Manifest slip
The white slip in the hero. A head with "Manifest" and today's date over a 3px print rule. Then rows of term and value: Parcels, Shipped since, Last shipped and Stacks. Each stack in the Stacks row ("33 Laravel") is a link that opens the Map on that stack's branch, sorted by stack, and scrolls to it. Its address is `/#stack=laravel&view=map`. Parcels counts only the parcels on the main page, so it agrees with Shipped since. When the archive has parcels, a last row, Archive, links to it: "1 older parcel" or "N older parcels", in Archivo 700 with a right arrow. With an empty archive, the row is left out. A perforated foot holds one note, and it hides on narrow screens.

### Manifest sheet
The table shared by the archive and the List view. A head and a foot closed by print rules. Columns: No., Shipped, Project, Contents, From, Stack, Track. Rows take a Field Line tint on hover. The first row of the List view carries the NEWEST tag.
- **Groups:** the rows are in groups, one table body per group. Each group opens with a head row: the title in condensed type at 19px, then a mono count. A 2px print rule closes the head row. The head row takes no hover tint.
- **List view:** the first group is "This week" (or "Added last"). The bundles of the main page follow it.
- **Archive:** one group per month.

### Map view
The third view of the main page: a routing chart of the parcels. It shows the same entries as Labels and List, and it shares their state. Its hubs and bins are the stack and topic choices, so opening Laravel in the Map is the Laravel stack filter in the other views. Labels stays the default view. Without JavaScript the Map is hidden, like List. The archive has no Map.
- **Depot:** a small white slip on the left, like the manifest slip: "Depot" and today's date over a 3px print rule, then Parcels with the count that the search and the picked bin leave. When a bin is picked (a topic, or a stack when sorted by topic), a row names it: the kind as a caption ("TOPIC"), the name under it in bold (it wraps), and a small outline "Clear" button at the right, whether a hub is open or not. The pick narrows every hub, so it is never out of sight. Then a perforated foot, "Pick one to open its branch." The foot hides on narrow screens.
- **This Week:** the first hub in both sorts, plain paper with the name and a count, and no route code. It holds the same parcels as This week in Labels: the entries added since Monday, or, when nothing was added this week, the entries added last (it is then called "Added last"). It opens by default whenever no hub of the sort is picked, so the Map never starts empty. Picking a stack or a topic closes it, and closing that hub opens it again. Picking This Week itself closes it, and then every branch is closed. It narrows only the Map: Labels and List stay whole. Its bins are the topics (or the stacks) of the week.
- **Hubs:** one paper button for each stack, most common first, 64px tall and 240px wide: the inverse route code, the stack name in the title shape at 19px, a mono count and a chevron. Sorted by topic, the hubs are the topics, 48px tall, with no route code (a topic is never inverse), and Other last for the entries with no topic (`topic=none`). The order never changes. A hub with nothing left hides, unless it is open. The open hub has a 3px Print Black inner rule, and `aria-expanded` says it is open.
- **Branch:** it opens beside its hub, level with it. First a column of bins, 220px wide and 44px tall: "All" and then each topic (or each stack, sorted by topic), each with its count inside the open hub. A bin with nothing left hides, unless it is picked. Then the shelf: a bundle head with the branch name ("Laravel, Developer tools") and its parcel count, and the stubs of the branch, newest first, in a grid of columns of at least 250px. The shelf shows 6 stubs, then an outline button "Show all N" (and "Show fewer"). A new branch starts short again.
- **Lines:** 2px lines in the field ink at 30% join the depot to the hubs and each bin to the bins' trunk. The thin lines are drawn in CSS. The route of the open hub and the picked bin is 3px at full strength, from the depot to the hub, the bin and the shelf head: one SVG path under the paper, which the script draws from where the boxes are, with each corner halfway across the gap, so the lines always meet. The shelf head sits level with the first bin, so a route to it is straight. On narrow screens there is no route. The script also sets the branch's top.
- **761px to 1040px:** the depot sits above the hubs, the hubs are 220px, the bins 200px, and the shelf has one column.
- **760px and below:** an outline. The depot is a full-width slip. The hubs are full width, 56px tall (48px for topics), on a thin trunk with a tick to each. The branch opens under its hub, on a 3px rule, and the chevron turns down. The bins become field chips that wrap, in the style of the filter chips (pressed fills with the field ink). The shelf has one column.
- **Motion:** none. The stubs on the shelf do not tear in, and nothing moves when a branch opens.

### /dev/null band
A full-width Prussian band (Night Band in the dark theme). It holds the heading "Shipped something in PHP?", one line of text, the CTA and the command strip. The command strip is a white bar with the mono `curl` command and the Copy button. A note below it says what the command needs. The **Dispatch log** strip appears only when there are posts. It is a torn-edge paper strip with dated posts split by perforations.

### Read-mode sheets
Privacy and Credits use a page head on the field and one white sheet. Privacy is sections of body text at a 65ch measure. Credits is groups of items in three columns: the name, what the site uses it for, and its maker and licence. Inline code sits on a Soft Rule tint.

Feeds uses the same head and sheet. Each feed is one row in three columns: its name (a stack feed has its route code before the name), what it holds, and its link on a command strip with a Copy button. The main feed comes first. The stack feeds and the topic feeds follow in two groups, "By stack" and "By topic". Each group opens with a 2px Ink rule and a caption in the label shape (11px, uppercase, .09em). A topic feed has no code before its name, as a topic is never a route code. The link column is up to 27rem wide, so the longest topic feed link shows in full. The command strip has a Soft Rule fill, as on the entry page. Below 860px the columns stack.

### Footer
On every page. It opens with the **contribute row**: a section-style heading ("Open source. Anyone can help."), one line of text, and the contribute CTA with its text link on the right. A Field Line hairline splits it from the rest: the maker line, the links, the fine print, and Privacy · Credits · Feeds. Feeds links to `/feeds/`. The note under the main section head also links to it: "Follow new entries by RSS".

### Navigation
The top bar: the wordmark "phplives.dev" (condensed 75%, weight 800) on the left, then Manifest, Archive, Built for PHP (only while that page is on) and "Commit it on /dev/null", then the theme toggle. The current page is underlined with a 2px line. Links on paper and on the field underline at 1px and thicken to 2px on hover.

### Motion
Labels print in once on load: each one reveals from top to bottom with a clip-path over .95s, 70ms after the one before. Then each postmark stamps down, scaling from 1.3 to 1 over .4s, 700ms after its label starts. The label on an entry page prints in and stamps in the same way. Home stubs do not print in or stamp. They only tear in. Each stub reveals from the top with a clip-path over .45s. At the same time it drops 6px and settles from -0.6deg. A stub starts 600ms after load, plus 40ms for each place in its bundle. The delay stops growing after the 12th stub. The docket and the neighbour stubs do not move. The print-in, the stamp and the tear-in are all off under `prefers-reduced-motion`. The theme change fades the field over .3s.

## Do's and Don'ts

### Do:
- **Do** put every piece of content on paper: a label, a stub, the slip, a sheet or a strip.
- **Do** split label fields with 3px Print Black rules.
- **Do** keep Signal Orange on the newest parcel only: strip, postmark and NEWEST tag.
- **Do** print the postmark and the waves in Prussian Ink, in both themes.
- **Do** set condensed headings in Archivo with .12em word spacing.
- **Do** use JetBrains Mono for dates and machine data, and write dates as DD/MM/YYYY.
- **Do** keep the page fully usable without JavaScript: full labels and bundles of stubs, tools hidden.
- **Do** give a home stub only the top of a label: route code, name, sentence, credits row and one link.
- **Do** cast a home stub's shadow with the drop-shadow filter (`--shadow-drop`), so it follows the torn edge.
- **Do** turn off the print-in, the stamp and the tear-in under `prefers-reduced-motion`.
- **Do** keep neighbour stubs full-contrast paper with the rest shadow, and let the page edge cut their barcode from 1100px.
- **Do** keep the earlier parcel on the left and the later parcel on the right, at every width.

### Don't:
- **Don't** build a showcase grid of logo cards or an awesome-list link dump.
- **Don't** use Signal Orange for buttons, links, hover, focus or any second highlight.
- **Don't** print a topic tag inverse or condensed: the inverse block is the stack's route code.
- **Don't** add a second accent colour or colour-code the stacks.
- **Don't** add shadows to anything that is not paper, or use hard offset shadows.
- **Don't** round corners past 6px or use pill shapes.
- **Don't** add motion beyond the print-in, the stamp, the stub tear-in, the label lift and the theme fade.
- **Don't** add a barcode, postmark, waves or tracking number to a stub.
- **Don't** show the cancellation waves on a label narrower than 378px.
- **Don't** dim, fade, lift or rotate a neighbour stub. It is paper, only partly on screen.
- **Don't** give the docket's command strip a shadow: it is printed on the docket.
- **Don't** use Signal Orange on a share card or on the README badge.
- **Don't** put the name, the stack code, the date or `phplives.dev` of a share card outside the square in its middle.
