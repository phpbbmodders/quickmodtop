# Quick-mod Tools at Top

[![Tests](https://github.com/phpbbmodders/quickmodtop/actions/workflows/tests.yml/badge.svg)](https://github.com/phpbbmodders/quickmodtop/actions/workflows/tests.yml) [![Lint](https://github.com/phpbbmodders/quickmodtop/actions/workflows/lint.yml/badge.svg)](https://github.com/phpbbmodders/quickmodtop/actions/workflows/lint.yml)

Adds the Quick-mod tools dropdown to the top of the topic page, next to Topic tools, as well as at the bottom.

## Features

- A second Quick-mod tools (gavel) dropdown in the top action bar of the topic page, right after Topic tools.
- Same options as the bottom dropdown, shown only to users who can moderate the topic. The bottom dropdown is unchanged.
- No settings, permissions or database changes.
- Works with prosilver and styles that inherit from it.

## Screenshots

<a href="docs/images/screenshots/quickmodtop-open.png"><img src="docs/images/screenshots/quickmodtop-open.png" alt="The Quick-mod tools dropdown open under the gavel button at the top of a topic" width="640" height="212"></a>

<a href="docs/images/screenshots/quickmodtop-phone.png"><img src="docs/images/screenshots/quickmodtop-phone.png" alt="The open Quick-mod tools dropdown on a phone-sized screen" width="380" height="381"></a>

More, with captions: [all screenshots](docs/images/screenshots/README.md).

## Requirements

- phpBB 3.3.19 or later (also tested on the phpBB 4.0 development version, 4.0.0-a3-dev)
- PHP 7.4 or later

## Installation

1. Download the extension and copy it to `ext/phpbbmodders/quickmodtop/`, or clone it there:
   ```
   git clone https://github.com/phpbbmodders/quickmodtop.git ext/phpbbmodders/quickmodtop/
   ```
2. Enable **Quick-mod Tools at Top** in **ACP → Customise → Manage extensions**.

## Contributing

Contributions are welcome!

- **Bug reports**: [Open an issue](https://github.com/phpbbmodders/quickmodtop/issues).
- **Everything else** (questions, feature requests, ideas, general discussion): [Use Discussions](https://github.com/orgs/phpbbmodders/discussions), or the [community forum](https://www.phpbbmodders.com/community/).
- Pull requests are welcome for bug fixes or discussed features.

## Acknowledgments

- Code, review, and documentation assisted by [Claude](https://www.anthropic.com/claude).

## License

This extension is licensed under the **GNU General Public License v2.0**.

See [license.txt](license.txt) for more information.
