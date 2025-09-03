<?php
/**
 * Plugin Generator Script
 * Usage: php create-plugin.php Holiday Holiday_Plugin "Holiday Management"
 */

if (php_sapi_name() !== 'cli') {
    die('This script can only be run from command line');
}

if ($argc < 4) {
    echo "Usage: php create-plugin.php <PluginName> <NamespacePrefix> <Description>\n";
    echo "Example: php create-plugin.php Holiday HOLIDAY_PLUGIN \"Holiday Management\"\n";
    exit(1);
}

$pluginName = $argv[1];
$namespacePrefix = $argv[2];
$description = $argv[3];

// Convert to various formats
$pluginSlug = strtolower(preg_replace('/([a-z])([A-Z])/', '$1-$2', $pluginName));
$pluginPrefix = strtolower($pluginName);
$className = str_replace(' ', '_', $pluginName);
$namespace = str_replace(' ', '_', $pluginName);

echo "Creating plugin: {$pluginName}\n";
echo "Slug: {$pluginSlug}\n";
echo "Prefix: {$pluginPrefix}\n";

// Create plugin directory
$pluginDir = __DIR__ . '/../' . $pluginSlug;
if (!is_dir($pluginDir)) {
    mkdir($pluginDir, 0755, true);
    mkdir($pluginDir . '/inc', 0755, true);
    mkdir($pluginDir . '/inc/classes', 0755, true);
    mkdir($pluginDir . '/inc/helpers', 0755, true);
    mkdir($pluginDir . '/inc/traits', 0755, true);
    mkdir($pluginDir . '/assets', 0755, true);
    mkdir($pluginDir . '/assets/css', 0755, true);
    mkdir($pluginDir . '/assets/js', 0755, true);
}

// Function to replace placeholders in template files
function processTemplate($content, $replacements) {
    return str_replace(
        array_keys($replacements),
        array_values($replacements),
        $content
    );
}

$replacements = [
    '{Plugin_Name}' => $pluginName,
    '{Plugin_Description}' => $description,
    '{plugin-slug}' => $pluginSlug,
    '{plugin_prefix}' => $pluginPrefix,
    '{PLUGIN_PREFIX}' => $namespacePrefix,
    '{Plugin_Namespace}' => $namespace,
];

// Main plugin file
$mainPluginContent = file_get_contents(__DIR__ . '/templates/plugin-name.php');
file_put_contents(
    $pluginDir . '/' . $pluginSlug . '.php',
    processTemplate($mainPluginContent, $replacements)
);

// Autoloader
$autoloaderContent = file_get_contents(__DIR__ . '/templates/autoloader.php');
file_put_contents(
    $pluginDir . '/inc/helpers/autoloader.php',
    processTemplate($autoloaderContent, $replacements)
);

// Singleton trait
$singletonContent = file_get_contents(__DIR__ . '/templates/trait-singleton.php');
file_put_contents(
    $pluginDir . '/inc/traits/trait-singleton.php',
    processTemplate($singletonContent, $replacements)
);

// Plugin manifest class
$pluginClassContent = file_get_contents(__DIR__ . '/templates/class-plugin.php');
file_put_contents(
    $pluginDir . '/inc/classes/class-plugin.php',
    processTemplate($pluginClassContent, $replacements)
);

// Main plugin class
$mainClassContent = file_get_contents(__DIR__ . '/templates/class-plugin-name.php');
file_put_contents(
    $pluginDir . '/inc/classes/class-' . $pluginSlug . '.php',
    processTemplate($mainClassContent, $replacements)
);

// Create basic CSS and JS files
file_put_contents($pluginDir . '/assets/css/' . $pluginSlug . '.css', "/* {$pluginName} Styles */\n");
file_put_contents($pluginDir . '/assets/js/' . $pluginSlug . '.js', "// {$pluginName} Scripts\njQuery(document).ready(function($) {\n    // Your code here\n});\n");

echo "Plugin created successfully in: {$pluginDir}\n";