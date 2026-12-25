# DRONA on WordPress

Two pieces, both built from this repo:

| Piece | What it does | Source |
|---|---|---|
| **DRONA Core** plugin | Coaches, Camps and Leads in wp-admin; the contact form endpoint; lead emails; Tools → DRONA import | `wordpress/drona-core/` |
| **DRONA** theme | The designed site. Same CSS/JS/images as the static site | `wordpress/theme/` + `_src/` (exported) |

Build the installable zips:

```bash
python3 _src/wp_export.py
```

That writes `wordpress/dist/drona-theme.zip` and `wordpress/dist/drona-core.zip`. Run it again after any design change in `_src/`, `css/`, `js/` or `assets/`.

## Installing on the client's site

1. **Plugins → Add New → Upload Plugin**: `drona-core.zip`, then Activate.
2. **Appearance → Themes → Add New → Upload Theme**: `drona-theme.zip`, then Activate.
3. **Tools → DRONA import → Import DRONA content.** This adds the 6 coaches, the Gudauri camp, the 4 coming-soon camps and the About, DRONA EDU and Contact pages, with their photos. It's safe to run again: anything already there is skipped.
4. **Settings → DRONA**: add the email addresses for new leads, then **Send a test email**. If it doesn't arrive, install an SMTP plugin (for example WP Mail SMTP) and connect it to the DRONA mailbox. Most hosts can't deliver WordPress's own mail reliably.
   Add the Google Analytics Measurement ID (`G-…`) on the same page to turn tracking on. It counts page views, WhatsApp clicks, contact-form leads, phone/email clicks, coach popups and package choices.
5. **Settings → Permalinks** should be "Post name". The import sets it if it's empty.
6. While the site is in progress: **Settings → Reading → Discourage search engines**.

**Updating a site that already has DRONA:** upload both zips again (choose *Replace current with uploaded*), then run **Tools → DRONA import** once. It updates coach facts and photos that nobody has edited since the first import, and leaves everything else as it is.

## What the admin can edit

- **Coaches** (wp-admin → Coaches): add, edit, reorder (the *Order* box), unpublish or delete. The cards on Home, the Coaches page and the other profiles update on their own.
- **Camps** (wp-admin → Camps): *Waitlist open* camps get a full page built from the fields. Leave a section empty and it's left off the page. *Coming soon* camps show as a card only. A camp is hidden the day after its end date, and *Draft* hides it straight away. Coaches added under "Coaches on this camp" get the camp listed on their profile.
- **Leads** (wp-admin → Leads): every contact-form message, also emailed. *Download all as CSV* exports them.

The About, DRONA EDU and Contact pages, and the fixed parts of Home, Coaches and Camps, are the designed pages. To change their wording, edit `_src/pages/` and re-run the export.

## Testing locally

There's a local test site in `wordpress/local/` (git-ignored). It uses the `drona_wp` database on the local MariaDB, and its theme and plugin are symlinks to `wordpress/dist/`, so re-running the export updates it.

- Start it with the `drona-wp` entry in `.claude/launch.json` (php -S on http://localhost:8091), via its router, `wordpress/local/router.php`.
- Admin login: `wordpress/local/CREDENTIALS-local.txt`.
- Mail isn't sent. It's written to `wordpress/local/wp/wp-content/mail.log` instead, by `mu-plugins/local-maillog.php`.
- PHP errors: `wordpress/local/wp/wp-content/debug.log`.
