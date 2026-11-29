# Villa Fabulosa Pinterest tracker

Native Google Sheet: https://docs.google.com/spreadsheets/d/14MKMtjdMdPHqVvackdM6Gcn34C0YWOY4fBVUTh9VtTE/edit

Companion rules and posting log (native Google Doc): https://docs.google.com/document/d/1B-CN1gnRRRtuwjpHpgpw_hlzG7vL3c6LucCg4sGoaUU

> **Synced in place to the 13 November 2026 checkpoint (Asia/Karachi).** The Sheet now shows **48 published, 10 future Scheduled and 17 Prepared**, with 45 historical saved schedules, matching [setup-2026-11-13.json](setup-2026-11-13.json) and the batches through [batch-2026-11-13.json](batch-2026-11-13.json). Same file and link; see [setup-cloud-sync-2026-11-13.json](setup-cloud-sync-2026-11-13.json).

- Created: 2026-10-19 (Asia/Karachi).
- Last updated: 2026-11-13 (Asia/Karachi).
- Location: My Drive / ChatGPT.
- Spreadsheet ID: `14MKMtjdMdPHqVvackdM6Gcn34C0YWOY4fBVUTh9VtTE`.
- Current permissions readback: owner user plus `anyone / reader`. This authoring work made no sharing changes; the existing permission state was preserved. The companion Doc remains owner-only.
- Last verified cloud state (2026-11-13): **48 published, 10 future Scheduled (035, 022, 037, 026, 060, 063, 029, 047, 058, 044; 13–16 November) and 17 Prepared**, with 45 historical saved schedules. Next backlog ID **074**, planned **2026-11-17T10:00:00+05:00** (no rebase was needed on 13 November). Next unused creative ID **076**. See [setup-cloud-sync-2026-11-13.json](setup-cloud-sync-2026-11-13.json).
- Previous verified cloud state (2026-11-12): **45 published, 10 future Scheduled (056–029, 12–15 November) and 20 Prepared**, with 42 historical saved schedules. Next backlog ID then **047**. See [setup-cloud-sync-2026-11-12.json](setup-cloud-sync-2026-11-12.json).
- Older verified cloud state (2026-11-08): **35 published, 10 future Scheduled (067–072, 8–11 November) and 30 Prepared**, with 32 historical saved schedules. Next backlog ID then **056**. See [setup-cloud-sync-2026-11-08.json](setup-cloud-sync-2026-11-08.json).
- Earlier verified cloud state (2026-10-28): **15 published, 10 future Scheduled and 50 Prepared**. The original remaining-62 calendar has twelve historical saved schedules: 014 and 064 auto-published on 2026-10-28 and were publicly reconciled; ten remain future Scheduled. Domain claim, five public boards and thirteen URL-preserving moves are verified. Next backlog ID **057**, planned **2026-11-01T10:00:00+05:00**. Next unused creative ID **076**. See [setup-cloud-sync-2026-10-28.json](setup-cloud-sync-2026-10-28.json).

## Tabs

- `Pins` (sheetId 1772117377), `A1:V49`: 48 public records. The older thirteen retain original copy, URLs, posted dates, prior full-verification dates and analytics; only board and dated move notes changed. Rows 15–16 append 014 and 064 from the actual 2026-10-28 public readbacks; rows 17–36 append the twenty Pins reconciled on 2026-11-03 and 2026-11-08, rows 37–46 the ten reconciled on 2026-11-12, and rows 47–49 the three reconciled on 2026-11-13 (posted date = native scheduled date; badge Not observed at the dated check).
- `Performance` (sheetId 173001004), `A1:J49`: 48 public records; every unmeasured date/metric remains blank. All earlier rows are unchanged.
- `Prepared Queue` (sheetId 1436571161), `A1:Z65`: original 64 asset records, now 37 Published, ten Scheduled and 17 Prepared. Preparation dates, PNG paths, prompts, reviews, copy and factual notes remain. Future scheduled/prepared public fields stay blank.
- `Boards` (sheetId 1304598349), `A1:L6`: five exact public board URLs, saved descriptions, verification dates, fifteen-Pin targets and separate public/future/backlog counts (13 November: 9/2/4, 9/3/3, 10/2/3, 11/1/3, 9/2/4).
- `Schedule` (sheetId 1904913508), `A1:AB63`: the original remaining-62 calendar, now 35 Published, ten Scheduled and 17 Planned. D:E hold the current rebased planned instants; AA:AB (added 2026-11-08) keep the pre-rebase originals. Planned local/UTC slots are separate from saved schedule times, IDs, owner-only historical previews and actual public URLs/dates. Future schedule verification exposes title, full description, UTM, board, date and time; alt/manual AI/person/Ad-only remain pre-submission-only checks.

