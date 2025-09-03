<?php
/**
 * Plugin Generator Script
 * Usage: php create-plugin.php "Plugin Name" PLUGIN_PREFIX "Plugin Description"
 */

if (php_sapi_name() !== 'cli') {
    die('This script can only be run from command line');
}

// Check if we have enough arguments
if ($argc < 4) {
    echo "Usage: php create-plugin.php \"<Plugin Name>\" <NamespacePrefix> \"<Description>\"\n";
    echo "Example: php create-plugin.php \"New Holiday\" HOLIDAY_PLUGIN \"Holiday Management System\"\n";
    echo "Example: php create-plugin.php Booking BOOKING_PLUGIN \"Booking System\"\n";
    exit(1);
}

// Get arguments - handle quoted strings properly
$pluginName = $argv[1];
$namespacePrefix = $argv[2];
$description = $argv[3];

// If there are more than 4 arguments, the description might be split, so join them
if ($argc > 4) {
    $description = implode(' ', array_slice($argv, 3));
}

// Convert to various formats
$pluginSlug = strtolower(preg_replace('/([a-z])([A-Z])/', '$1-$2', $pluginName));
$pluginSlug = str_replace(' ', '-', $pluginSlug); // Convert spaces to hyphens
$pluginPrefix = strtolower(str_replace(' ', '_', $pluginName)); // Convert spaces to underscores
$className = str_replace(' ', '_', $pluginName); // Class name with underscores
$namespace = str_replace(' ', '_', $pluginName); // Namespace with underscores

// Debug output
echo "=== Plugin Generator ===\n";
echo "Plugin Name: {$pluginName}\n";
echo "Plugin Slug: {$pluginSlug}\n";
echo "Plugin Prefix: {$pluginPrefix}\n";
echo "Class Name: {$className}\n";
echo "Namespace Prefix: {$namespacePrefix}\n";
echo "Namespace: {$namespace}\n";
echo "Description: {$description}\n";
echo "========================\n\n";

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
    echo "Created directory structure...\n";
} else {
    echo "Directory already exists: {$pluginDir}\n";
    exit(1);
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

// Template files to process
$templates = [
    'plugin-name.php' => $pluginSlug . '.php',
    'autoloader.php' => 'inc/helpers/autoloader.php',
    'trait-singleton.php' => 'inc/traits/trait-singleton.php',
    'class-plugin.php' => 'inc/classes/class-plugin.php',
    'class-plugin-name.php' => 'inc/classes/class-' . $pluginSlug . '.php',
];

foreach ($templates as $templateFile => $targetFile) {
    $templatePath = __DIR__ . '/templates/' . $templateFile;
    $targetPath = $pluginDir . '/' . $targetFile;
    
    if (!file_exists($templatePath)) {
        echo "ERROR: Template file not found: {$templatePath}\n";
        continue;
    }
    
    $content = file_get_contents($templatePath);
    if (empty($content)) {
        echo "ERROR: Template file is empty: {$templatePath}\n";
        continue;
    }
    
    $processedContent = processTemplate($content, $replacements);
    
    if (file_put_contents($targetPath, $processedContent)) {
        echo "Created: {$targetFile}\n";
    } else {
        echo "ERROR: Failed to create: {$targetFile}\n";
    }
}

// Create basic CSS and JS files
$cssContent = "/* {$pluginName} Styles */\n";
$jsContent = "// {$pluginName} Scripts\njQuery(document).ready(function($) {\n    // Your code here\n});\n";

file_put_contents($pluginDir . '/assets/css/' . $pluginSlug . '.css', $cssContent);
file_put_contents($pluginDir . '/assets/js/' . $pluginSlug . '.js', $jsContent);

echo "Created: assets/css/{$pluginSlug}.css\n";
echo "Created: assets/js/{$pluginSlug}.js\n";

// Create a basic admin CSS file
$adminCssContent = "/* {$pluginName} Admin Styles */\n";
file_put_contents($pluginDir . '/assets/css/admin.css', $adminCssContent);
echo "Created: assets/css/admin.css\n";

echo "\n=== Plugin Created Successfully ===\n";
echo "Location: {$pluginDir}/\n";
echo "Main File: {$pluginSlug}.php\n";
echo "Namespace: {$namespacePrefix}\\{$namespace}\\Inc\\\n";
echo "Class: {$namespacePrefix}\\{$namespace}\\Inc\\{$namespace}\n";
echo "===================================\n";

echo "\nNext steps:\n";
echo "1. Activate the plugin in WordPress admin\n";
echo "2. Add your custom functionality to inc/classes/class-{$pluginSlug}.php\n";
echo "3. Customize the assets in assets/css/ and assets/js/\n";