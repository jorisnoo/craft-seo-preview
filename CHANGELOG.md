# Changelog

All notable changes to this project will be documented in this file.

## [1.1.0] - 2026-12-29

### Breaking

- Requires PHP 8.4 or later. Sites on PHP 8.2 or 8.3 can stay on 1.0.x until they upgrade PHP.

### Fixed

- SEO Preview links opened from autosaved changes keep working after those changes are saved or discarded.
- The Google card shows the page’s public address, without Craft’s private preview tokens.

## [1.0.2] - 2026-11-19

### Fixed

- SEO Preview now uses the edited site’s URL, language and matched element, including when preparing a disabled site.
- Shared preview links render only the draft or element and site selected by Craft, without requiring a second login on the site domain. Direct previews respect Craft’s site and element authorization hooks.
- The preview template is private, handles a missing SEO partial, and renders all three cards without inline scripts or Alpine, for sites with a strict Content Security Policy.

## [1.0.1](https://github.com/jorisnoo/craft-seo-preview/releases/tag/1.0.1) (2026-07-10)

### Bug Fixes

- require element view permission for SEO preview route ([99968cb](https://github.com/jorisnoo/craft-seo-preview/commit/99968cbc1f21e08b68dd826ddfd0508a69317092))

### Chores

- rename LICENSE to LICENSE.md, tidy metadata, add justfile ([dbab2cb](https://github.com/jorisnoo/craft-seo-preview/commit/dbab2cbb648c3f576ca1850b6b6d0e242ee7d1f5))
## [1.0.0](https://github.com/jorisnoo/craft-seo-preview/releases/tag/1.0.0) (2026-05-12)

### Features

- add internationalization support with German translations ([cb5c44e](https://github.com/jorisnoo/craft-seo-preview/commit/cb5c44e6df2d0c7393008a8fd03ef2f1bad5c1ab))
- add viewport meta tag and expand seo template styles ([2ff7979](https://github.com/jorisnoo/craft-seo-preview/commit/2ff79791617b63c3ddd60e61dd97197419eb410e))
- initialize craft-seo-preview plugin ([71a0a86](https://github.com/jorisnoo/craft-seo-preview/commit/71a0a862cd0e08bb6a1432a953ac61d93ee684f6))

### Chores

- **workflows:** simplify dependabot auto-merge workflow ([b46fc28](https://github.com/jorisnoo/craft-seo-preview/commit/b46fc28c1960b461993476cc5e6ccf9bda5d539a))
- setup dependabot and add documentation ([2c4136e](https://github.com/jorisnoo/craft-seo-preview/commit/2c4136e4ed481e7753d785fa1a9b834280cc0b3b))
