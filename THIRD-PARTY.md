# Third-party assets

## Material Symbols (Google)

* Source: https://github.com/google/material-design-icons
* Commit: `bd8cb85bd4bad964fe6918f79665bb40c3a8efef`
* License: Apache License 2.0 (https://www.apache.org/licenses/LICENSE-2.0)
* Variant: Outlined, FILL=1, weight 400, optical size 24
* Files: `public/icons/<name>.svg`, taken unchanged from
  `symbols/web/<name>/materialsymbolsoutlined/<name>_fill1_24px.svg`

Icons in `public/icons/`:

* `calendar_month`
* `location_on`
* `error`
* `info`
* `refresh`

The icon path data embedded in `includes/class-swfl-icons.php`
originates from the same Material icon set (also Apache 2.0).

## Barlow Condensed (Google Fonts)

* Source: https://github.com/jpt/barlow (served by Google Fonts as `barlowcondensed/v13`, weight 600, Latin)
* Copyright: 2017 The Barlow Project Authors (https://github.com/jpt/barlow)
* License: SIL Open Font License 1.1 (https://openfontlicense.org), full text in `fonts/OFL.txt`
* File: `fonts/barlow-condensed-600-digits.woff2`, reduced with `pyftsubset` to the characters of scores and
  table figures (digits, space, `( ) + , - . :`, en dash, minus sign) and the features `tnum`, `lnum`, `kern`
* The font is served from the plugin itself; no request to Google is made.
