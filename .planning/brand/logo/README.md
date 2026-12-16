# LocalNodes logo files

**Chosen by Tom, 2026-11-06** (board 10, card 1, on the brand canvas https://claude.ai/artifact/Dp55PsyEoWuYtJtaicASFb; record: `.planning/workstreams/v4/phases/22.1-localnodes-brand-design-system/22.1-BOARD10-ANSWERS.md`).

Tom chose direction B, the node mark ("three members joined around something they hold in common"), with "Nodes" set in the brand colour. The name stays "LocalNodes", one word. So the approved lock-up combines two things drawn on board 1 ("Brand board"):
- the node mark from direction B, and
- the two-tone wordmark from direction A ("Local" in `#343434`, "Nodes" in the brand primary).

Colours follow the teal palette (Tom, 2026-11-12, replacing palette B's `#176c93` of 2026-11-06): primary `#0f766e`, highlight `#ffc142` (the decorative centre dot).

| File | What | Use |
|------|------|-----|
| `localnodes-lockup.svg` | Node mark + wordmark, full colour | Light backgrounds: white, `#f3f3f3`, the tint |
| `localnodes-lockup-reversed.svg` | White mark, white "Local", "Nodes" in `#5eead4` | The landing page's dark band `#09090b` (13.45:1 for `#5eead4`, 19.90:1 for white) |
| `localnodes-mark.svg` | Node mark alone | Favicon, the small mark in the community-site footer, under 120px |

Contrast (WCAG 2.2, measured 2026-11-12 with `scripts/tokens/lib/contrast.mjs`): "Nodes" `#0f766e` on white 5.47:1, on `#f3f3f3` 4.93:1; mark `#0f766e` on white 5.47:1 (3:1 needed); wordmark `#343434` on white 12.45:1.

These are source files, drawn from the canvas SVG, with text set in Montserrat (not outlined). 22.1-07 makes the shipped assets: it outlines or embeds the text, strips anything but shapes (T-22.1-06), and renders PNGs for places that don't render SVG. Per card 5, emails carry no images, so no email PNG is needed unless that changes.
