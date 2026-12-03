# Coming Soon

A Joomla 6 system plugin that displays a custom Coming Soon page while a website is being developed.

You can customise the page title, subtitle and content, choose a background image and Google Font pair, display an optional countdown and social media links, and allow access using a secret query parameter or an IP address whitelist.

## Requirements

- Joomla 6
- PHP version supported by Joomla 6
- No external PHP or JavaScript libraries

## Installation

Download the latest `plg_system_comingsoon.zip` from the [GitHub Releases](https://github.com/brianteeman/comingsoon/releases) page and install it using Joomla's Extension Installer. Then enable **System - Coming Soon** in the System plugins.

## Building a release

Update the version in `plg_system_comingsoon/comingsoon.xml` and `update.xml), commit the changes, and push a version tag:

```bash
git tag v2.0.1
git push origin v2.0.1
```

GitHub Actions builds the installable ZIP and attaches it to the matching GitHub release. The package contains the contents of `plg_system_comingsoon/` at its root, ready for installation.

The workflow can also be run manually from the Actions tab by supplying a tag name.

## Earlier Joomla versions

The Joomla 3 version of this plugin, [Haraka](https://github.com/brianteeman/haraka), is no longer maintained.
