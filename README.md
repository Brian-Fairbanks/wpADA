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

cPanel Git Version Control requires a committed `.cpanel.yml` at the repository root, at least one branch, and a clean working tree. Configure the deployment tasks to copy the theme files into the target WordPress installation’s `wp-content/themes/` directory under the chosen theme folder. The server path and deployment configuration are pending. [cPanel Git deployment guide](https://docs.cpanel.net/knowledge-base/web-services/guide-to-git-deployment/)

For manual deployment, open the repository in cPanel Git Version Control, select **Update from Remote**, then select **Deploy HEAD Commit** after confirming the commit has passed accessibility review. A direct push to a cPanel-managed repository with a deployment file can trigger automatic deployment. [cPanel push and pull deployment](https://docs.cpanel.net/knowledge-base/web-services/guide-to-git-deployment/#manual-or-pull-deployment)