## Verification

### 2026-11-13 checkpoint sync

Only six records changed state (056, 024, 061 to Published; 047, 058, 044 to Scheduled). Before writing, Boards, the Prepared Queue status column, Schedule A:C and every full row about to change were read back and matched the 12 November post-sync state, so no outside edits were present. Full-tab reads timed out repeatedly on the connector this session, so unaffected detail rows were not re-read in full. One typed batch of 49 requests appended Pins/Performance rows 47–49 (formatted from row 46, typed text/date values with link metadata, no formulas), rewrote Prepared Queue B and T:Y and Schedule C, G:K, Q:V and Z for the six Pins, and set the Boards counts. AA:AB originals were read back unchanged and not rewritten. Targeted post-write readback compared **394 cells with 0 mismatches** (Pins A46:V50, Performance A46:J50, Prepared Queue B1:B65 and T46:X51, Schedule C1:C63, F44:V46 and T34:AB36, Boards A1:J6); status counts read back as Prepared Queue 37/10/17 and Schedule 35/10/17. Drive permissions still show owner plus `anyone / reader`; no sharing changed. See [setup-cloud-sync-2026-11-13.json](setup-cloud-sync-2026-11-13.json).

### 2026-11-12 checkpoint sync

Pins, Prepared Queue and Schedule values were identical to the 8 November post-sync readback, and Performance/Boards matched its counts, so no outside edits were present. The same diff method wrote only changed cells: ten new Pins/Performance rows (37–46, formatted from row 36, copy looked up from Prepared Queue then frozen to plain values), 100 Prepared Queue cells and 230 Schedule cells across exactly the 40 affected Pins, and the Boards counts. AA:AB pre-rebase originals were checked unchanged and not rewritten. Readback compared **4,466 cells with 0 mismatches**, including all 792 cells of Pins rows 1–36. Status counts read back as Prepared Queue 34/10/20 and Schedule 32/10/20. Drive permissions still show owner plus `anyone / reader`; no sharing changed. See [setup-cloud-sync-2026-11-12.json](setup-cloud-sync-2026-11-12.json).

### 2026-11-08 checkpoint sync

Synced in place with the Google Sheets editor connector after confirming the tabs, filters and values still matched the 28 October receipt. Every target cell was derived from the local plan, batch records and per-Pin metadata and diffed against the live values; only changed cells were written. Schedule and Boards text values, including dates and 19-digit schedule IDs, were written as typed strings. Pins/Performance dates were written as native `dd mmm yyyy` serials, and public Pin/UTM links carry explicit link metadata. The twenty new Pins rows copy row 16's formatting and 220 px height. Their copy columns were looked up from the identical Prepared Queue text (pre-verified equal to the batch records) and then frozen to plain values; no formulas remain.

The full readback compared **3,894 cells with 0 mismatches**. In Schedule and Prepared Queue, **2,748 cells were preserved and 704 changed**. Status counts read back as Prepared Queue 24/10/30 and Schedule 22/10/30; Pins and Performance hold 35 records each, with measurements blank. Filters now cover `Pins!A1:V36`, `Performance!A1:J36` and `Schedule!A1:AB63`. Final Drive permission readback shows owner plus `anyone / reader`, unchanged. No Google-rendered page-fit claim is made. See [setup-cloud-sync-2026-11-08.json](setup-cloud-sync-2026-11-08.json).

### 2026-10-28 setup and rolling-schedule sync

Bounded native CellData readback matched all **3,912 cells** in the five final populated rectangles. Of the previous 2,138 cells, **1,964 were preserved exactly** and **174 changed** for actual board, state and dated notes/publication fields. The original thirteen Performance rows were preserved, and all measurement fields remain blank. Exactly two new public rows were added; scheduled preview URLs were never placed in public-link columns.

