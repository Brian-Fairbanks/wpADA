# Pflugerville Fire Website — 2027 Revision

This project rebuilds the Pflugerville Fire website as a WordPress block theme, with ADA compliance as the first priority. We’ll start from a minimal site and rebuild the rest one page at a time. The technical accessibility target is WCAG 2.1 Level AA. [W3C accessibility guidelines](https://www.w3.org/TR/WCAG21/) · [U.S. Department of Justice web accessibility guidance](https://www.ada.gov/resources/web-rule-first-steps/)

## Phase 1 — Build the foundation

The first phase covers four pieces of the site.

- **Header** — Identify the site and provide a skip link to the main content.
- **Footer** — Keep essential links easy to find and use.
- **Index** — Give the main content a clear heading structure and a main landmark.
- **Navigation bar** — Make links and menu controls usable with a keyboard and screen reader, including when the menu collapses on smaller screens.

The rendered index page, including the header, footer, and navigation, must meet all applicable WCAG 2.1 Level A and AA criteria before work begins on the remaining sections. Use automated checks alongside manual testing for keyboard access, visible focus, screen reader use, color contrast, and layout at increased zoom and narrow widths.

## Phase 2 — Rebuild page by page

Reuse the verified foundation as each section is rewritten. Review each page’s content and any forms, images, media, or documents it includes. Verify the complete page against the same accessibility criteria before publishing it.

## Deployment with cPanel

Bump the theme version in `style.css` when adding or renaming patterns so WordPress refreshes its pattern list. [WordPress pattern cache](https://developer.wordpress.org/reference/classes/wp_theme/get_pattern_cache/)

cPanel Git Version Control requires a committed `.cpanel.yml` at the repository root, at least one branch, and a clean working tree. The staging theme directory is `/home/pfluge/public_html/portalstaging/wp-content/themes/wpADA`. [cPanel Git deployment guide](https://docs.cpanel.net/knowledge-base/web-services/guide-to-git-deployment/)

After accessibility review, open the repository in cPanel Git Version Control and select **Update from Remote**. If the repository path is the staging theme directory, this updates the theme in place. If the checkout is in a separate directory, select **Deploy HEAD Commit** to copy the theme files to `wpADA`. A direct push to a cPanel-managed repository can trigger automatic deployment. [cPanel push and pull deployment](https://docs.cpanel.net/knowledge-base/web-services/guide-to-git-deployment/#manual-or-pull-deployment)

The deployment includes the optimized header and hero images, the slideshow media, and the WebP files under `assets/images/footer-badges/`.

## Hero slideshow

Add still WebP, JPEG, or PNG images and MP4 clips directly to `assets/images/heroes/`. The homepage discovers new files automatically and shuffles photos and videos together. Each available slide gets one turn before the next shuffle. The fire engine photo serves as the default fallback.

Use short, silent MP4 clips with H.264 video, ideally 5–10 seconds per scene. Export for web playback with the MP4 metadata at the front of the file. Use footage without flashing lights, keep clips decorative, and publish essential information as page text. The rotation accepts still images and MP4 clips. Animated PNG and WebP files are skipped.

Image slides display for seven seconds by default. Videos run until the end of the clip. To override timing or add gentle motion to an image, edit `assets/images/heroes/slides.json`. The keys are exact filenames, `duration` is in seconds, and `motion` accepts `none`, `zoom`, `pan-left`, or `pan-right`. An optional accompanying image such as `02-training.poster.webp` serves as the video's poster and stays out of the rotation.

```json
{
  "01-engine.webp": { "duration": 8, "motion": "zoom" },
  "02-training.mp4": { "duration": 6 }
}
```

Run `python tools/hero-editor.py` from the repository to open the local photo editor. Choose a photo, preview desktop or mobile, and use **Start** and **End** to place the focal points on the source image. The motion menu sets starting values that you can adjust. **Play motion** previews the move, and **Save to slides.json** writes the current photo's settings. You can also set separate mobile framing. To stop the editor, press Ctrl+C in the terminal.

The editor writes `framing.start`, optional `framing.end`, and optional `framing.mobile` in the photo's entry. Each point uses source-image percentages for `x` and `y`, and a `zoom` multiplier from 1 to 2. The homepage aims for the center-right on desktop and the center on mobile, keeping the image within the crop. With reduced motion enabled, the homepage can show a configured photo at its starting frame.
