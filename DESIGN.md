---
name: AttendFlow
description: Presensi dan izin program studi, dicatat seperti buku register kantor prodi.
colors:
  ink: "#242326"
  ink-2: "#45434a"
  ink-3: "#62616a"
  paper: "#faf9f6"
  sheet: "#ffffff"
  rule: "#e4e4e7"
  rule-strong: "#cfcbd0"
  shell: "#8b151b"
  shell-deep: "#6d1015"
  shell-ink: "#ffffff"
  shell-muted: "#f2dadb"
  stamp: "#8b151b"
  stamp-soft: "#f8eceb"
  ok: "#165b36"
  ok-soft: "#e7f3eb"
  warn: "#744308"
  warn-soft: "#fbf1d8"
  bad: "#8f1d24"
  bad-soft: "#f9e9e8"
  info: "#8b151b"
  info-soft: "#f1eff0"
  focus: "#6d1015"
  focus-on-shell: "#e7a744"
typography:
  display:
    fontFamily: "Inter, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(26px, 3vw, 34px)"
    fontWeight: 700
    lineHeight: 1.15
    letterSpacing: "-0.025em"
  body:
    fontFamily: "Inter, ui-sans-serif, system-ui, sans-serif"
    fontSize: "15px"
    fontWeight: 400
    lineHeight: 1.55
    letterSpacing: "0em"
  body-small:
    fontFamily: "Inter, ui-sans-serif, system-ui, sans-serif"
    fontSize: "12.5px"
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: "0em"
  data:
    fontFamily: "ui-monospace, SFMono-Regular, Cascadia Mono, Roboto Mono, Menlo, Consolas, monospace"
    fontSize: "12px"
    fontWeight: 500
    lineHeight: 1.5
    letterSpacing: "0em"
rounded:
  control: "8px"
  panel: "12px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "12px"
  lg: "16px"
  xl: "22px"
  section: "26px"
  page: "clamp(24px, 3vw, 40px)"
components:
  button-primary:
    backgroundColor: "{colors.shell}"
    textColor: "#ffffff"
    rounded: "{rounded.control}"
    padding: "0 14px"
    height: "44px"
    typography: "{typography.body-small}"
  button-default:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    padding: "0 14px"
    height: "44px"
    typography: "{typography.body-small}"
  button-danger:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.bad}"
    rounded: "{rounded.control}"
    padding: "0 14px"
    height: "44px"
    typography: "{typography.body-small}"
  input:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    padding: "9px 11px"
    height: "44px"
    typography: "{typography.body}"
  register:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.ink}"
    rounded: "{rounded.panel}"
    padding: "12px 14px"
    typography: "{typography.body-small}"
  stamp:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.stamp}"
    rounded: "{rounded.control}"
    padding: "3px 7px 2px"
    typography: "{typography.data}"
---

## Overview

AttendFlow is the programme office's own record book, not a SaaS dashboard. The
user-supplied HTML prototypes are the visual source of truth: a maroon shell,
warm paper, restrained gold accents, and clear register tables. Keep Laravel
workflows and database-backed content; never copy prototype data or simulated
role switching.

Content is documentary and dense: names, dates, approval decisions, and
attendance times. Use the source design's simple sans typography, focused
headings, rounded panels, and legible tables. Keep the public availability list
truthful and do not expose leave reasons or private identifiers.

## Colors

- **Shell `#8b151b` / `#6d1015`** — navigation rail, primary actions, and
  public masthead. The one dark anchor.
- **Paper `#faf9f6`, sheet `#ffffff`** — page ground and record surfaces.
- **Ink `#242326`, ink-2 `#45434a`, ink-3 `#62616a`** — headings, body, and
  secondary metadata in that order.
- **Rule `#e4e4e7`, rule-strong `#cfcbd0`** — hairlines between rows and the
  visible border of controls.
- **Gold `#e7a744`** — focus on dark surfaces and selected state details.
- **Ok `#165b36`, warn `#744308`, bad `#8f1d24`, info `#8b151b`** — status text
  and their soft tints for fills only.
- Status colors always carry a word. Color alone never communicates a state.

## Typography

- **Inter 700.** Page titles, section headings, and the brand wordmark match the
  supplied prototypes.
- **Body: Inter 400 at 15px/1.55.** Tables step down to 13px, metadata to
  12.5px. Nothing content-bearing below 11px.
- **Data: tabular numerals and system monospace at 12px.** References, times,
  and period ranges keep their alignment.
- Micro-labels are 11px or 600 Inter with slight tracking.
  Never smaller than 11px.

## Layout

- Fixed shell: `272px` sticky rail + fluid main. The rail collapses behind a
  Menu button at `900px`.
- Top bar carries the area label, date, current user, and public-board link.
- Content `max-width: 1320px`, page padding `clamp(24px, 3vw, 40px)`.
- Page header is a two-part band: title and meta on the left, actions on the
  right, closed by a `2px` ink rule.
- Registers are full-width tables. Filters sit above them and wrap on narrow
  screens.
- At `640px`, registers get `min-width: 540px` and scroll horizontally instead
  of crushing names and actions into unreadable columns.

## Elevation & Depth

Surfaces rely on borders and warm paper rather than heavy shadows or blur.

## Shapes

Controls use an `8px` radius and larger content panels use `12px`. Status stamps
remain compact and text-labelled.

## Components

- **Rail nav** — grouped links with a clear active state and accessible labels.
- **Page head** — title, meta line with counts and period, actions at
  the right, closed by the ink rule.
- **Filter bar** — labelled fields and a submit button in one wrapping row.
- **Register** — ruled table with uppercase 11px headers on a pale tint, hover
  row tint, and a footer row for totals or pagination.
- **Stamp** — compact, text-labelled status badge with a semantic color.
- **Record** — two-column detail sheet: summary `dl` on the left, replacement
  schedule and decision form on the right; stacks at `1080px`.

## Do's and Don'ts

- Do keep the shell dark and the work area paper-light.
- Do use a clear type scale and tabular numerals for dates and counts.
- Do let rules and whitespace separate information.
- Do keep Indonesian copy as written; labels are part of the product.
- Do show dates and status only when they come from real application data.
- Don't add shadows, glass, gradients, or floating cards.
- Don't over-round panels or use icon-only actions without a label.
- Don't encode status in color alone.
- Don't use purple, neon, or decorative illustration.
- Don't shrink functional text below 11px to fit a table.