Both new tabs use the existing Arial/light-gray-header style, wrapped text, frozen headers/ID columns, bounded filters and sized populated columns/rows. Native formatting metadata confirms header/body wrapping and frozen settings. Google-rendered visual verification was unavailable; no rendered page-fit claim is made. Sharing readback remains owner plus anyone/reader; no permissions were changed.

The companion Doc was updated and verified in place. Full evidence and verification limitations are in [setup-cloud-sync-2026-10-28.json](setup-cloud-sync-2026-10-28.json). Older receipts below describe their historical publication batches.

### 2026-10-27 publication receipt

- On 2026-10-27, all **64 appended cells** in `Pins!A13:V14` and `Performance!A13:J14`, plus **52 updated cells** in `Prepared Queue!A2:Z3`, exactly matched [batch-2026-10-27.json](batch-2026-10-27.json). The **2,022 other cells** were preserved, including the entire older eleven-Pin register/analytics area, queue header and all other 62 queue records. Final populated rectangles total **2,138 cells**.
- The two saved captions include all three hashtags. Pin 013's first sentence ends with the corrected full stop. Exact title, caption, UTM, alt text, board, manual AI Off and Ad-only Off were verified after full Pinterest reloads; both public images matched the uploaded original PNGs and both automatic AI badges were present. No native topic selector was offered, so no related topics were selected.
- Both new records have native posting and verification dates **27 Oct 2026**, formatted `dd mmm yyyy`; their preparation date stays **26 Oct 2026**. All ten hyperlink cells in the written blocks were verified, including the two newly saved public links in the queue. No measurement dates, analytics or outcomes were filled.
- Native response confirms filters through `Pins!A1:V14`, `Performance!A1:J14` and `Prepared Queue!A1:Z65`. Peer formatting, date formats, existing widths and frozen panes were preserved; new public links have explicit link metadata. A rendered Google Sheet view was unavailable, so visual validation used native cell metadata without claiming rendered fit.
- Final 2026-10-27 permissions remain Sheet owner plus `anyone / reader`, companion Doc owner only. No sharing action was performed.

### 2026-10-26 preparation receipt

- The 2026-10-26 connector readback exactly matched all **1,690 cells** in `Prepared Queue!A1:Z65` to the final manifest, including 64 complete captions and UTF-8 alt text. All **384 existing cells** in `Pins!A1:V12` and `Performance!A1:J12` retained identical values, formats, hyperlinks, validation and chip state.
- All 64 prepared UTM hyperlinks were checked through native hyperlink metadata. Their public Pin links and posted dates are blank; saved manual AI and public AI badge fields are blank. Requested manual AI is recorded separately as `Off`. No performance data or live verification was invented.
- Preparation dates are native **26 Oct 2026** values formatted `dd mmm yyyy`. All 64 prepared creatives are **1024 × 1536**, with complete source, prompt, review and metadata paths. Status is `Prepared`, with owner review and future posting explicitly pending. Next prepared Pin to publish: **012**; next unused creative ID: **076**.
- Native formatting readback confirms light gray bold headers, white body cells, wrapped/top-aligned text, native dates, and explicit UTM links. The first row and ID column are frozen; the filter covers `Prepared Queue!A1:Z65`. Practical widths and row heights were applied only to the new tab. No Google-rendered or exported-artifact visual pass was available; cell fit remains unverified beyond the native formatting checks.
- Final 2026-10-26 Drive readback confirms unchanged permissions: Sheet owner plus `anyone / reader`, companion Doc owner only. No permission mutation was performed.

### Published batch receipts

