# Eric Rees: one-page resume theme

Needs WordPress 7.0+ and PHP 8.1+. No plugins once the content is in.

## Install

Start from a new WordPress install with a new, empty database. Don't restore
files or a database export from the hacked site. During setup, use "Eric Rees"
as the site title.

1. Appearance > Themes > Add New Theme > Upload Theme: `ericrees.zip`, then **Activate**.
   Do this before importing, because the theme defines the Roles content type.
2. Tools > Import > WordPress > Install Now, then Run Importer: `ericrees-content.xml`.
   Assign the posts to your own user. The importer makes the page your front page.
3. Delete the WordPress Importer plugin, "Sample Page" and "Hello world!".
4. Settings > Permalinks: choose "Post name" and save.

WP-CLI version:

    wp theme install ericrees.zip --activate
    wp plugin install wordpress-importer --activate
    wp import ericrees-content.xml --authors=skip
    wp plugin uninstall wordpress-importer --deactivate
    wp rewrite structure '/%postname%/'

## Upgrade

1. Appearance > Themes > Add New Theme > Upload Theme, then "Replace installed
   with uploaded". From 1.1 or later, that's all.
2. From 1.0 only: trash the "Eric Rees" page and delete it permanently. The importer skips
   pages it finds in the trash. Any text you edited on it is lost, so copy it first.
3. Run the import again. Existing roles are skipped; the new page and the
   project drafts are added.

## After a hack

- Change the hosting, SFTP, database and WordPress passwords, and remove unknown
  users and SSH keys in the hosting panel. Look for leftover cron jobs too.
- Generate new salts: `wp config shuffle-salts`.
- Add to `wp-config.php`: `define( 'DISALLOW_FILE_EDIT', true );`
- Leave automatic updates on, and use two-factor login.

`app/Lockdown.php` turns off XML-RPC, comments, author archives and the public
user list. It makes the site a smaller target. It is not a firewall.

## Edit

- **Page text, skills, contact:** Pages > Eric Rees. Any H2 with an HTML anchor
  appears in the top navigation.
- **Jobs and clients:** Roles. The career summary and work list both read from these.
  Marketing jobs show no dates of their own, only the years for the whole group.
  A blank end date means "present". A client is a role whose parent is Freelance.
- **Projects:** Projects > Add project. Title, text, optional image, client, year
  and link. The section and its menu link appear once one is published. The
  lowest Order runs as the lead story. Three drafts are included.
- **Top line:** the site tagline.
- **Search description:** the page excerpt.
- **Schema `sameAs`:** any https link on the page with `rel="me"`.

## Code

Classes are in `app/`, one per file, autoloaded under the `EricRees` namespace.
Markup is in `views/` and the root templates.

| Folder | Holds |
| --- | --- |
| `app/Theme.php` | Creates everything. `services()` lists each feature. |
| `app/Content/` | Post types, the `Role` and `Project` objects, and the repositories that load them |
| `app/Fields/` | Admin inputs: text, date, URL, select |
| `app/Blocks/` | Server-rendered blocks, each paired with `views/blocks/{name}.php` |
| `app/Front/` | Head tags, assets, navigation, accessibility roles, cleanup |

- **Add a field to projects:** add it to `ProjectPostType::fields()`, read it in
  `Project::from_post()`, and print it in `views/blocks/projects.php`.
- **Add a content type:** extend `PostType` and `Repository`, then list the post
  type in `Theme::services()`.
- **Add a block:** extend `Block`, add a view with the same name, and list it in
  `Theme::services()`.
- **Anything else that hooks into WordPress:** implement `Contracts\Service`.

## The stretchy name

`fonts/besley-stretch.woff2` is Besley ExtraBold with a height axis, `HGHT`,
added by `tools/stretch-font.py` (Python, needs fonttools and brotli).
The letters in "Eric Rees" are tuned by hand; other letters use a simpler rule.
A small copy with only the letters in "Eric Rees" is printed inside the page, so
the name never waits for a font. A page title with other letters uses the full
file instead. `tools/trim-fonts.py` makes that copy and trims the other two fonts.
`src/js/stretch.js` sets `--rise` (height in px) and `--hght` (the matching axis value) on the masthead.

## Accessibility

- `app/Front/Semantics.php` puts back the list and table roles that the CSS removes.
  In every table, the first cell of a row is that row's header, and the heading
  above the table is its name.
- `View::dates()` prints date ranges so that screen readers say "to" for the dash.
- Font sizes are in `rem`, so they follow the browser's text size setting.
- Give each project image alt text in the Media Library.

## Styles and JavaScript

    npm install
    npm run build    # src/js/theme.js + src/scss/ -> build/theme.js + build/theme.css
    npm run watch

Webpack bundles both from one entry, `src/js/theme.js`. The output is printed inline, so clear any page cache after a build.

Colors are the custom properties in `src/scss/_tokens.scss`.

Fonts: Besley (weights 600 to 700) and Schibsted Grotesk, cut to basic Latin and common accents, SIL Open Font License (`fonts/OFL-*.txt`).
