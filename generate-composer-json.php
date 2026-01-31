<?php
// generate-composer-json-windows.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Получаем список плагинов
$plugins_output = shell_exec('wp plugin list --fields=name,title,version,status --format=json');
$plugins = json_decode($plugins_output, true);

// Конфиг composer.json
$composer = [
    'name' => 'my-project/wordpress',
    'description' => 'WordPress project with managed plugins',
    'type' => 'project',
    'repositories' => [
        [
            'type' => 'composer',
            'url' => 'https://wpackagist.org'
        ]
    ],
    'require' => [
        'johnpbloch/wordpress' => '^6.0',
        'composer/installers' => '^2.0'
    ],
    'extra' => [
        'installer-paths' => [
            'wp-content/plugins/{$name}/' => ['type:wordpress-plugin'],
            'wp-content/themes/{$name}/' => ['type:wordpress-theme']
        ],
        'wordpress-install-dir' => 'wp'
    ],
    'config' => [
        'allow-plugins' => [
            'johnpbloch/wordpress-core-installer' => true,
            'composer/installers' => true
        ]
    ]
];

$not_found = [];
$found_count = 0;

echo "Поиск плагинов в репозиториях...\n\n";

foreach ($plugins as $plugin) {
    $slug = $plugin['name'];
    $current_version = $plugin['version'];
    $package_name = "wpackagist-plugin/{$slug}";

    echo "🔍 {$plugin['title']}... ";

    // Проверяем существование через composer show (Windows-совместимый способ)
    $output = shell_exec("composer show {$package_name} --all 2>&1");

    if (strpos($output, 'versions') !== false) {
        // Парсим доступные версии (для Windows)
        $lines = explode("\n", $output);
        $versions_line = '';

        foreach ($lines as $line) {
            if (strpos($line, 'versions') === 0) {
                $versions_line = $line;
                break;
            }
        }

        if (!empty($versions_line)) {
            // Извлекаем версии
            $parts = explode(':', $versions_line);
            if (count($parts) > 1) {
                $versions_str = trim($parts[1]);
                $versions = array_map('trim', explode(',', $versions_str));

                // Ищем совпадающую версию
                $found_version = null;
                foreach ($versions as $version) {
                    // Очищаем версию от нечисловых символов
                    $clean_current = preg_replace('/[^0-9.]/', '', $current_version);
                    $clean_check = preg_replace('/[^0-9.]/', '', $version);

                    if (version_compare($clean_check, $clean_current, '==')) {
                        $found_version = $version;
                        break;
                    }
                }

                if ($found_version) {
                    $composer['require'][$package_name] = $found_version;
                    echo "✅ добавлен (версия: {$found_version})\n";
                    $found_count++;
                } else {
                    // Берем последнюю версию
                    $latest = end($versions);
                    $composer['require'][$package_name] = $latest;
                    echo "⚠️  версия {$current_version} не найдена, добавлена {$latest}\n";
                    $found_count++;
                }
            }
        }
    } else {
        echo "❌ не найден\n";
        $not_found[] = [
            'name' => $plugin['title'],
            'slug' => $slug,
            'version' => $current_version
        ];
    }
}

// Сохраняем composer.json
file_put_contents('composer.json', json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

echo "\n" . str_repeat("=", 60) . "\n";
echo "📊 Результаты:\n";
echo "✅ Найдено в wpackagist: {$found_count} плагинов\n";
echo "❌ Не найдено: " . count($not_found) . " плагинов\n";

if (!empty($not_found)) {
    echo "\nНе найденные плагины:\n";
    foreach ($not_found as $plugin) {
        echo "  - {$plugin['name']} ({$plugin['slug']}) v{$plugin['version']}\n";
    }
}

echo "\n📁 Файл composer.json создан!\n";