- The 2026-10-25 append read back all **384 cells** in the populated rectangles. All **128 new cells** in `Pins!A9:V12` and `Performance!A9:J12` exactly matched the authoritative verified batch. All **256 previous cells**, including values, formats, hyperlinks, validation and chip state, were unchanged.
- Pins 008–011 have native posting and verification dates of **25 Oct 2026**, formatted `dd mmm yyyy`. Status is `Published`; manual AI is `Off`; public AI badge is `Present`. Exact saved alt text, board and Ad-only Off were verified after full Pinterest reloads, in addition to title, caption and destination.
- The regular organic builder and Edit Pin exposed no native topic selector for 008–011; no related topics were selected. Their three typed description hashtags were saved and verified. This limitation is recorded separately from older creation-time topic selections.
- Pin 009 records the factual headline **Luxury Bedrooms & High-End Amenities** and the published asset **docs/pinterest/samples/pin-009-v2.png**. The original pin-009.png was superseded before publication. All four new assets are 1024 × 1536, with source-photo and prompt details preserved in their Pin files.
- All **12 new hyperlink cells** were read back through the native `hyperlink` property with their exact public Pin or website destination. The existing 21 linked cells were preserved, for 33 linked cells across both tabs.
- Native update response confirms filters now cover `Pins!A1:V12` and `Performance!A1:J12`. Frozen header/ID/link panes and column widths were preserved. New rows copy the existing peer's white body, black text, wrap/top alignment, date/number formats and link style; only the four added rows' heights were set.
- Final Drive permission readback on 2026-10-25 remains owner plus `anyone / reader` for the Sheet and owner-only for the Doc. No sharing action was performed.

### Previous verification receipts

- Connector metadata confirms a native Google Sheets spreadsheet, both exact tab titles/IDs, `Asia/Karachi` timezone and `en_GB` locale.
- The 2026-10-20 append read back all 256 cells in the populated rectangles: 96 new cells exactly matched Pins 005–007 and their performance rows; the original 160 header/four-pin cells retained their values, formatting, hyperlinks, validation and chip state unchanged. Full captions and alt text are retained without truncation.
- On 2026-10-20, all seven publication statuses were `Published`. Last-verified dates were 19 Oct 2026 for 001–004 and 20 Oct 2026 for 005–007. Those notes identify the fields checked then: title, full hashtag caption, UTM destination and manual AI disclosure. Alt text for 005–007 was checked before publication only; it is not presented as a later saved-field readback.
- Native topic selectors were unavailable in Edit Pin for later readback. Creation-time selections are recorded separately: 004 `Family Vacations For Adults`, 005 `Luxury Vacation`, 006 `Family Vacations For Adults`, and 007 `SPA Vacation`. Pins 001–003 record the edit-form limitation.
- Posted dates are native date values formatted `dd mmm yyyy`: pin 001 on 18 Oct 2026, pins 002–004 on 19 Oct 2026, and pins 005–007 on 20 Oct 2026.
- Light gray headers, white body cells, black text, wrapped and top-aligned body text, frozen header plus ID/link columns, filters, practical column widths, and row heights were applied. Formatting was read back through native cell metadata.
- The nine new pin/website hyperlinks were explicitly linked and checked via the native `hyperlink` property. The existing twelve links were preserved, for twenty-one linked cells across both tabs.
- The native update response confirmed filters cover `Pins!A1:V8` and `Performance!A1:J8`; frozen panes, column widths and the original four rows were preserved. New row formatting follows the existing peer row.
- Native browser visual verification of the Sheet was unavailable to the authoring agent. The best-effort visual pass used native cell formatting metadata: consistent light gray headers and white body, wrap/top alignment, native date formats, explicit link metadata, frozen panes, filters, widths and row heights. Pinterest live-field verification was performed separately in the authenticated isolated session.

## Updating

Use the dated publication batches through `batch-2026-10-27.json` and verified Pinterest readback as the live source of truth. Use `prepared/manifest.json` and each `prepared/pin-NNN/metadata.json` for archive/queue state. Prepared captions are not proof that a Pin exists or an edit has saved. Next prepared Pin to publish is 014; all IDs through 075 are allocated, so the next unused creative ID is 076.

After a later authorized publication and full reload check, add the verified live record to `Pins` and its analytics placeholder to `Performance`, update that queue record's status/public URL/posted date, and preserve the exact submitted copy and verification scope. Do not mark a prepared record published from local file checks alone. Hashtags and native topic selections remain separate fields; leave unmeasured metrics blank.

Append each new pin to `Pins`, preserving its exact saved title, full caption, link, posted date and creative details. Extend the table filter when adding rows. Add a row to `Performance` for each pin and measurement date; enter only observed analytics and attributed outcomes, leaving unmeasured values blank.
