<?php

$files = [
    __DIR__ . '/../vendor/composer/autoload_psr4.php',
    __DIR__ . '/../vendor/composer/autoload_classmap.php',
    __DIR__ . '/../vendor/composer/autoload_static.php',
];

foreach ($files as $file) {
    if (!file_exists($file)) {
        continue;
    }

    $contents = file_get_contents($file);
    $updated = str_replace("dirname(\$vendorDir).'/app'", "dirname(\$vendorDir)", $contents);
    $updated = str_replace("'/../..'.'/app'", "'/../..'", $updated);

    if ($updated !== $contents) {
        file_put_contents($file, $updated);
    }
}
