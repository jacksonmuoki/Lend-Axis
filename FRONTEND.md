# Microfinance System: Complete Frontend Guide

> The single reference for everyone building the UI: designers, frontend developers,
> backend developers wiring screens, and QA. Pair it with `complete.md`
> (system, database, payments, security). This file covers **how every screen looks,
> behaves and adapts to every device**.

Live previews already built (sample data): dashboards (CEO, Regional Manager,
Relationship Officer), reports center, and the mobile officer dashboard. Use them as
the visual reference.

---

## Table of Contents

1. [Principles](#1-principles)
2. [Stack and setup](#2-stack-and-setup)
3. [Design tokens](#3-design-tokens)
4. [Typography, spacing, shape](#4-typography-spacing-shape)
5. [Responsive strategy](#5-responsive-strategy)
6. [App shell and navigation](#6-app-shell-and-navigation)
7. [Component library](#7-component-library)
8. [Dropdowns: where and how](#8-dropdowns-where-and-how)
9. [Page specifications](#9-page-specifications)
10. [Forms](#10-forms)
11. [Tables and lists](#11-tables-and-lists)
12. [Dashboards](#12-dashboards)
13. [Reports UI](#13-reports-ui)
14. [Permissions in the UI](#14-permissions-in-the-ui)
15. [Light and dark theme](#15-light-and-dark-theme)
16. [Accessibility](#16-accessibility)
17. [Performance](#17-performance)
18. [Folder structure](#18-folder-structure)
19. [Device and browser test matrix](#19-device-and-browser-test-matrix)
20. [Definition of done and checklist](#20-definition-of-done-and-checklist)

---

## 1. Principles

| Principle | What it means in practice |
|---|---|
| **Mobile first** | Officers work in the field on phones. Design the 360px screen first, then scale up. |
| **One codebase, every device** | Same pages adapt: phone, tablet, laptop, large monitor. No separate "mobile site". |
| **Numbers first** | The most important figure on each screen is the largest thing on it. |
| **Fewest taps** | Common tasks (collect, call, new loan) are one tap from the dashboard. |
| **Safe by design** | Dangerous actions (disburse, reverse, write-off) need a confirmation step and show who and how much. |
| **Honest states** | Every screen has loading, empty, error and offline states. No blank screens. |
| **Role aware** | Users never see buttons or menus they cannot use. Server still enforces everything. |
| **Accessible** | Keyboard usable, screen reader friendly, readable contrast in light and dark. |

---

## 2. Stack and setup

The visual spec works with any stack. Recommended (matches `complete.md`):

| Need | Choice |
|---|---|
| Templates | Laravel Blade |
| Interactivity | Livewire 3 + Alpine.js (or Vue 3 / React with Inertia if the team prefers) |
| Styling | Tailwind CSS 3 with design tokens as CSS variables (Section 3) |
| Icons | Lucide (SVG, tree-shaken) |
| Charts | Inline SVG for doughnut and bars (as in previews); Chart.js only for dense trend charts |
| Font | Manrope (Google Fonts) with system fallback |
| Tables | Server-side pagination, sorting and filtering |
| Forms | Server validation (Laravel) plus inline client hints |
| Build | Vite |

### Setup

```bash
npm install
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
npm install alpinejs lucide
npm run dev        # development
npm run build      # production
```

`tailwind.config.js` maps tokens to CSS variables:

```js
export default {
  darkMode: ['class', '[data-theme="dark"]'],
  content: ['./resources/**/*.{blade.php,js,vue}'],
  theme: {
    extend: {
      colors: {
        bg: 'var(--bg)', card: 'var(--card)', text: 'var(--text)', muted: 'var(--muted)',
        line: 'var(--line)', navy: 'var(--navy)', blue: 'var(--blue)', teal: 'var(--teal)',
        good: 'var(--good)', warn: 'var(--warn)', bad: 'var(--bad)'
      },
      fontFamily: { sans: ['Manrope', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'] },
      screens: { sm: '480px', md: '768px', lg: '1024px', xl: '1280px', '2xl': '1536px' }
    }
  }
}
```

---

## 3. Design tokens

Define once in `resources/css/tokens.css`. Everything else uses these variables, so
re-branding means editing one file.

```css
:root{
  /* surfaces */
  --bg:#eef2f6; --card:#ffffff; --head:#ffffff; --btn:#eef2f6;
  --text:#14233a; --muted:#66758a; --line:#e2e8f0; --track:#e4e9f0;
  /* brand */
  --navy:#12305a; --blue:#1f5fa8; --teal:#0f7c8a;
  /* status */
  --good:#1f8a5b; --warn:#b7791f; --bad:#a32638;
  /* risk tiles */
  --tile-arrears:#8a5a1c; --tile-dues:#2c5f8f; --tile-npl:#7d2230;
  /* PAR doughnut buckets */
  --par-1:#d9a441; --par-2:#d2772c; --par-3:#b8402f; --par-4:#7d2230;
  --shadow:0 8px 24px rgba(18,48,90,.09);
  color-scheme:light;
}
:root[data-theme="dark"]{
  --bg:#0a111d; --card:#131c2c; --head:#131c2c; --btn:#1d283b;
  --text:#e8eef7; --muted:#91a0b5; --line:#233148; --track:#243349;
  --blue:#5b9bea; --teal:#3cc0cf;
  --good:#4cc38a; --warn:#e0a94a; --bad:#e5677a;
  --shadow:0 8px 24px rgba(0,0,0,.4);
  color-scheme:dark;
}
```

### Colour usage rules

| Use | Token |
|---|---|
| Primary buttons, active tab, active nav item | `--navy` (light) / `--blue` (dark) |
| Links, secondary actions | `--blue` |
| Positive (paid, current, success) | `--good` |
| Attention (due, pending, awaiting) | `--warn` |
| Problem (overdue, failed, NPL) | `--bad` |
| Collection rate bar colour | `>= 95%` good, `85-94%` warn, `< 85%` bad |
| PAR bucket colours | `--par-1` to `--par-4`, lightest to darkest |

Never use colour alone to carry meaning. Pair it with a label or icon.

**Brand placeholder:** the logo shows "Your Brand". Replace the logo SVG and the
`--navy`, `--blue`, `--teal` values with your brand colours.

---

## 4. Typography, spacing, shape

| Token | Value |
|---|---|
| Font | Manrope, weights 400, 500, 600, 700, 800 |
| Base size | 15px mobile, 16px desktop |
| Big KPI number | 34px mobile, 40px desktop, weight 700, letter-spacing -1px |
| Page title | 20px mobile, 24px desktop, weight 800 |
| Section title | 16px, weight 700 |
| Body | 14 to 15px |
| Caption / helper | 12px, `--muted` |
| Spacing scale | 4, 8, 12, 16, 20, 24, 32, 40 px |
| Card radius | 22px (large cards), 12px (tiles, inputs), 99px (chips, pills) |
| Touch target | minimum 44 x 44 px |
| Shadows | one level only: `--shadow` |

Numbers: use thousands separators (`52,038`). Large values use short form on tiles
(`235.4M`, `64K`) with the full value on hover or in the detail view. Currency is KES,
shown once in the label (`MTD arrears (KES)`), not on every number.

---

## 5. Responsive strategy

### 5.1 Breakpoints

| Name | Width | Typical device | Layout |
|---|---|---|---|
| `xs` | 0 to 479 | small phones | single column, bottom navigation |
| `sm` | 480 to 767 | large phones | single column, wider cards |
| `md` | 768 to 1023 | tablets | two columns, collapsible left rail (icons only) |
| `lg` | 1024 to 1279 | small laptops | fixed left sidebar, 2 to 3 column content |
| `xl` | 1280 to 1535 | desktops | sidebar, 3 to 4 column content |
| `2xl` | 1536+ | large monitors | content capped at 1440px, centered |

### 5.2 Layout per device

| Element | Phone | Tablet | Desktop |
|---|---|---|---|
| Navigation | Bottom tab bar (4 items) + "More" drawer | Left icon rail, expands on tap | Full left sidebar with labels |
| Top bar | Logo, search icon, bell, avatar | Adds page title | Adds global search box, breadcrumbs, theme toggle |
| KPI tiles | Stacked, full width | 2 per row | 3 per row (4 on xl) |
| Charts | Full width, simplified | Side by side | Side by side with legends |
| Tables | Convert to cards | Table with horizontal scroll | Full table |
| Forms | Single column, steps | Two columns | Two columns, summary side panel |
| Dropdowns | Open as **bottom sheet** | Popover | Popover |
| Modals | Full-screen sheet | Centered dialog | Centered dialog |
| Filters | Collapsed behind a "Filters" button | Inline row | Inline row |

### 5.3 CSS building blocks

```css
/* Fluid page container */
.page{ width:100%; max-width:1440px; margin-inline:auto; padding:14px 16px 28px; }
@media (min-width:768px){ .page{ padding:20px 24px 36px; } }

/* Auto-responsive grids: no per-breakpoint rules needed */
.kpi-grid{ display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); }
.card-grid{ display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); }

/* Two-pane desktop layouts collapse automatically */
.split{ display:grid; gap:14px; grid-template-columns:1fr; }
@media (min-width:1024px){ .split{ grid-template-columns:2fr 1fr; } }

/* Respect notches and home indicators */
.topbar{ padding-top:env(safe-area-inset-top); position:sticky; top:0; }
.bottom-nav{ padding-bottom:env(safe-area-inset-bottom); position:fixed; bottom:0; }

/* Prevent iOS zoom on focus */
input,select,textarea{ font-size:16px; }

/* Never allow sideways page scroll; wide things scroll inside their own box */
html,body{ overflow-x:hidden; }
.scroll-x{ overflow-x:auto; -webkit-overflow-scrolling:touch; }
```

Always include:
```html
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
```

### 5.4 Rules every screen must follow

1. No fixed pixel widths on containers. Use `%`, `fr`, `minmax`, `clamp`.
2. Text never truncates silently: wrap, or truncate with a tooltip and full text on tap.
3. Anything wider than the screen (tables, long charts) scrolls inside its own container.
4. Use `100dvh`, not `100vh`, for full-height layouts on mobile browsers.
5. Images and the doughnut SVG scale with `max-width:100%` and `viewBox`.
6. Test at 320px wide; nothing may break.
7. Support portrait and landscape.
8. Respect `prefers-reduced-motion`: disable transitions if set.

---

## 6. App shell and navigation

```
Phone                      Tablet                      Desktop
+---------------+          +--+------------+           +-------+----------------------+
| Top bar       |          |  | Top bar    |           |       | Top bar + search     |
+---------------+          |R +------------+           | Side  +----------------------+
|               |          |a |            |           | bar   |                      |
|   Content     |          |i |  Content   |           | (full)|      Content         |
|               |          |l |            |           |       |                      |
+---------------+          +--+------------+           +-------+----------------------+
| Bottom tabs   |
+---------------+
```

### 6.1 Menu by role

Menu items are generated from permissions, not hard-coded per role.

| Menu item | CEO | Regional Mgr | Branch Mgr | Credit Officer | Relationship Officer | Finance | Collections | Accountant | Auditor |
|---|---|---|---|---|---|---|---|---|---|
| Dashboard | yes | yes | yes | yes | yes | yes | yes | yes | yes |
| Customers | yes | yes | yes | yes | yes | yes | yes | yes | yes |
| Loan applications | yes | yes | yes | yes | yes | view | view | view | view |
| Approvals | yes | yes | yes | yes | - | - | - | - | view |
| Fee requests (STK) | yes | yes | yes | - | yes | yes | - | - | view |
| Disbursements | yes | view | - | - | view | yes | - | view | view |
| Repayments | yes | yes | yes | view | yes | yes | yes | yes | yes |
| Suspense | yes | - | - | - | - | yes | - | - | view |
| Collections | yes | yes | yes | - | yes | - | yes | - | view |
| Reports | yes | yes | yes | yes | yes | yes | yes | yes | yes |
| Accounting | yes | - | - | - | - | yes | - | yes | view |
| Users and roles | yes | - | - | - | - | - | - | - | view |
| Settings | yes | - | - | - | - | - | - | - | view |
| Audit log | yes | - | - | - | - | - | - | - | yes |

### 6.2 Phone bottom tabs (max 4 + More)

| Role | Tabs |
|---|---|
| Relationship Officer | Home, Customers, Collect, Reports, More |
| Regional / Branch Manager | Home, Approvals, Collections, Reports, More |
| CEO | Home, Approvals, Reports, Branches, More |
| Finance | Home, Disburse, Payments, Reports, More |

"More" opens a drawer listing every other menu item and Sign out.

### 6.3 Top bar

| Item | Phone | Desktop |
|---|---|---|
| Logo | yes | yes (in sidebar) |
| Global search (customer name, ID number, phone, loan number) | icon opens full-screen search | inline box, shortcut `/` |
| Refresh data | yes | yes |
| Notifications bell with count | yes | yes |
| Theme toggle | in profile menu | visible button |
| Profile menu (dropdown) | avatar opens sheet | avatar opens popover |

Profile menu: name, role, branch, Change password, Security (2FA), Theme, Sign out.

---

## 7. Component library

Build each component once, document it, and reuse it. Every component supports light
and dark theme and all states.

### 7.1 Buttons

| Type | Use | Style |
|---|---|---|
| Primary | Main action on a screen | Navy fill, white text |
| Secondary | Supporting action | Outlined, blue text |
| Danger | Reverse, write-off, delete | Red fill, needs confirmation |
| Ghost | Low emphasis | Text only |
| Icon | Toolbar | 44px square |

States: default, hover, pressed, focus ring (2px blue outline), disabled, loading
(spinner, button disabled to stop double-submits).

**Money buttons always disable on click** until the server responds. This prevents
double STK requests and double disbursements.

### 7.2 KPI tile (portfolio tile)

```html
<div class="tile">
  <div class="tile-top">
    <div class="tile-value">235.4M</div>
    <div class="tile-label">Outstanding loan balance</div>
  </div>
  <div class="tile-strip">9,840 loans</div>
</div>
```

```css
.tile{ border-radius:12px; overflow:hidden; color:#fff; background:var(--navy); }
.tile-top{ padding:16px 16px 11px; }
.tile-value{ font-size:clamp(28px,5vw,40px); font-weight:700; letter-spacing:-1px; line-height:1.1; }
.tile-label{ font-size:14px; margin-top:6px; opacity:.92; }
.tile-strip{ background:rgba(5,15,40,.25); border-top:1px solid rgba(255,255,255,.4);
             padding:9px 16px; font-weight:600; }
.tile--arrears{ background:var(--tile-arrears); }
.tile--dues{ background:var(--tile-dues); }
.tile--npl{ background:var(--tile-npl); }
```

Optional subtle contour pattern as an SVG background (see the dashboard preview).
Tiles on a white rounded panel as in the reference design.

### 7.3 Progress bar (collection rate, prepayment)

```html
<div class="pb">
  <div class="pb-head"><span>CR today</span><em>87%</em></div>
  <div class="pb-track"><i class="pb-fill is-warn" style="width:87%"></i><span class="pb-target" style="left:95%"></span></div>
  <div class="pb-foot"><span>KES 1.42M collected</span><span>KES 1.63M due</span></div>
</div>
```

The bar gets `aria-valuenow`, `role="progressbar"`. Target marker shows 95%.

### 7.4 PAR doughnut

Inline SVG, no library. Four segments for 1-30, 31-60, 61-90, 90+ days. Centre shows
total PAR (PAR 1) and PAR 30. Legend beside it on wide screens, **below it on screens
under 400px**. Each legend row: bucket, percentage of portfolio, KES amount.

```css
.par{ display:flex; gap:14px; align-items:center; flex-wrap:wrap; }
.par svg{ width:min(150px,40vw); height:auto; }
.par-legend{ flex:1; min-width:180px; }
```

Segments use `stroke-dasharray` on circles with `r=15.915` (circumference = 100 units,
so a value is its own percentage). Add `role="img"` and a text alternative listing the
values.

### 7.5 Chips and status badges

| Status | Chip colour |
|---|---|
| Current, Paid, Active, Success | good |
| Due, Pending, Awaiting fee, Queued | warn |
| Overdue, Failed, Rejected, Locked | bad |
| Info, Draft, Submitted | blue |

Loan status list and its chip: `draft`, `submitted`, `appraised`, `approved`,
`rejected`, `awaiting_fee`, `fee_paid`, `disbursing`, `active`, `closed`,
`written_off`, `cancelled`.

### 7.6 Cards, tabs, steppers

- **Card:** white, 22px radius, `--shadow`, 16px padding.
- **Segmented tabs:** pill group (used for role switch, period switch). Scrolls
  horizontally if too many.
- **Stepper:** loan application wizard. Phone shows "Step 2 of 5" plus a progress bar;
  desktop shows the full step list.

### 7.7 Overlays

| Component | Phone | Desktop |
|---|---|---|
| Modal / confirm | Bottom sheet, drag handle, full width | Centered dialog, max 480px |
| Dropdown | Bottom sheet | Popover |
| Date picker | Bottom sheet | Popover |
| Toast | Top, full width | Top right |
| Confirm dangerous action | Sheet with summary and typed confirmation for large amounts | Same, in dialog |

### 7.8 Feedback states

| State | Pattern |
|---|---|
| Loading | Skeleton shapes matching the layout (not a spinner on a blank page) |
| Empty | Icon, one sentence, one action ("No customers yet. Add customer") |
| Error | Plain message, reason if known, Retry button |
| Offline | Banner "You are offline. Showing saved data." Disable money actions |
| Success | Toast, and for money events a receipt view |
| Pending payment | Inline live status "Waiting for customer to enter M-Pesa PIN..." with countdown |

---

## 8. Dropdowns: where and how

### 8.1 Types

| Type | Use when | Example |
|---|---|---|
| **Native select** | 2 to 8 fixed options, simple | Gender, marital status, repayment frequency |
| **Searchable select (combobox)** | More than 8 options or searching helps | Customer, loan officer, branch, loan product, county |
| **Cascading selects** | Choice depends on a previous choice | Region, then Branch, then Officer |
| **Multi-select with chips** | Several values allowed | Report filters: products, statuses |
| **Date range picker** | Periods | Today, This week, This month, Last month, Custom |
| **Action menu (kebab)** | Row actions | View, Edit, Request fee, Disburse, Reverse |
| **Profile / user menu** | Account | Profile, Security, Sign out |
| **Async search select** | Large datasets, loaded from the server | Customer search by name, ID number, phone |

### 8.2 Where dropdowns are required

| Screen | Field | Type | Options |
|---|---|---|---|
| Customer registration | Gender | Native | Male, Female, Other |
| | Marital status | Native | Single, Married, Divorced, Widowed |
| | County / residence | Searchable | 47 counties |
| | Branch | Searchable | Branches user may access |
| | Loan officer | Searchable (filtered by branch) | Officers of the chosen branch |
| | Occupation / business type | Searchable | Maintained list |
| | Next of kin relationship | Native | Spouse, Parent, Sibling, Child, Friend, Other |
| Loan application | Customer | Async search | By name, ID number, phone |
| | Loan product | Searchable | Active products |
| | Term | Native | Options from the product's min/max |
| | Repayment frequency | Native (locked if product fixes it) | Daily, Weekly, Monthly |
| | Purpose | Searchable | Maintained list |
| | Guarantor relationship | Native | List |
| Approval | Decision | Native | Approve, Reject, Return for correction |
| | Rejection reason | Native + free text | Maintained list |
| Fee request | Phone number | Native | Customer's M-Pesa number, alt phone, "Other number" |
| Disbursement | Gateway | Native (Super Admin only) | FinQ, Manual (bank/cash) |
| Repayment (manual) | Payment method | Native | Cash, Bank, M-Pesa (manual) |
| | Loan | Searchable | Customer's active loans |
| Suspense allocation | Customer | Async search | By ID number or name |
| Collections | Action type | Native | Call, SMS, Visit, Promise to pay, Note |
| | Outcome | Native | Reached, No answer, Wrong number, Promise made, Refused |
| Reports | Period | Date range | Presets plus custom |
| | Region, Branch, Officer | Cascading | Limited by role scope |
| | Product, Status | Multi-select | Lists |
| | Export | Action menu | PDF, Excel, CSV |
| Users | Role | Native | All roles |
| | Branch | Searchable | Branches |
| | Reports to | Searchable | Managers |
| Settings | SMS provider, penalty type, interest method | Native | Lists |

### 8.3 Behaviour rules

1. **Phones: any dropdown with more than 4 options opens as a bottom sheet** with a
   search box at the top, large rows (48px), and a Done button for multi-select.
2. **Cascading:** child dropdown is disabled until the parent has a value; changing
   the parent clears the child. Show the count ("12 officers").
3. **Scope:** options are filtered by the server using the user's role. A Relationship
   Officer sees their own branch and name, locked and pre-filled.
4. **Defaults:** pre-select the most likely value (own branch, "This month").
5. **Search:** matches anywhere in the text, case-insensitive; for customers also
   matches ID number and phone.
6. **Empty result:** "No match. Clear search" never a blank list.
7. **Keyboard:** Arrow keys move, Enter selects, Esc closes, typing searches.
8. **Required fields** show an asterisk and a clear error under the field.
9. **Remember last used** report filters per user (store in `localStorage`, wrapped
   in try/catch).

### 8.4 Native select (styled, accessible)

```html
<label class="field">
  <span>Marital status <b aria-hidden="true">*</b></span>
  <select name="marital_status" required>
    <option value="">Select...</option>
    <option>Single</option><option>Married</option>
    <option>Divorced</option><option>Widowed</option>
  </select>
</label>
```

```css
.field{ display:block; margin-bottom:14px; }
.field>span{ display:block; font-size:12px; color:var(--muted); font-weight:600; margin-bottom:4px; }
.field select,.field input,.field textarea{
  width:100%; min-height:44px; padding:10px 12px; font:inherit; font-size:16px;
  background:var(--card); color:var(--text); border:1px solid var(--line); border-radius:12px;
}
.field select:focus,.field input:focus{ outline:2px solid var(--blue); outline-offset:1px; }
.field .err{ color:var(--bad); font-size:12px; margin-top:4px; }
```

### 8.5 Searchable select (combobox) with ARIA

```html
<div class="combo" x-data="combo(@js($options))">
  <label for="officer">Loan officer</label>
  <input id="officer" role="combobox" aria-expanded="false" aria-controls="officer-list"
         aria-autocomplete="list" x-model="q" @focus="open=true" @keydown.escape="open=false"
         @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)"
         @keydown.enter.prevent="pick()">
  <ul id="officer-list" role="listbox" x-show="open" class="combo-list">
    <template x-for="(o,i) in filtered" :key="o.id">
      <li role="option" :aria-selected="i===idx" @click="pick(i)" x-text="o.name"></li>
    </template>
    <li x-show="!filtered.length" class="muted">No match</li>
  </ul>
</div>
```

```css
.combo{ position:relative; }
.combo-list{ position:absolute; z-index:30; left:0; right:0; max-height:260px; overflow:auto;
  background:var(--card); border:1px solid var(--line); border-radius:12px; box-shadow:var(--shadow); margin:4px 0 0; padding:4px; list-style:none; }
.combo-list li{ padding:12px; border-radius:8px; cursor:pointer; }
.combo-list li[aria-selected="true"],.combo-list li:hover{ background:var(--btn); }

/* Phone: the same list becomes a bottom sheet */
@media (max-width:767px){
  .combo-list{ position:fixed; left:0; right:0; bottom:0; top:auto; max-height:70dvh;
    border-radius:20px 20px 0 0; padding:8px 8px calc(8px + env(safe-area-inset-bottom)); }
}
```

### 8.6 Cascading select (Region, Branch, Officer)

```js
async function loadChildren(url, parentId, childSelect){
  childSelect.disabled = true; childSelect.innerHTML = '<option>Loading...</option>';
  const res = await fetch(`${url}?parent=${parentId}`, { headers:{ 'Accept':'application/json' } });
  const rows = await res.json();               // server filters by the user's scope
  childSelect.innerHTML = '<option value="">Select...</option>' +
    rows.map(r => `<option value="${r.id}">${r.name}</option>`).join('');
  childSelect.disabled = false;
}
region.onchange = () => { branch.value=''; officer.value=''; officer.disabled=true; loadChildren('/api/branches', region.value, branch); };
branch.onchange = () => { officer.value=''; loadChildren('/api/officers', branch.value, officer); };
```

### 8.7 Period (date range) dropdown

Presets: Today, Yesterday, This week, Last week, This month, Last month, This quarter,
This year, Custom. Custom shows two date inputs. Applied range is always shown as text
beside the report title ("1 Nov to 28 Nov 2026").

### 8.8 Row action menu

```
[ ... ]  ->  View
             Edit
             Request processing fee
             Disburse               (only if permitted and status = fee_paid)
             Reverse                (requests approval)
```

Phone: a bottom sheet with large rows. Items the user lacks permission for are
**not shown** (not just disabled). Dangerous items are red and open a confirmation.

---

## 9. Page specifications

Every page lists: purpose, layout, components, dropdowns, role differences.

### 9.1 Login

- Centered card, logo, email or phone, password, "Sign in".
- 2FA step: 6-digit code input, auto-advance, "Resend" cooldown.
- Forced password change on first login.
- Error text is generic ("Details not correct") to avoid revealing accounts.
- Lockout message shows when the account is locked and for how long.
- Phone: card fills the screen width with 16px margins; keyboard-safe.

### 9.2 Dashboards (CEO, Regional Manager, Relationship Officer)

See [Section 12](#12-dashboards).

### 9.3 Customers

| Part | Spec |
|---|---|
| Header | Title, count, "Add customer" button |
| Search | By name, ID number, phone, customer number |
| Filters (dropdowns) | Branch, Officer, Status, Has active loan |
| List | Phone: cards (name, phone masked, status chip, balance). Desktop: table |
| Row actions | View, Edit, New loan, Send SMS, Blacklist (permission) |
| Pagination | 20 per page, "Load more" on phone |

### 9.4 Customer registration (multi-step)

Steps: 1 Personal, 2 Contact and residence, 3 Next of kin and referees, 4 Documents,
5 Review and submit.

- Phone: one step per screen with sticky "Back / Next" bar.
- Desktop: two columns with a live summary panel on the right.
- ID number: unique check on blur ("Already registered to Jane W.").
- Phone number: normalise to `2547XXXXXXXX`.
- Document upload: camera or gallery on phone, drag and drop on desktop; preview,
  retake, size limit message.
- After saving, show a card: **"Paybill 123456, account number = ID number"** with a
  button to send this by SMS.

### 9.5 Customer profile

Header (name, status chip, phone with call button), summary tiles (active loan balance,
arrears, next due), tabs: Overview, Loans, Payments, Documents, Guarantors, Follow-ups,
Statement. Tabs scroll horizontally on phone. Statement exports PDF.

### 9.6 Loan application (wizard)

1. Customer (async search dropdown) and product (searchable).
2. Amount and term (slider plus numeric input; limits from the product).
3. **Live schedule preview:** installment amount, total interest, fee, total payable,
   and a collapsible schedule table.
4. Guarantors and collateral.
5. Review and submit.

Validation messages come from eligibility rules (e.g. "Customer has an active loan in
arrears").

### 9.7 Approvals

- Queue sorted oldest first with an age chip (red after 24h).
- Detail: applicant summary, repayment history, affordability, schedule, notes.
- Actions: Approve, Reject (reason dropdown required), Return for correction.
- Amount above the user's limit shows "Escalates to Branch Manager" instead of Approve.
- Maker-checker: the creator sees "You created this loan; another person must approve."

### 9.8 Processing fee (STK Push)

- Button "Request fee" shows amount and confirms the phone number (dropdown of numbers).
- After sending: live status card "Waiting for customer to enter PIN" with countdown,
  then success (receipt number), failed (reason, Retry), or expired.
- Updates by polling every 3s for 90s, then falls back to "We will update this
  automatically".

### 9.9 Disbursement

- List of loans in `fee_paid`.
- Detail: customer, amount, phone, fee receipt, who approved.
- **Confirm dialog:** shows customer, phone (masked with last 3 digits), amount, and a
  password or 2FA prompt. Button disabled after click.
- Status timeline: Fee paid, Sent to FinQ, Confirmed, Active. If unknown: "Checking
  with provider. Do not retry."

### 9.10 Repayments

- Feed of incoming payments (receipt, customer, amount, source, status).
- Filters: Period, Source, Branch, Status.
- Receipt view (PDF, share by SMS or WhatsApp).
- Manual posting form (permission): customer, loan, method (dropdown), amount, reference.

### 9.11 Suspense (unmatched payments)

Table or cards: receipt, account entered, amount, age. Row action "Allocate" opens
async customer search, shows the customer's loans, asks for a reason, and requires
approval above a set amount.

### 9.12 Collections

- Overdue list with filters (DPD bucket, officer, branch, amount).
- Row: call button (`tel:`), SMS button, "Log action" sheet (action type and outcome
  dropdowns, promise date and amount).
- Promises-to-pay due today are pinned at the top.

### 9.13 Reports

See [Section 13](#13-reports-ui).

### 9.14 Accounting

Chart of accounts (tree), journal entries (read-only list), trial balance, income
statement, balance sheet. Desktop first; phone shows summary cards and exports.

### 9.15 Users and roles

- User list with role chip, branch, status; actions: Edit, Reset password, Force
  logout, Deactivate.
- Role editor: permission matrix grouped by module with "select all" per module
  (expandable accordions on phone).
- Approval limits form.

### 9.16 Settings

Tabs: Company, Branches, Loan products, Fees and penalties, SMS templates, Payment
gateways (Super Admin only, secrets masked), Approval limits, Holidays.

### 9.17 Audit log

Filters (user, module, action, date range), table with before/after diff drawer.
Read-only, export logged.

### 9.18 Notifications

Bell opens a dropdown (phone: full-screen list). Types: approvals pending, payment
failed, float low, promise due, new suspense item. Tap goes to the related record.

---

## 10. Forms

| Rule | Detail |
|---|---|
| Layout | Labels above inputs, single column on phone, two on desktop |
| Required | Asterisk and `aria-required` |
| Validation | On blur and on submit; errors under the field in red with text |
| Server errors | Mapped to fields; summary at top for long forms |
| Autosave | Long forms (registration, application) save drafts every 20 seconds |
| Unsaved changes | Warn before leaving |
| Submit buttons | Disable and show spinner while sending |
| Keyboard | Correct `inputmode` per field |

### Input details

| Field | Input rule |
|---|---|
| Phone | `inputmode="tel"`, accept `07XX`, `01XX`, `+254`, store `2547XXXXXXXX` |
| National ID | `inputmode="numeric"`, 7 to 8 digits, unique check |
| Amount | `inputmode="decimal"`, thousands separators as you type, KES prefix, min/max from product |
| Date | Native date picker on phone, custom on desktop |
| Email | `type="email"` |
| Password | Show/hide toggle, strength hint |
| OTP | 6 boxes, `autocomplete="one-time-code"` |

---

## 11. Tables and lists

### 11.1 Pattern: table on desktop, cards on phone

```html
<table class="rtable">
  <thead><tr><th>Customer</th><th>Loan</th><th>Balance</th><th>Status</th></tr></thead>
  <tbody>
    <tr><td data-label="Customer">Grace Njeri</td><td data-label="Loan">LN-0452</td>
        <td data-label="Balance">KES 12,400</td><td data-label="Status"><span class="chip g">Current</span></td></tr>
  </tbody>
</table>
```

```css
.rtable{ width:100%; border-collapse:collapse; }
.rtable th,.rtable td{ padding:10px 8px; border-bottom:1px solid var(--line); text-align:left; }
@media (max-width:767px){
  .rtable thead{ display:none; }
  .rtable tr{ display:block; background:var(--card); border:1px solid var(--line);
              border-radius:14px; padding:10px 12px; margin-bottom:10px; }
  .rtable td{ display:flex; justify-content:space-between; gap:12px; border:0; padding:6px 0; }
  .rtable td::before{ content:attr(data-label); color:var(--muted); font-size:12px; font-weight:600; }
}
```

### 11.2 Rules

- Sticky header row on desktop.
- Right-align numbers; left-align text.
- Sorting by clicking a header (desktop) or a "Sort" dropdown (phone).
- Server-side pagination; show "Showing 1 to 20 of 1,284".
- Row click opens details; row actions in a kebab menu.
- Column chooser (dropdown with checkboxes) on wide tables.
- Export button respects current filters and is logged.

---

## 12. Dashboards

All three share the same building blocks; only scope and data differ.

### 12.1 Section order (top to bottom)

1. Quick actions (horizontal pills, role-specific)
2. Portfolio tiles: Outstanding loan balance, Performing loan balance, Total customers
3. Collection rate card: CR today, Prepayment, CR MTD (progress bars, 95% target mark)
4. Risk tiles: MTD arrears, Dues today, NPL (amounts)
5. PAR doughnut (alone in its own card)
6. Disbursed vs collected trend (6 months)
7. Action centre (counts needing attention)
8. Role list: Regions (CEO), Branches (Regional Manager), Today's tasks (Officer)

### 12.2 Responsive layout

| Screen | Arrangement |
|---|---|
| Phone | One column in the order above |
| Tablet | Tiles 2 per row; CR card and PAR doughnut side by side |
| Desktop | Row 1: 3 portfolio tiles; Row 2: CR (1/3), PAR doughnut (1/3), risk tiles stacked (1/3); Row 3: trend (2/3) and action centre (1/3); Row 4: role list full width |

### 12.3 Scope and filters

| Role | Scope | Dropdown filters |
|---|---|---|
| CEO | All regions | Period, Region |
| Regional Manager | Own region | Period, Branch |
| Relationship Officer | Own portfolio | Period only |

The scope label is always visible ("Regional Manager, Nairobi").

### 12.4 Definitions (shown in an info tooltip on each metric)

| Metric | Definition |
|---|---|
| Outstanding loan balance | Principal and interest not yet paid on active loans |
| Performing loan balance | Outstanding balance of loans with no overdue installments |
| CR today | Collected today / due today |
| Prepayment | Payments received ahead of their due date |
| CR MTD | Collected this month / due this month |
| MTD arrears | Overdue amount accumulated this month |
| Dues today | Installments falling due today |
| PAR 1 / PAR 30 | Outstanding balance with any / 30+ days overdue, divided by outstanding portfolio |
| NPL | Loans more than 90 days past due |

Confirm these with the business before launch (also listed in `complete.md`).

### 12.5 Auto refresh

Refresh button in the top bar plus a quiet auto-refresh every 5 minutes. Show
"Updated 12:37" under the title. Pull-to-refresh on phone.

### 12.6 Extra dashboards (later phases)

| Role | Extra |
|---|---|
| Finance | Float and wallet balances, pending disbursements, suspense, reconciliation status |
| Collections | Promises due, calls made today, recovered amount |
| Branch Manager | Officer ranking, approvals pending, branch targets |
| Auditor | Exceptions, exports, reversals, failed logins |

---

## 13. Reports UI

### 13.1 Reports centre

- Grouped list: Collections, Lending, Risk, Finance, Customers, Security.
- Locked reports (no permission) are visible but greyed with a short explanation.
- Search box and a Category dropdown on phone.

### 13.2 Report view

| Part | Spec |
|---|---|
| Header | Report name, scope label, last generated time |
| Filters | Period (date range dropdown), Region, Branch, Officer cascade, extra filters per report (multi-select) |
| Filter bar | Phone: "Filters" button opens a bottom sheet with Apply and Reset. Desktop: inline |
| Summary | 3 key figures above the table |
| Table | Responsive table (Section 11) |
| Export | Action menu: PDF, Excel, CSV; large exports queue and notify |
| Audit | Every export is logged (who, what, filters) |

### 13.3 Printing

Print stylesheet: hide navigation and buttons, black text on white, repeat table
headers per page, include company name, report name, period, user and timestamp in the
footer. Statements are A4 PDFs.

```css
@media print{
  .sidebar,.topbar,.bottom-nav,.btn,.filters{ display:none !important; }
  body{ background:#fff; color:#000; }
  thead{ display:table-header-group; } tr{ page-break-inside:avoid; }
}
```

---

## 14. Permissions in the UI

1. Menu, buttons and tabs are rendered only if the user has the permission.
2. Use a single helper in templates: `@can('loans.approve') ... @endcan`.
3. Branch-limited roles have pre-filled, locked branch filters.
4. Masking: phone `0712***678`, ID `1234****`. "Reveal" needs permission and is logged.
5. A page the user may not open shows a friendly "No access" screen with a link home.
6. Hiding is only convenience. **Every action is checked again on the server.**
7. Session timeout warning at 14 minutes ("You will be signed out in 60 seconds",
   Stay signed in button).

---

## 15. Light and dark theme

- Default: light. Offer a toggle (visible in the top bar on desktop, in the profile
  menu on phone). Also offer "Match device".
- Store the choice per user (and in `localStorage` for the login page).
- Every colour comes from tokens, so no hard-coded colours in components.
- Check contrast in both themes: body text at least 4.5:1, large text 3:1.

```js
const root = document.documentElement;
function setTheme(t){                      // 'light' | 'dark' | 'auto'
  const v = t === 'auto'
    ? (matchMedia('(prefers-color-scheme:dark)').matches ? 'dark' : 'light') : t;
  root.dataset.theme = v;
  try { localStorage.setItem('theme', t); } catch(e) {}
}
setTheme((() => { try { return localStorage.getItem('theme') || 'light'; } catch(e){ return 'light'; } })());
```

Avoid a flash of the wrong theme by running this inline in `<head>` before CSS loads.

---

## 16. Accessibility

| Area | Requirement |
|---|---|
| Keyboard | Everything reachable and operable; visible focus ring; logical tab order |
| Screen readers | Landmarks (`header`, `nav`, `main`), labels on every input, `aria-live` for toasts and payment status |
| Charts | Doughnut and bar charts have `role="img"` and a text summary or data table |
| Colour | Status never relies on colour alone (chip text, icons) |
| Touch | 44 x 44 px minimum targets, 8px spacing |
| Motion | Respect `prefers-reduced-motion` |
| Zoom | Layout works at 200% zoom and with larger system fonts |
| Language | `lang="en"`; plan for Swahili strings (all text through translation files) |
| Forms | Errors announced, focus moved to first error on submit |
| Dialogs | Focus trapped inside, Esc closes, focus returns to trigger |

---

## 17. Performance

- Target: first content under 2s on a mid-range phone over 4G; interaction under 100ms.
- Ship less: tree-shake icons, purge unused CSS, lazy-load charts and report pages.
- Fonts: preconnect, `font-display:swap`, subset Latin; only the weights used.
- Images: compress uploads client-side (max 1600px, JPEG 80%) before sending KYC photos.
- Lists: server pagination; never load all customers or loans.
- Cache dashboard numbers for 60 seconds on the server; show "Updated" time.
- Skeletons instead of spinners to improve perceived speed.
- PWA (recommended for officers): installable, caches the app shell, offline view of
  recently opened customers, **no money actions offline**.

---

## 18. Folder structure

```
resources/
├── css/
│   ├── tokens.css              # Section 3
│   ├── base.css                # reset, typography, layout helpers
│   ├── components/
│   │   ├── button.css  tile.css  progress.css  chip.css  card.css
│   │   ├── field.css   combo.css  table.css  sheet.css  toast.css  tabs.css
│   └── print.css
├── js/
│   ├── app.js                  # Alpine, Lucide init, theme
│   ├── components/
│   │   ├── combo.js  cascade.js  daterange.js  sheet.js  stk-status.js  doughnut.js
│   └── lib/ fetch.js  money.js  phone.js
└── views/
    ├── layouts/ app.blade.php  guest.blade.php
    ├── components/            # Blade components
    │   ├── kpi-tile  progress-bar  par-doughnut  status-chip  select  combo  daterange
    │   ├── data-table  row-menu  empty-state  skeleton  confirm-sheet
    ├── auth/  dashboard/  customers/  loans/  approvals/  fees/
    ├── disbursements/  repayments/  suspense/  collections/
    ├── reports/  accounting/  users/  settings/  audit/
public/
├── manifest.webmanifest        # PWA
└── icons/
```

---

## 19. Device and browser test matrix

| Category | Test targets |
|---|---|
| Small phone | 320 x 568 (iPhone SE 1st gen), 360 x 640 (low-end Android) |
| Common phones | 375 x 812 (iPhone), 390 x 844, 412 x 915 (Pixel, Samsung) |
| Large phones | 430 x 932 |
| Tablets | 768 x 1024 (iPad), 820 x 1180, 1024 x 1366 (landscape) |
| Laptops | 1280 x 720, 1366 x 768, 1440 x 900 |
| Desktops | 1920 x 1080, 2560 x 1440 |
| Browsers | Chrome (latest 2), Safari iOS (latest 2), Samsung Internet, Firefox, Edge |
| Conditions | Light and dark theme, portrait and landscape, 200% zoom, slow 3G, offline |
| Input | Touch, mouse, keyboard only, screen reader (TalkBack, VoiceOver) |

Use browser DevTools device mode daily, plus **real devices weekly** (at least one
low-end Android). Automate with Playwright screenshots at 360, 768 and 1280.

---

## 20. Definition of done and checklist

### Every screen

- [ ] Works at 320px, 768px, 1280px, 1920px with no sideways page scroll
- [ ] Light and dark theme both look correct
- [ ] Dropdowns follow Section 8 (bottom sheet on phone, searchable where needed)
- [ ] Loading, empty, error and offline states exist
- [ ] Buttons that move money disable after one click
- [ ] Permissions hide what the user cannot do; server checks too
- [ ] Phone numbers and IDs masked where required
- [ ] Keyboard and screen reader pass
- [ ] Touch targets at least 44px
- [ ] Numbers formatted with separators, KES shown once in label
- [ ] No hard-coded colours (tokens only)
- [ ] Text strings go through translation files
- [ ] Lighthouse mobile: Performance 85+, Accessibility 95+
- [ ] Reviewed by a designer on a real phone

### Release

- [ ] Brand name, logo and colours replaced
- [ ] Favicon and PWA icons added
- [ ] Print styles tested for statements and reports
- [ ] Session timeout warning works
- [ ] Error pages (403, 404, 419, 500, maintenance) styled
- [ ] Browser support matrix signed off by QA

---

### Quick start for a new developer

1. Read Sections 1 to 5 (30 minutes).
2. Open the dashboard previews on your phone and on a laptop.
3. Build the shell (Section 6), tokens (Section 3) and four components: KPI tile,
   progress bar, select/combobox, responsive table.
4. Build pages in this order: Login, Dashboard, Customers, Registration, Loan
   application, Approvals, Fee request, Disbursement, Repayments, Reports.
5. Check every screen against Section 20 before opening a pull request.