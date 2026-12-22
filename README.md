# Keruy Tabler Icon

Render Tabler Icons as inline SVG in PHP. The Composer package includes the outline and filled icons from Tabler Icons 3.61.0 and a backed enum for IDE completion.

~~~bash
composer require keruyphp/keruy-tabler-icon
~~~

~~~php
require __DIR__ . '/vendor/autoload.php';

use KeruyPHP\KeruyTablerIcon\TablerIcon;
use KeruyPHP\KeruyTablerIcon\TablerIconName;

echo TablerIcon::make(TablerIconName::OutlineHome);
echo TablerIcon::make(TablerIconName::FilledHome);
~~~

Each SVG is decorative, inherits the text color, and measures 1em. Give icon-only controls an accessible name.

To update the catalog, run the generator with the new version and both SVG files from the official [Tabler Icons sprite package](https://github.com/tabler/tabler-icons/tree/main/packages/icons-sprite).

~~~bash
php tools/generate-tabler-icons.php VERSION tabler-sprite.svg tabler-sprite-filled.svg
~~~

## Release versions

The first package release for a Tabler Icons version uses the matching Git tag, such as `v3.59.0`. Backward-compatible PHP package fixes that keep the same icon catalog use a fourth component, such as `v3.59.0.1` and `v3.59.0.2`. A new Tabler Icons version starts a new series, such as `v3.60.0`. Keep the version in the Git tag so Composer can read it from VCS.

Package code is [MIT licensed](LICENSE). The icons retain the [Tabler Icons MIT license](resources/tabler/LICENSE).
