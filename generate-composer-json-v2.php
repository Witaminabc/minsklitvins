<?php
// check-plugins-wpackagist.php
echo "🔍 Проверка плагинов в wpackagist.org...\n";
echo str_repeat("=", 60) . "\n";

// Список плагинов которые ДОЛЖНЫ быть в wpackagist
$plugins_to_check = [
'woocommerce' => 'WooCommerce',
'breadcrumb-navxt' => 'Breadcrumb NavXT',
'classic-editor' => 'Classic Editor',
'custom-post-type-ui' => 'Custom Post Type UI',
'cyr2lat' => 'Cyr-To-Lat',
'loco-translate' => 'Loco Translate',
'post-types-order' => 'Post Types Order',
'duplicate-post' => 'Yoast Duplicate Post',
'tinymce-advanced' => 'Advanced Editor Tools',
'advanced-responsive-video-embedder' => 'ARVE Advanced Responsive Video Embedder',
'flexible-checkout-fields' => 'Flexible Checkout Fields',
'duplicator' => 'Duplicator',
'wptelegram' => 'WP Telegram',
];

foreach ($plugins_to_check as $slug => $name) {
$url = "https://wpackagist.org/search?q={$slug}&type=wordpress-plugin";

// Используем file_get_contents с контекстом
$context = stream_context_create([
'http' => [
'method' => 'GET',
'header' => "User-Agent: Mozilla/5.0\r\n"
]
]);

$html = @file_get_contents($url, false, $context);

if ($html && strpos($html, 'package-name') !== false) {
echo "✅ {$name} ({$slug}) - ДОСТУПЕН в wpackagist\n";
} else {
echo "❌ {$name} ({$slug}) - НЕ НАЙДЕН\n";
}

sleep(1); // Чтобы не блочили
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "📝 Премиум плагины (нужны свои репозитории):\n";
echo "   • Admin Columns Pro\n";
echo "   • Advanced Custom Fields PRO\n";
echo "   • Flexible Checkout Fields PRO\n";
echo "   • Smush Pro\n";
echo "   • Woo Discount Rules PRO\n";
echo "   • YayMail Pro\n";
echo "   • Conditional Discounts for WooCommerce\n";
echo "   • All-in-One WP Migration\n";