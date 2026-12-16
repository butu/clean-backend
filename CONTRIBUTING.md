# Contributing

Issues and pull requests are welcome at [butu/clean-backend](https://github.com/butu/clean-backend).

## Development

```bash
ddev start
ddev composer install
ddev composer qa      # PHP-CS-Fixer, PHPStan, Rector, Fractor (read-only)
ddev composer qa:fix  # apply fixes
ddev composer test    # unit tests
```

## Pull requests

- One topic per pull request.
- `composer qa` and `composer test` pass.
- User-visible changes get an entry under `## [Unreleased]` in [CHANGELOG.md](CHANGELOG.md).
- Styling follows the rules in [DESIGN.md](DESIGN.md).
