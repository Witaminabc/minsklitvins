<?php 

# Пример запроса
# https://api.telegram.org/bot6539797372:AAFciHVDbwSUx9AEoPzQyrq1-ApBrxMJ6Eo/sendMessage?chat_id=-4095388171&text=Hello,%20world!

// Вхожу в контекст ВП чтобы заработал ACF
require_once('../../../../wp-load.php');

// Получаю токен
$token = get_field('order_table_token', 'option');

$restaurant_chat_ids = [];

// Формирую массив, чтобы потом менять ID чатов
if (have_rows('order_table_chat', 'option')) {
	while (have_rows('order_table_chat', 'option')) {
		the_row();

		$cat_rest = get_sub_field('order_table_chat_rest');
		$chat_id = get_sub_field('order_table_chat_id');

		if ($cat_rest && $chat_id !== '0') {
			// Получение значения поля "city_name_restaurant" для данной категории
			$city_name = get_field('city_name_restaurant', 'product_cat_' . $cat_rest);
			// Добавление в массив, где $chat_rest - ключ, $chat_id - значение
			$restaurant_chat_ids[$city_name] = $chat_id;
		}
	}
}

# Меняю ид в зависимости от значения choice_restaurant
$chat_id = isset($restaurant_chat_ids[$choice_restaurant]) ? $restaurant_chat_ids[$choice_restaurant] : '';

# Сборка и отправка сообщения
if ($chat_id) {
	$tittleLine = $tittle ? "<b>" . mb_strtoupper($tittle, 'UTF-8') . "</b>%0A%0A" : "";
	$restaurantLine = $choice_restaurant ? "<b>Ресторан:</b> $choice_restaurant%0A" : "";
	$nameLine = $name ? "<b>Имя:</b> $name%0A" : "";
	$phoneLine = $phone ? "<b>Телефон:</b> $phone%0A" : "";
	$dateLine = $select_date_restaurant ? "<b>Дата в ресторане:</b> $select_date_restaurant%0A" : "";
	$timeLine = $time_restaurant ? "<b>Время прибытия в ресторан:</b> $time_restaurant%0A" : "";
	$commentLine = $comment ? "<b>Комментарий:</b> $comment%0A" : "";
	$personsLine = $number_persons ? "<b>Количество человек:</b> $number_persons%0A" : "";
	$bookingLine = $booking_order_checks ? "<b>Звонить для подтверждения заказа:</b> $booking_order_checks%0A" : "";

	$send_message_tg = str_replace('<br>', '', $tittleLine . $restaurantLine . $nameLine . $phoneLine . $dateLine . $timeLine . $commentLine . $personsLine . $bookingLine);

	# Отправка сообщения
	$fp = fopen("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=html&text={$send_message_tg}", "r");
}

?>