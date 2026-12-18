<?php

declare(strict_types=1);

if ($argc !== 4 || preg_match('/\A\d+\.\d+\.\d+\z/', $argv[1]) !== 1) {
    fwrite(STDERR, "Usage: php tools/generate-tabler-icons.php VERSION OUTLINE_SVG FILLED_SVG\n");
    exit(1);
}

[, $version, $outline, $filled] = $argv;
$root = dirname(__DIR__);
$cases = [];
$sets = [];
foreach (['Outline' => $outline, 'Filled' => $filled] as $style => $file) {
    $prefix = $style === 'Outline' ? 'tabler-' : 'tabler-filled-';
    $svg = file_get_contents($file);
    if ($svg === false || !preg_match_all('/<symbol id="([a-z0-9-]+)"([^>]*)>(.*?)<\/symbol>/s', $svg, $matches, PREG_SET_ORDER)) {
        throw new RuntimeException("No icon symbols in $file.");
    }

    $attributes = $matches[0][2];
    $icons = [];
    foreach ($matches as [, $id, $iconAttributes, $body]) {
        if (!str_starts_with($id, $prefix) || ($style === 'Outline' && str_starts_with($id, 'tabler-filled-'))) {
            throw new RuntimeException("Unexpected icon symbol: $id.");
        }

        $name = substr($id, strlen($prefix));
        $case = $style . str_replace(' ', '', ucwords(str_replace('-', ' ', $name)));
        if (isset($cases[$case])) {
            throw new RuntimeException("Duplicate enum case: $case.");
        }
        if ($iconAttributes !== $attributes || $body === '') {
            throw new RuntimeException("Unexpected SVG markup for $id.");
        }
        $cases[$case] = $id;
        $icons[$id] = $body;
    }

    ksort($icons, SORT_STRING);
    $sets[strtolower($style)] = ['attributes' => $attributes, 'icons' => $icons];
}

ksort($cases, SORT_STRING);
$source = <<<PHP
<?php

declare(strict_types=1);

namespace KeruyPHP\\KeruyTablerIcon;

/**
 * Generated from @tabler/icons-sprite $version by tools/generate-tabler-icons.php.
 * Source: https://github.com/tabler/tabler-icons (MIT).
 */
enum TablerIconName: string
{
PHP;

foreach ($cases as $case => $id) {
    $source .= "\n    case $case = '$id';";
}

foreach ($sets as $style => $set) {
    $export = str_replace("\n  'icons' => \n", "\n  'icons' =>\n", var_export($set, true));
    $catalog = "<?php\n\n// Generated from @tabler/icons-sprite $version (MIT).\n\nreturn "
        . $export . ";\n";
    if (file_put_contents("$root/resources/tabler/$style.php", $catalog) === false) {
        exit(1);
    }
}

if (file_put_contents("$root/src/TablerIconName.php", $source . "\n}\n") === false) {
    exit(1);
}
