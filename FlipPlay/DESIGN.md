# DESIGN.md — FlipPlay

Source: Figma file `nail11s5h4vWxHvAC9sFTv`, node `2012:2` ("design.md" spec of the STREAM concept).
Scope: FlipPlay catalog, add-media form, media detail, and personal collection (Modul 4 UI).
Out of scope from the source: sign up, sign in, plan selection, payment, watch dashboard, subscription.

This file separates three things:
1. **Observed**: values stated in the Figma source.
2. **Filtered**: source values kept, but limited by antislop-ui rules. Each one has a reason.
3. **Proposed**: values the source does not define. They are marked so they can be reviewed.

---

## 1. Overview

FlipPlay is a media library. Covers are the main visual content, so a dark canvas keeps the artwork
in focus. This is the brand reason for dark mode. The interface stays quiet so the artwork and the
title do the work. One indigo action marks the main decision on each screen.

## 2. Color

| Role | Value | Status | Use |
|---|---|---|---|
| Canvas | `#0A071B` | Observed | Page background |
| Surface | `#19152E` | Observed (source: Danger Zone panel) | Forms, collection rows, panels |
| Text primary | `#FFFFFF` | Observed | Headings, titles, primary text |
| Text secondary | `#FFFFFF` at 60% | Observed | Metadata, supporting copy. Verify contrast on canvas and surface. |
| Text tertiary | `#FFFFFF` at 40% | Observed | Only for non-essential metadata. Do not use for labels or errors. |
| Primary action | `#4F46E5` | Observed | One filled primary button per screen |
| Selected nav | `#3D3762` | Observed | Active navigation item background |
| Destructive (text on dark) | `#FF0000` | Observed, flagged | Source says review contrast. Use a lighter red for text on dark surfaces. |
| Destructive (filled) | `#B42318` with white text | Proposed | Hapus dari koleksi as a filled button |
| Accent cyan | `#1CD5F8` | Filtered | Not used. Source uses it as an uppercase eyebrow, which antislop flags. |
| Badge accent | `#6EC2DF` | Filtered | Not used. No badges in FlipPlay. |
| Ambient glows | `#0D323A`, `#37152D` | Filtered | Not used. Glow is limited to at most one element (see §6). |

Palette rules:
- At most three core colors (canvas, surface, text) plus one accent (primary indigo).
- The accent appears only on the primary action and the active navigation state. Nowhere else.
- Never rely on color alone for status. Pair color with text.

## 3. Typography

| Role | Font | Size / weight | Use |
|---|---|---|---|
| UI | Inter | 16px Regular / Medium | Body, labels, buttons, inputs |
| Page title | Inter | 40px Bold | Katalog, Tambah media, Koleksi |
| Media detail title | Inter | 32px Bold | Title on detail page |
| Section heading | Inter | 24px Bold | "Dimiliki oleh", "Koleksi" |
| Media title (cards) | Inter | 21px Semi Bold | Title in catalog rows and tiles |
| Metadata | Inter | 14px Regular, 60% white | Creator, year, category |
| Wordmark | Caveat Bold | 40px | "FlipPlay" in the header only. Not for other labels. |

Filtered:
- Inter is on the default roster that antislop lists. The source chooses it, so it stays. The reason
  is written here: it is neutral enough for a data-heavy UI and matches the source.
- Do not use all-caps labels. The source's cyan uppercase eyebrow is not carried over.
- Do not put a single word in italic, bold, or a different color inside a heading.
- Do not use monospace for years or counts. Use `tabular-nums` with Inter.
- Keep line length under 80 characters for body text.

## 4. Shape, elevation, and motion

| Element | Radius | Elevation | Note |
|---|---|---|---|
| Primary button | 24px | None | Source value. Same radius for all buttons is not allowed; see below. |
| Secondary button | 24px | None | Outline, transparent fill |
| Media tile | 24px | None | Source value. Artwork is darkened behind title text. |
| Form input | 12px | None | Filtered from the source's pill shape. Labels stay above fields. |
| Surface panel | 16px | None | Proposed |

Filtered:
- The source uses 24–44px radii on almost everything. Antislop flags a single generous radius
  applied everywhere. FlipPlay keeps 24px for the primary CTA and media tiles, which are the
  visual anchors, and uses 12px for inputs so form fields read as fields.
