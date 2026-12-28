# Documentation captures

One recipe per capture. Each runs in English and in Spanish and writes to `docs/_assets/<language>/`. What the recipes share (site, account and `before` command) is in `_defaults.json`; `data/` holds the script the `before` command runs.

## Site

A local Moodle 4.5 to 5.2 with Smart URL and the extension installed from checkouts of their repositories (the release ZIP carries English only), the English and Spanish language packs and the theme Boost, with its user tours off. Recipes point at `http://localhost:8405`; another one can be given when they run. No capture needs anything from outside the site.

## Environment

- `DOCS_PASSWORD`: password of the example accounts. `seed.php` sets it when it creates them.
- `DOCS_SEED`: the command that runs `seed.php` on the site, as the web server user and with `DOCS_PASSWORD`. The recipes run it before each capture. For a site in a container:

  ```bash
  export DOCS_SEED='docker exec -u <web user> -e DOCS_PASSWORD <container> php <Moodle root>/mod/smarturl/catalogue/source/courseurls/tests/docs/seed.php'
  ```

## Example data

All names are invented. Create the data, or bring it back to its initial state, from the Moodle root:

```bash
DOCS_PASSWORD='<password>' php mod/smarturl/catalogue/source/courseurls/tests/docs/seed.php
```

Run it as the web server user. From Moodle 5.1 the path starts with `public/`. `--remove` deletes the course, the accounts and the role.

| Account | Name | Roles |
| --- | --- | --- |
| `cladmin` | Amparo Quiroga | Manager and `clsiteadmin` (`moodle/site:config`) |
| `clteacher` | Hugo Benavides | Teacher in the course |
| `clstudent` | Vera Montalvo | Student in the course |

The course `Local History Project` (`CL-HIST`) has four URL activities with addresses of `example.org`: `Field interview guide`, `Town archive`, `Museum floor plan` and `Marking criteria`, the last one hidden.

The script turns the extension on.

## Capture

Run the recipes from the root of the repository, with both variables set, the `before` commands allowed.
