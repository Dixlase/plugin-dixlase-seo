# Changelog

All notable changes to the Dixlase SEO plugin are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this plugin follows Semantic Versioning.

## [0.2.16] — 2027-01-02

Version 0.2.16 is named by the maintainer; it collects every change since 0.2.15 (#113).

Upgrading: one migration, `0001_01_01_000003_move_role_overrides_to_route_keys`, moves this plugin's saved role
overrides from the `dixlase-seo` keys to the `seo` keys on each site; a row already saved under the new key is
kept (#113). Overrides for the write routes of a screen (for example saving the sitemap settings) take effect
on Dixlase Core 0.3.14 or later.

### Fixed

- Role overrides saved on the role settings screen now apply to the SEO screens. The role and navigation
  declarations use the key the routes carry (`seo`), so a route no longer falls back to administrator-only
  defaults, and the external services screen checks its own key (#113)

## [0.2.15] — 2027-01-01

Version 0.2.15 is named by the maintainer; it collects every change since 0.2.14 (#109).

### Fixed

- The confirmation modal for purging orphaned data on the integrations screen opens under the strict (CSP)
  Alpine build: the button calls core's `$openModal` magic (#109)

## [0.2.14] — 2026-12-18

Version 0.2.14 is named by the maintainer; it collects every change since 0.2.13 (#100, #105).

### Changed

- The plugin is licensed under the GNU General Public License version 3, without "or later". The
  source headers and the license fields in the manifests now say `GPL-3.0-only`; the text of
  `LICENSE` is unchanged (#105).

### Development

- Vite is updated to 8.3.7 for CVE-2026-140097, which concerns a development server exposed to the
  network (#100).

## [0.2.13] — 2026-12-17

Version 0.2.13 is named by the maintainer; it collects every change since 0.2.12 (#97, #98, #99).

### Added

- `og:image:alt` and `twitter:image:alt` describe the image that is shown. A page's own image uses
  the alternative text saved with the media; the site-wide default image uses the new "default OGP
  image" alternative text in the base settings first. The tags are left out when there is no text
  (#98, fixes #95).
- A Facebook app ID can be set in the base settings, and is output as `fb:app_id` (#98).

### Removed

- The "Title separator" field in the base settings. Nothing read it: the separator in the page title
  comes from core (#97, fixes #96).

### Development

- The deploy workflow brings the recorded versions in line with the manifests after placing the
  files (#99).

## [0.2.12] — 2026-12-13

Version 0.2.12 is named by the maintainer; it collects every change since 0.2.11 (#90, #92).

### Added

- `<x-dixlase-seo::editor-section>`: the whole SEO section of a content editor's sidebar — the
  title and icon, a "Set" / "Not set" summary, the error fields and the meta fields — so an editor
  no longer builds it by hand. It takes the form data in the shape core's `ContentSeoMeta`
  returns. `meta-fields` gains `showHeading` (default `true`); existing callers are unchanged
  (#92, fixes #91).

### Development

- The tests run on the newest LTS and the supported floor of MySQL and MariaDB (#90).

## [0.2.11] — 2026-11-09

### Development

- The tests run on every PHP version from 8.3 up: 8.3, 8.4, 8.5, and 8.6 while it is a
  development build (#86, part of Dixlase/dixlase-core#977).
- The tests run on MariaDB as well as SQLite, so a value SQLite accepts but MariaDB refuses is
  caught before release (#87, part of Dixlase/dixlase-core#978).

No change to the plugin itself.

## [0.2.10] — 2026-11-08

### Performance

- The sitemap is built once per five-minute window per host instead of once per request, and
  it is served with `Cache-Control: public, max-age=300` (#83, fixes #81). The sitemap route is
  rate-limited to 60 requests a minute.

## [0.2.9] — 2026-11-08

### Fixed

- The canonical URL is published on a host this install actually serves, instead of echoing
  the request's host (#82, fixes #80). A page reached under another host name no longer
  advertises that host as its canonical address.

## [0.2.8] — 2026-11-06

### Changed

- The front-end assets are built once, when the plugin is released, and ship with it in
  `resources/assets`. A site no longer builds them itself (#77).

## [0.2.7] — 2026-11-01

### Changed

- Both READMEs open with the social preview image (#72, fixes #71).

### Development

- The tests that pin `INSTALLED` put back the value they found instead of writing `false` over it
  (#74, fixes #49).

## [0.2.6] — 2026-10-30

### Changed

- `requires.dixlase` states the oldest core this works on as a floor (`>=0.1.0`) rather than a
  caret, so a core 0.2 release does not refuse to install or update it (#73;
  Dixlase/dixlase-core#790).
- The plugin thumbnail is replaced with a version with an adjusted layout and colours (#69, fixes
  #68).

### Development

- Pull requests against `next`, the development branch, run the checks (#67, fixes #66).
- The deploy workflow recognises a checkout of this repository by its identity rather than by the
  text of its URL, and a site it refuses no longer holds the update back from the others (#70; fixes
  Dixlase/dixlase-core#518 and #519).

## [0.2.5] — 2026-10-24

### Changed

- Comments name the core mechanism an integration goes through instead of the extensions that
  provide it, and a test no longer uses such an extension's slug as its fixture (#60, fixes #58).
  No behaviour changed.

### Development

- The deploy workflow ships a published release only, never a push to `main`, and both the release
  build and the deploy refuse a tree that does not match the signature manifest (#63, #64; part of
  Dixlase/dixlase-core#520).
- Between releases `main` carries a development version, such as `0.2.5-dev` (#61).
- Bump `vite` from 8.3.1 to 8.3.3, a build-time dependency that is not shipped to sites (#62).

## [0.2.4] — 2026-10-18

### Changed

- The README and this changelog no longer name plugins that are not distributed publicly. Each integration is
  described by the core mechanism it goes through (#57, fixes #56). No behaviour changed.

## [0.2.3] — 2026-10-17

### Added

- A page can carry its own OGP image per language. A content plugin opts in by declaring
  `seo_ogp_media_id` (type `media`) in its `multilingual_content`; each locale URL then
  shares the image translated for that locale, and a language with no translation keeps
  the stored image. A translated image whose media item has been deleted falls through to
  the stored one rather than emitting a broken URL. Plugins that do not declare the field
  are unchanged (#54, fixes #53).

## [0.2.2] — 2026-10-16

### Development

- A self-audit test replays the admin plugin audit's own checks: it fails when a
  permission declared in `plugin.json` does not match the code, or when a view breaks
  the CSP strict mode (#52, fixes #51). No runtime code changed.

## [0.2.1] — 2026-10-12

### Fixed

- The first item under "SEO Management" in the admin menu now reads "SEO Base Settings"
  instead of "Base Settings", so it says what it configures (#48, fixes #47).

### Development

- A smoke test opens every admin GET route of the plugin as the admin and the editor
  role and checks that none returns a server error (#44, fixes #43).
- Tests that only configure return values use test stubs instead of mocks, which clears
  nine PHPUnit notices (#46, fixes #45).

## [0.2.0] — 2026-10-11

### Added

- Each page now emits its own OGP image, title and type, instead of falling back
  to the site-wide values for every page (#42).

### Fixed

- Re-signed. The signature no longer matched the tree, so sites reported the plugin
  as `signature_invalid` and deducted from its health score. Changes had reached
  `main` through pull-request merges, which do not run the local signing hook.

### Changed

- Built front-end assets are no longer tracked in git; the release build produces
  them (#36).
- CI and dependency maintenance: `source-map-js` 1.2.1 → 1.2.2 (#39), the dead
  `COMPOSER_AUTH` block removed (#38), and the checkout token no longer passed as
  a secret (#40).

## [0.1.2] — 2026-10-01

### Changed

- Build tooling: `vite` 5 → 8.3.1, with `esbuild` and `postcss` 8.5.28 updated
  alongside (#31). This clears the Dependabot advisories for those packages, all of
  which affect only the development server and the asset build — nothing in them is
  shipped to sites. The prebuilt assets in the release ZIP are produced by the same
  build as before; only their hashed file names change.

## [0.1.1] — 2026-10-01

### Added

- **Default social title** setting (`default_title`) in admin SEO base settings.
  It feeds `og:title`, is translatable per locale (registered on the
  `dixlase-seo:settings` singleton type), and falls back to the application name when left empty, so existing installs keep their current
  output.
- `twitter:title` is now emitted explicitly instead of relying on X's `og:title`
  fallback — the same reasoning already applied to `twitter:image`.

### Fixed

- `og:title` was hardcoded to `config('app.name')`, the identical value emitted
  as `og:site_name`. Every page of every site therefore shared one title, a
  share card carried the site name twice, and the only way to change it was to
  rename the application. There was no admin field, no per-locale value, and no
  way to differ between locales.

## [0.1.0] — 2026-10-01
Initial release. Requires Dixlase `^0.1.0` (Plugin API `^0.1`), PHP `>= 8.3`.

### Added

- Meta tag, OGP, and JSON-LD injection into front-end responses via the `web`
  middleware group.
- `sitemap.xml` and `robots.txt` front routes.
- Admin settings — base SEO, external integrations (Google Analytics **GA4**
  measurement ID, Google Search Console verification), and sitemap options.
- Google Analytics (GA4) tag emission **gated on cookie consent** (`analytics`
  category): no tag is emitted until consent is granted, via Core's
  `ConsentStateProviderInterface`.
- Implements `App\Contracts\CspPolicyProvider` to add `googletagmanager.com` /
  `google-analytics.com` to the CSP dynamically when GA is enabled.
- Provides the `seo` capability.