- No shadows. Elevation is not needed in this UI.

Motion:
- Hover and focus change color or outline only, over 150ms ease-out.
- No looping animation. No pulsing dots. No entrance animation on every element.
- Respect `prefers-reduced-motion`.

## 5. Layout

- Desktop reference width is 1440px. Support 360px to 1440px.
- Top navigation, not a sidebar. The source's sidebar shell does not fit a catalog app with three
  top-level pages (Katalog, Koleksi, and the add-media action). The sidebar is not used.
- Catalog: list of rows with a visible divider, not a grid of identical cards. Each row answers the
  one decision a user makes here: find a title and open it.
- Media tiles are used only where artwork is the point (featured or ranked shelves). Not for the
  default catalog.
- Form: single column on mobile; two columns for short fields on desktop.
- Detail: artwork on the left at 3:4, metadata and collection actions on the right. Stacks on mobile.

Horizontal rails (from source "Continue Watching" shelves) are not used in FlipPlay. If a rail is
added later, it needs keyboard scrolling and visible focus, as the source requires.

## 6. Components

**Primary button.** One per screen. Indigo fill, white 16px Medium label, 48px height, 24px radius.
Hover uses a darker indigo, `#4338CA` (proposed, not in source).

**Secondary button.** Transparent with a 1px outline in `#FFFFFF` at 30%. Label white. Do not use
an outline alone as a disabled state; disabled uses reduced opacity and `aria-disabled`.

**Destructive action.** Text-only for row actions ("Hapus dari koleksi") in the lighter red. Filled
destructive only inside a confirmation step.

**Form input.** Visible label above. 48px height, 12px radius, 1px border at 20% white, surface fill.
Focus: 2px outline in the primary indigo, offset 2px. Error: red border plus a text message that
names the fix ("Tahun harus antara 1900 dan 2100.").

**Media row (catalog and collection).** Title 21px Semi Bold, creator and year in metadata text,
category as text. One action on the right. Focus on the whole row must be visible.

**Media tile (featured only).** 24px radius. Artwork darkened with a gradient scrim behind the title.
Title and year anchored at the bottom. Oversized rank numerals only in ranked shelves.

**Filter tabs.** Text buttons with an underline on the active item. Not pills. The active state has a
weight change and an underline, so it does not depend on color alone.

**Glow (one place maximum).** The source's indigo glow may appear behind the featured media preview on
the detail page. Nowhere else. Other ambient glows are not used.

## 7. Content and writing

- UI language is Indonesian. Labels are short, sentence case, and use active verbs
  ("Tambah ke koleksi", "Hapus dari koleksi", "Simpan media").
- The same action keeps the same name through the flow. A button that says "Tambah ke koleksi" must
  produce a message that says "Ditambahkan ke koleksi".
- Empty states say why the screen is empty and give the next action. Example: "Belum ada media di
  koleksi Pengguna A. Tambahkan media dari katalog."
- Error messages state what is wrong and how to fix it. They do not apologize.
- Do not use emoji. Do not use "→" on buttons.
- Do not invent metrics, names, or activity. Show "Belum diisi" for missing fields.
- Source copy mixes English and Indonesian and the source's mock titles and years do not match
  across screens. Reconcile against the FlipPlay database. Do not copy the mock content.

## 8. Accessibility

- Visible focus on every interactive element (2px indigo outline, offset 2px).
- Keyboard access for everything. Icon-only controls need accessible names. FlipPlay has few icons;
  prefer text labels.
- Contrast: check 60% white metadata on canvas and surface before shipping. Check the destructive
  text color on both surfaces.
- Status messages use a live region (`role="status"`).
- Text sizes do not go below 14px for metadata and 16px for controls.

## 9. Open items (not defined by the source)

- No mobile reference. Layout rules above are proposed.
- Empty, loading, and error states are not defined in the source. The copy rules in §7 cover them.
- FlipPlay wordmark. The source's Caveat wordmark belongs to "STREAM". Design a FlipPlay wordmark or
  use Inter Bold until one exists.
- Confirm whether the filled destructive color `#B42318` is acceptable, or pick another value that
  passes contrast with white text.
- Confirm whether the single glow on the detail page is wanted at all.