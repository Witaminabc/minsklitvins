<?php 

// Файлы phpmailer
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
	if (isset($_POST['tittle'])) {$tittle = $_POST['tittle'];}
	if (isset($_POST['name'])) {$name = $_POST['name'];}
	if (isset($_POST['phone'])) {$phone = $_POST['phone'];}
	if (isset($_POST['select_date_restaurant'])) {$select_date_restaurant = $_POST['select_date_restaurant'];}
	if (isset($_POST['time_restaurant'])) {$time_restaurant = $_POST['time_restaurant'];}
	if (isset($_POST['comment'])) {$comment = $_POST['comment'];}
	if (isset($_POST['number_persons'])) {$number_persons = $_POST['number_persons'];}
	if (isset($_POST['choice_restaurant'])) {$choice_restaurant = $_POST['choice_restaurant'];}

	if (isset($_POST['booking_order_checks'])) {
			$booking_order_checks = 'Нет';
	} else {
			$booking_order_checks = 'Да';
	}


	if (isset($_SERVER['HTTP_REFERER'])) {$refer = $_SERVER['HTTP_REFERER'];}
		else if (isset($_SERVER['REQUEST_URI'])) {$refer = $_SERVER['REQUEST_URI'];}
		else if (isset($_SERVER['QUERY_STRING'])) {$refer = $_SERVER['QUERY_STRING'];}
		else if (isset($_SERVER['argv'])) {$refer = $_SERVER['argv'][0];}
		if (empty($refer) || $refer == '/'){
			$refer = $_SERVER['HTTP_HOST'] . ' (прямая ссылка или рефер не определен)';
		}

	// Массив для вырезания символов
	$start_http = array("http://", "https://");

	// Вырезаю символы из ссылки
	$refer = str_replace($start_http, "", $refer);
 
	if (!empty($name)) {
		$line_name = "
		<tr style='white-space: pre;'>
			<td style='background:#F2F2F2;'>Имя:</td>
			<td>$name</td>
		</tr>";
	} else {
		$line_name = "";
	}

	if (!empty($phone)) {
		$line_phone = "
		<tr style='white-space: pre;'>
			<td style='background:#F2F2F2;'>Телефон:</td>
			<td>$phone</td>
		</tr>";
	} else {
		$line_phone = "";
	}

	if (!empty($select_date_restaurant)) {
		$line_select_date_restaurant = "
		<tr style='white-space: pre;'>
			<td style='background:#F2F2F2;'>Дата:</td>
			<td>$select_date_restaurant</td>
		</tr>";
	} else {
		$line_select_date_restaurant = "";
	}

	if (!empty($time_restaurant)) {
		$line_time_restaurant = "
		<tr style='white-space: pre;'>
			<td style='background:#F2F2F2;'>Время прибытия в ресторан:</td>
			<td>$time_restaurant</td>
		</tr>";
	} else {
		$line_time_restaurant = "";
	}
	
	if (!empty($comment)) {
		$line_comment = "
		<tr style='white-space: pre;'>
			<td style='background:#F2F2F2;'>Комментарий:</td>
			<td>$comment</td>
		</tr>";
	} else {
		$line_comment = "";
	}

	if (!empty($number_persons)) {
		$line_number_persons = "
		<tr style='white-space: pre;'>
			<td style='background:#F2F2F2;'>Количество человек:</td>
			<td>$number_persons</td>
		</tr>";
	} else {
		$line_number_persons = "";
	}

	if (!empty($choice_restaurant)) {
		$line_choice_restaurant = "
		<tr style='white-space: pre;'>
			<td style='background:#F2F2F2;'>Ресторан:</td>
			<td>$choice_restaurant</td>
		</tr>";
	} else {
		$line_choice_restaurant = "";
	}

	if (!empty($booking_order_checks)) {
		$line_booking_order_checks = "
		<tr style='white-space: pre;'>
			<td style='background:#F2F2F2;'>Звонить для подтверждения заказа:</td>
			<td>$booking_order_checks</td>
		</tr>";
	} else {
		$line_booking_order_checks = "";
	}

	$send_messege = "<table border='1' cellpadding='10' cellspacing='0'>
						<tr>
							<th style='background:#EEEEEE; text-align:left;'>Параметр</th>
							<th  style='text-align:left;'>Значение</th>
						</tr>
						<tr>
							<td style='background:#EEEEEE;'>Тема:</td>
							<td>$tittle</td>
						</tr>
						$line_choice_restaurant
						$line_name
						$line_phone
						$line_select_date_restaurant
						$line_time_restaurant
						$line_comment
						$line_number_persons
						$line_booking_order_checks
						<tr>
							<td style='background:#EEEEEE;'>Refer:</td>
							<td style='word-break: break-all;'>$refer</td>
						</tr>
					</table>";

// Отправка в ТГ
 require_once('order_table_tg.php');

$mail = new PHPMailer\PHPMailer\PHPMailer();
try {
		$msg = "ok";
		$mail->isSMTP();   
		$mail->CharSet = "UTF-8";                                          
		$mail->SMTPAuth   = true;
		// Настройки вашей почты
		$mail->Host       = 'ssl://smtp.yandex.com'; // SMTP сервера GMAIL
		$mail->Username   = 'exocs.ex@yandex.ru'; // Логин на почте
		$mail->Password   = 'wacoiexceozkcgnw'; // Пароль на почте
		$mail->SMTPSecure = 'tls';
		$mail->Port       = 465;
		$mail->setFrom('exocs.ex@yandex.ru', 'Заявка с сайта - Литвины'); // Адрес самой почты и имя отправителя
		// Получатель письма
		// $mail->addAddress('igorsilin207@gmail.com');
		$mail->addAddress('terra.dostavka@gmail.com');
		$mail->addAddress('exocs.ex@yandex.ru');

		// Само письмо
		$mail->isHTML(true);
		$mail->Subject = 'Заявка с сайта - Литвины';
		$mail->Body    = $send_messege;

// Проверяем отравленность сообщения
if ($mail->send()) {
		echo "$msg";
} else {
echo "Сообщение не было отправлено. Неверно указаны настройки вашей почты";
}
} catch (Exception $e) {
		echo "Сообщение не было отправлено. Причина ошибки: {$mail->ErrorInfo}";
}


} else {
	// Ошибка! Допустим только AJAX запрос!
}

?>