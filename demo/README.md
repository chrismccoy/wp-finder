# Demo content

`wp-finder-demo-content.xml` populates a demo site with every part of the theme.

## What's in it

| | |
|---|---|
| Posts | 26 — 6 of them sticky, so the "Featured" filter has something to show |
| Categories | Design (9), Engineering (6), Writing (5), Productivity (4), Changelog (2) |
| Tags | Essay, Tutorial, Tools, Note, Update |
| Dates | Spread across 6 months over 2 years, so the archive tree nests properly |
| Pages | About, Contact, Now, Uses, Links |
| Comments | 7, including 2 threaded replies |
| Menus | Favorites (4 items) and Dock (6 items, one of them a divider) |

Reading times land between 1 and 4 minutes, and 22 of the 26 posts carry enough
headings for the "On this page" table of contents to appear — the other 4 are
short notes, which is a useful demonstration that the section hides itself
rather than rendering empty.

## After importing

Four things the import file cannot set, because they are site settings rather
than content:

**1. Assign the menus.** *Appearance → Menus → Manage Locations*:

| Location | Menu |
|---|---|
| Sidebar Favorites | Favorites |
| Dock | Dock |

Until this is done both fall back to auto-generated entries, which work but
won't show the glyphs.

**2. Set permalinks.** *Settings → Permalinks → Post name*. Save once even if it
already looks right — the rewrite rules need flushing after an import.

**3. Enable threaded comments.** *Settings → Discussion* → tick "Enable threaded
(nested) comments". Two of the imported comments are replies and will render
flat without this.

**4. Set the contact address.** *Appearance → Customize → WP Finder → Contact*.
It defaults to your admin email.

Optionally, *Settings → Reading* → set a static front page and a separate posts
page if you want the file list somewhere other than the site root. The theme
handles both

## Notes

- The Contact page arrives with its page template already assigned. If it looks
  like an ordinary page, check *Page Attributes → Template* is set to
  **Contact**.
- Post dates are fixed. The file list shows "Today" and "Yesterday" for very
  recent posts, so the two newest will only read that way if you import on or
  near the date they carry. Bulk-editing their dates to the current week
  restores the effect.
- No featured images are included, so every file icon renders as its gradient
  tile. Adding a featured image to any post will show it in the preview pane —
  worth doing to one or two posts to see that path.
- Delete this directory before distributing the theme if you don't want demo
  content shipping with it.
