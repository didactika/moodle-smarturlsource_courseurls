<div align="center">

<img src="docs/_assets/icon.svg" width="96" alt="Course links icon">

# Course links

*Lets a teacher create a Smart URL from a URL activity the course already has, instead of copying its link*

[![Release](https://img.shields.io/github/v/release/didactika/moodle-smarturlsource_courseurls?filter=v*-m405&style=flat-square)](https://github.com/didactika/moodle-smarturlsource_courseurls/releases)
[![Moodle](https://img.shields.io/badge/Moodle-4.5_to_5.2-f98012?style=flat-square&logo=moodle&logoColor=white)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777bb4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL_v3-blue?style=flat-square)](LICENSE)

[Overview](#overview) • [Installation](#installation) • [Usage](#usage) • [Development](#development) • [Troubleshooting](#troubleshooting)

</div>

Course links (**smarturlsource_courseurls**) is a catalogue extension of [Smart URL](https://github.com/didactika/moodle-mod_smarturl). In the form of a Smart URL, the **Choose a resource...** button under the link opens the catalogues installed in Smart URL, as the file picker of Moodle opens its repositories; this one lists the URL activities of the course. A teacher who already has links in a course, for example while moving to Smart URL, picks one by its name and Smart URL copies its link, and its title when the title is empty.

## Overview

- **The URL activities of the course**: the ones the teacher can see, by name, with their address and description. Activities with the same address are listed once, and those whose address is not a valid web address are left out.
- **Only what the person may see**: an activity the person cannot open is not offered; a hidden one is offered to those who can see hidden activities.
- **A search**: the dialog narrows the list by name, address or description as the teacher types.
- **A copy, not a link**: choosing copies the address into the form. The Smart URL keeps its own copy, managed as any other, and is not linked to the URL activity: changing or deleting that activity afterwards does not change the Smart URL.

## Installation

**Requirements:** Moodle 4.5 to 5.2 and PHP 8.1 or newer, with [Smart URL](https://github.com/didactika/moodle-mod_smarturl) `1.0.2-m405` or later installed first.

**From a release:** download the release ZIP of this line (`-m405`), open **Site administration → Plugins → Install plugins**, upload the package and follow the prompts. Moodle places it in `mod/smarturl/catalogue/source/courseurls`, or `public/mod/smarturl/catalogue/source/courseurls` from Moodle 5.1 on.

**From Git:**

```bash
cd /path/to/moodle
git clone --branch MOODLE_405_STABLE https://github.com/didactika/moodle-smarturlsource_courseurls.git mod/smarturl/catalogue/source/courseurls
php admin/cli/upgrade.php --non-interactive
```

On Moodle 5.1 and 5.2 clone it into `public/mod/smarturl/catalogue/source/courseurls`.

The extension is enabled once installed, and has no settings. **Site administration → Plugins → Activity modules → Smart URL → Extensions** enables or disables it.

### Branches and releases

| Branch | Moodle | Directory | Release |
|--------|--------|-----------|---------|
| `main` | 5.3 | `public/mod/smarturl/catalogue/source/courseurls` | `X.Y.Z-m503` |
| `MOODLE_405_STABLE` | 4.5 to 5.2 | `mod/smarturl/catalogue/source/courseurls`, under `public/` from 5.1 | `X.Y.Z-m405` |

A release is named after the delivery and the lowest Moodle version of the line, like the releases of Smart URL: install the one that matches your Moodle and your Smart URL. The release ZIP carries the English strings only; the other languages come from the Moodle language packs.

## Usage

1. In a course with URL activities, add a **Smart URL**.
2. Under **Link**, press **Choose a resource...** and open *Course links*. Type in the search to narrow a long list.
3. Choose a URL activity: Smart URL copies its address into **Link**, and its name into **Title** when the title is empty. Both can still be changed.

The button is not shown when no catalogue is enabled or the teacher may not change the link of the Smart URL. In a course without URL activities, *Course links* says it has no resources for the course.

> [!NOTE]
> Only the address of the URL activity is taken. Its URL variables, display options and description stay with it; set those of the Smart URL in its own form.

### Privacy

The extension stores no personal data: it reads the URL activities of the course when the form is opened.

## Development

The tests run in a Moodle checkout with Smart URL and this extension installed:

```bash
vendor/bin/phpunit --testsuite smarturlsource_courseurls_testsuite
php admin/tool/behat/cli/init.php
vendor/bin/behat --config /path/to/behatdata/behatrun/behat/behat.yml --tags=@smarturlsource_courseurls
```

PHPUnit covers the URL activities offered and to whom, and how Smart URL groups them; Behat chooses them in the form of a Smart URL in a browser.

Pull requests to `main` and `MOODLE_*_STABLE` run `moodle-plugin-ci` against every Moodle version in `$plugin->supported`, inside the matching line of Smart URL. A release is published when `$plugin->release` has its section in [CHANGELOG.md](CHANGELOG.md).

## Troubleshooting

| Problem | Check |
|---|---|
| The form of the Smart URL has no **Choose a resource...** | The extension is disabled under **Extensions**, the teacher may not change the link (`mod/smarturl:editurl`), or Smart URL is older than `1.0.2-m405`. |
| A URL activity is missing from the list | It is hidden from the teacher or restricted, or its address is not a valid web address. |
| Choosing a resource did not change the title | The title already had text; only an empty title is filled. |
| A Smart URL did not change when its URL activity did | Choosing a resource copies it once; the Smart URL is managed on its own. |

## Getting help

Open an [issue](https://github.com/didactika/moodle-smarturlsource_courseurls/issues) with your Moodle, PHP and Smart URL versions and what you expected to happen.
