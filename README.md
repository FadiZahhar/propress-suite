# ProPress Suite

**Version 0.1.0 — developer preview**

ProPress Suite is an open-source WordPress foundation by [Pro-Solutions.net](https://pro-solutions.net). It gives agencies and developers two deliberate implementation paths:

- **ProPress Foundation:** a genuine Full Site Editing/block parent theme built around `theme.json`, patterns, template parts, style variations, and child themes.
- **ProPress Classic Bridge:** a PHP-template theme that keeps `header.php`, `footer.php`, the classic template hierarchy, menus, and hooks while adopting Gutenberg, `theme.json`, patterns, editor styles, and block template parts.
- **ProPress Blocks:** theme-independent dynamic blocks and legacy shortcodes for breadcrumbs, the current year, and reading time.

The repository also contains a minimal child-theme starter, four demonstration child themes, Docker and `wp-env` environments, static validation, PHPUnit, Playwright/Axe smoke tests, GitHub Actions, release tooling, and deterministic WordPress packages.

## Why two parent themes?

A block theme and a classic/hybrid theme use different rendering systems. ProPress keeps them explicit instead of making one theme change identity based on files or settings. New projects should normally use **Foundation**. Migrations and PHP-heavy integrations may use **Classic Bridge**.

## Packages

| Package | Role |
|---|---|
| `propress-foundation` | FSE/block parent theme |
| `propress-child-starter` | Minimal FSE child scaffold |
| `propress-corporate` | Corporate demo child |
| `propress-editorial` | Editorial demo child |
| `propress-commerce` | WooCommerce-oriented demo child |
| `propress-public-sector` | Institutional/public-sector demo child |
| `propress-classic-bridge` | PHP/classic hybrid theme |
| `propress-classic-child-starter` | Classic child scaffold |
| `propress-blocks` | Dynamic utility blocks and shortcodes |

## Compatibility target

- WordPress: **6.6+**, tested target **7.1**
- PHP: **7.4+**
- Modern browsers with maintained support
- WooCommerce presentation support in the Commerce child; commerce behavior stays in plugins

## Quick start with Docker

```bash
cp .env.example .env
docker compose up -d --build
bash scripts/bootstrap.sh
```

- Site: <http://localhost:8080>
- Admin: <http://localhost:8080/wp-admin>
- Mailpit: <http://localhost:8025>
- Local-only credentials: `admin` / `admin`

Change `ACTIVE_THEME` in `.env` to test another child or Classic Bridge.

## Quality and packaging

```bash
python3 scripts/validate.py
composer install
composer test
npm install
npm run lint
npm run env:start
npm run env:bootstrap
npm run test:e2e
bash scripts/package.sh
```

The static validator and PHP syntax checks require no external packages. Composer, npm, Docker, browsers, Theme Check, and Plugin Check require their respective tools and are intentionally separate.

## Create a project child

```bash
python3 scripts/generate-child.py acme-corporate "Acme Corporate"
python3 scripts/generate-child.py legacy-acme "Legacy Acme" --classic
```

Client branding, presentation overrides, and licensed assets belong in the child. Business logic, integrations, custom post types, and reusable dynamic blocks belong in plugins.

## Project status

`0.1.0` is a complete development starter, not a claim of production certification. Before a stable `1.0.0`, complete the live WordPress, Site Editor, Theme Check, Plugin Check, accessibility, RTL, browser, WooCommerce, theme-unit-test, security, backup, and rollback matrices documented in `docs/`.

## License

GPL-2.0-or-later. See `LICENSE`.
