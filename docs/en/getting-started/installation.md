---
title: "Installation"
summary: "Requirements, and how to install, update and remove the extension."
order: 10
---

This page is for site administrators.

## Requirements

- Moodle 4.5 to 5.2, with the PHP version your Moodle release requires. Moodle 5.3 has a line of its own with the same features.
- [Smart URL](https://docs.didactika.org/en/plugins/mod-smarturl/getting-started/installation/) `1.0.2-m405` or later, installed before the extension.

## Install from a release

1. Download the latest `-m405` ZIP from the [releases of the extension](https://github.com/didactika/moodle-smarturlsource_courseurls/releases).
2. Go to **Site administration > Plugins > Install plugins** and select **Choose a file...** (1) to pick the ZIP.
3. Select **Install plugin from the ZIP file** (2) and follow the prompts.

![The plugin installer with the Choose a file button (1) and the Install plugin from the ZIP file button (2)](asset:en/install-zip.png)

Moodle places the extension in `mod/smarturl/catalogue/source/courseurls`, or in `public/mod/smarturl/catalogue/source/courseurls` from Moodle 5.1 on. The web server must be able to write in the folder of the catalogue sources.

## Install from Git

Run these commands from the root of Moodle:

```bash
# Moodle 4.5 and 5.0
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-smarturlsource_courseurls.git mod/smarturl/catalogue/source/courseurls
# Moodle 5.1 and 5.2
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-smarturlsource_courseurls.git public/mod/smarturl/catalogue/source/courseurls
php admin/cli/upgrade.php
```

Expected result: the extension is listed and enabled in **Site administration > Plugins > Activity modules > Smart URL > Extensions**. See [Choose a URL activity](page:guides/choose-a-url-activity).

The release ZIP carries the English texts only. A Git checkout also has the Spanish, French, Italian and Portuguese ones.

## Update

1. Replace the files of the extension with those of the new release, by uploading its ZIP as above or with `git pull` in the folder of the extension.
2. Finish the upgrade in **Site administration** or with `php admin/cli/upgrade.php`.

## Remove

> [!NOTE]
> The extension has no settings and no data of its own. To take the catalogue away for a while, turn off its switch in **Site administration > Plugins > Activity modules > Smart URL > Extensions** instead of uninstalling it.

1. Go to **Site administration > Plugins > Plugins overview**, find **Course links** and select **Uninstall** (1).
2. Read the warning and select **Continue**.
3. When Moodle asks whether to remove the folder of the extension, select **Continue**. If the web server cannot delete it, delete `mod/smarturl/catalogue/source/courseurls`, or `public/mod/smarturl/catalogue/source/courseurls` from Moodle 5.1 on, yourself. A folder that stays is installed again at the next upgrade.

![The row of Course links in the plugins overview, with the Uninstall link (1)](asset:en/uninstall.png)

The Smart URL activities made with it stay as they are: each one has its own copy of the link.

## Next step

[Choose a URL activity](page:guides/choose-a-url-activity).
