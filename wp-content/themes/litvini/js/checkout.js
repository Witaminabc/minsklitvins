
// Чтобы увидеть и отладить серкетик

// jQuery('#billing_country_field, #billing_state_field, #billing__contactless_delivery_field, #billing__inps_banknote_field, #billing__no_calls_order_field, #billing__date_dilevery_field, #billing__time_dilevery_field').show();

// setTimeout(function () {
// 	  jQuery('.shop_table.woocommerce-checkout-review-order-table').hide();
// }, 2000);


jQuery(function($) {

	// Выбираем элемент, за которым будем наблюдать
		var target = $('.page_checkout_content')[0];

		// Конфигурируем наблюдатель
		var observer = new MutationObserver(function(mutations) {
			mutations.forEach(function(mutation) {
				// console.log(mutations);
				height_payment();
			});
		});

		// Настройки конфигурации наблюдателя
		var config = { attributes: true, childList: true, subtree: true };

		// Начинаем наблюдение за элементом и его изменениями
		if (target) {
			observer.observe(target, config);
		}


	$(document).on('click', '.button_qty', function() {
		var input = $(this).parent().find('.qty');
		var input_number = $(this).parent().find('.field_qty b');
		var currentValue = parseFloat(input.val());

		if ($(this).hasClass('plus')) {
			input.val(currentValue + 1);
			input_number.text(currentValue + 1);
		} else if ($(this).hasClass('minus')) {
			if (currentValue > 1) {
				input.val(currentValue - 1);
				input_number.text(currentValue - 1);
			}
		}
	});

	$(document).on('click', '.cart_item .button_qty', function() {
		$(".actions button[name='update_cart']").removeAttr("disabled");
		setTimeout(function () {
			  $(".actions button[name='update_cart']").trigger("click");
		}, 1000);
		
	});

	$(document).ready(function(){
		height_payment();
	});

	function height_payment() {
		var height = $('.page_cart_content').height();
		// var height_payments = $('#payment.woocommerce-checkout-payment').height();
	   
		// var totalHeight = height + height_payments;

		// Устанавливаем значение 'top' с учетом высоты блока
		setTimeout(function() {
			$('#payment.woocommerce-checkout-payment').css('top', height + 'px');
			$('#payment.woocommerce-checkout-payment').fadeIn(100);
			// $('.page_cart_wrapper_height').css('min-height', totalHeight + 'px');
		}, 200);
	}

	$(document).on('change', '#need_change', function() {
		if ($(this).is(':checked')) {
			var height = $('.payment_box_description').outerHeight(); // Высота абсолютно позиционированного элемента
			$('.page_cart_wrapper_height').css('padding-bottom', '300px');
		} else {
			setTimeout(function() {
				$('.page_cart_wrapper_height').css('padding-bottom', '0px');
			}, 100);
		  
		}
	});

	// Вызываем функцию при загрузке, изменении размера элемента или при каком-либо действии, которое может изменить его размер
	

	// Город >>> Область / район
	// Функция для установки значения города в поле billing_state
	function setCityValue() {
		var selectedCity = $('#billing_city_2').find('option:selected').text();
		$('#billing_state').val(selectedCity);
	}

	// Вызываем функцию при загрузке страницы
	setCityValue();

	// Вызываем функцию при изменении значения селекта
	$('#billing_city_2').change(setCityValue);

	// Купюра >>> Купюра
	$(document).on('input', 'input[name="inp_banknote"]', function() {
		var inputVal = $(this).val();
		$('#billing__inps_banknote').val(inputVal);
	});

	//Чекбокс "Не звонить" >>> Не звонить
	$('#order_no_call').prop("checked", false);
	
	function order_no_call() {
		var height = $('.page_cart_content').height();
			
		// Устанавливаем значение 'top' с учетом высоты блока
		setTimeout(function() {
			$('#payment.woocommerce-checkout-payment').css('top', height + 'px');
			
		}, 300);
	}

	// Не звонить - проброс
	$(document).ready(function() {
	   	// Не звонить - проброс
	    function handleOrderNoCallChange() {
	        if ($('#order_no_call').is(':checked')) {
	            $('#billing__no_calls_order').val('Нет');
	        } else {
	            $('#billing__no_calls_order').val('Да');
	        }
	    }

	    // Функция для обработки чекбокса "inp_contactless_delivery"
	    function handleContactlessDeliveryChange() {
	        if ($('#inp_contactless_delivery').is(':checked')) {
	            $('#billing__contactless_delivery').val('Да');
	        } else {
	            $('#billing__contactless_delivery').val('Нет');
	        }
	    }

	    // Привязываем функции к событию изменения чекбоксов
	    $(document).on('change', '#order_no_call', handleOrderNoCallChange);
	    $(document).on('change', '#inp_contactless_delivery', handleContactlessDeliveryChange);

	    // Вызываем функции при загрузке страницы для инициализации состояния
	    handleOrderNoCallChange();
	    handleContactlessDeliveryChange();
	});


	$(document).ready(function() {
		// Функция для проверки выбранной радиокнопки
		function checkSelectedShippingMethod() {
			// Найти выбранную радиокнопку
			var selectedShippingMethod = $('input[name="shipping_method[0]"]:checked');
			
			// Получить значение и id выбранной радиокнопки
			var shippingMethodValue = selectedShippingMethod.val();
			// var shippingMethodId = selectedShippingMethod.attr('id');

			// console.log("Выбранная метод доставки: " + shippingMethodValue + " (ID: " + shippingMethodId + ")");

			var fieldsToShowOrHide = [
				'#billing__adress_title_field', 
				'#billing_address_1_field', 
				'#billing_dom_field', 
				'#billing_corpus_field', 
				'#billing_krartira_field', 
				'#billing_podezd_field', 
				'#billing_etaz_field', 
				'.cart_zone_dilevery',
			];

			// Функция для фильтрации адресов кафе
			function filterCafeAddresses(selectedCity) {
				// Проходим по всем блокам адресов кафе
				$('.choice_restaurant').each(function() {
					var cafeSlug = $(this).data('slug'); // Получаем значение data-slug для каждого кафе
					// Проверяем, совпадает ли data-slug с выбранным городом
					if (cafeSlug === selectedCity) {
						$(this).fadeIn(300); // Показываем адреса кафе выбранного города
					} else {
						$(this).fadeOut(0); // Скрываем остальные адреса
					}
				});
			}

			// Обработчик изменения селекта с городами
			$('#billing_city_2').change(function() {
				filterCafeAddresses($(this).val());
			});

			if (shippingMethodValue == 'local_pickup:2') {
				// alert('Выбран метод доставки: ' + shippingMethodValue);
				// clear_field();
				// setTimeout(function() {
				//     $('tr.contactless_delivery').fadeOut(10);
				// }, 300);

				$('.page_checkout_content .woocommerce-checkout-review-order-table').addClass('active');
				$('.page_checkout_content').addClass('active');
				
				$('shop_table.woocommerce-checkout-review-order-table').css('border-bottom', 'none');
				$(fieldsToShowOrHide.join(', ')).fadeOut(10);
				filterCafeAddresses($('#billing_city_2').val());
				$('.page_checkout_content .choice_restaurant_wrapp').fadeIn(200);
				$('.data_and_time_dilevery p').text('Заказ ко времени');

				$('.data_and_time_speed_title').text('Время самовывоза');

				// setTimeout(function() {
				//     // Код, который выполнится после задержки
				// 	$('#payment_method_cheque').prop("checked", false);
				// 	$('#payment_method_cheque').prop("disabled", true);
				// 	$('#payment_method_cod').prop("checked", true);

				//     }, 1000);


			} else {
				$('.page_checkout_content .woocommerce-checkout-review-order-table').removeClass('active');
				$('.page_checkout_content').removeClass('active');

				$('tr.contactless_delivery').fadeIn();
				$(fieldsToShowOrHide.join(', ')).fadeIn(200);
				$('.page_checkout_content .choice_restaurant_wrapp').fadeOut(10);
				$('.data_and_time_dilevery p').text('Заказ ко времени');
				$('.data_and_time_speed_title').text('Время доставки');

				// setTimeout(function() {
				// 	$('#payment_method_cheque').prop("checked", true);
				// 	$('#payment_method_cheque').prop("disabled", false);
				// 	$('#payment_method_cod').prop("checked", false);
				// }, 1000);

			}

		}

		// Проверка при загрузке страницы
		checkSelectedShippingMethod();

		// Проверка при изменении состояния радиокнопок
		$(document).on('change', 'input[name="shipping_method[0]"]', function() {
			checkSelectedShippingMethod();
		});

		// Проброс адреса кафе в поле "Улица" и отчистка полей
		$('input[name="choice_restaurant"]').change(function() {
			 if ($(this).is(':checked')) { // Проверка, выбрана ли радиокнопка
				// Получаем связанные элементы
				var $label = $('label[for="' + $(this).attr('id') + '"]');
				// var name = $label.find('.name').text().trim();
				var city = $label.find('.city').text().trim();
				var address = $label.find('.adress').text().trim();

				// Формируем строку адреса
				var fullAddress = city + ', ' + address;

				// Вставляем строку адреса в поле для адреса
				$('#billing_address_1').val(fullAddress);

				// Очищаем остальные поля
				$('#billing_dom').val('');
				$('#billing_corpus').val('');
				$('#billing_krartira').val('');
				$('#billing_podezd').val('');
				$('#billing_etaz').val('');
			}
		});

		$(document).ready(function() {

			// Когда меняется дата
				$('#datepickers').datepicker({
					onSelect: function(dateText) {
						// console.log("Выбранная дата: ", dateText);
						$('#billing__date_dilevery').val(dateText);
					}
				});

				// Когда меняется время
				$(document).on('input', 'input[name="time_dileverys"]', function() {
					var timeValue = $(this).val();
					$('#billing__time_dilevery').val(timeValue);
				});
		});



			// Когда меняется время
			$(document).on('input', 'input[name="time_dileverys"]', function() {
				var timeValue = $(this).val(); // Получаем значение времени
				$('#billing__time_dilevery').val(timeValue); // Устанавливаем это значение в поле для времени доставки
			});
		});








	$(document).ready(function(){
	  $('input[name="time_dileverys"]').mask('00:00', {
		onComplete: function(cep) {
		  var hours = parseInt(cep.substring(0, 2), 10);
		  var minutes = parseInt(cep.substring(3, 5), 10);

		  // If hours are less than 08 or greater than 22, reset the field
		  if (hours < 8 || hours > 22 || (hours == 22 && minutes > 0)) {
			this.value = '';
		  }
		},
		placeholder: "__:__"
	  });
	});


	$(function() {
	  var russianMonthsGenitive = [
		"Января", "Февраля", "Марта", "Апреля", "Мая", "Июня",
		"Июля", "Августа", "Сентября", "Октября", "Ноября", "Декабря"
	  ];

	  $.datepicker.setDefaults($.datepicker.regional['ru']);

	  $("#datepickers").datepicker({
		dateFormat: 'dd MM yy', // This format is used internally by the datepicker
		minDate: 0,
		firstDay: 1,
		onSelect: function(dateText, inst) {
		  // Extract the month number from the selected date
		  var monthNum = inst.selectedMonth;
		  // Replace the month name with the genitive case
		  var dateParts = dateText.split(' ');
		  dateParts[1] = russianMonthsGenitive[monthNum];
		  // Join the parts back and set the value of the input
		  var formattedDate = dateParts.join(' ');
		  $(this).val(formattedDate);
		  $('#billing__date_dilevery').val(formattedDate);
		}
	  }).datepicker("setDate", new Date()); // Set the initial value to today's date

	  // Format today's date on initial load
	  var today = new Date();
	  var formattedToday = today.getDate() + ' ' + russianMonthsGenitive[today.getMonth()] + ' ' + today.getFullYear();
	  $("#datepickers").val(formattedToday);

		// Отчистка и восстановление полей и скрытых полей при смене чекбокса
		$(document).ready(function(){
			// Переменные для хранения предыдущих значений
			var previousDate = formattedToday;
			var previousTime = '';
			var hiddenTime = '';
			

			// Отслеживаем изменение состояния чекбокса
			$('#inp_data_and_time_dilevery').change(function() {
				if($(this).is(':checked')) {
					// Если чекбокс выбран, возвращаем сохранённые значения
					$('#datepickers').val(previousDate);
					$('input[name="time_dileverys"]').val(previousTime);
					$('#billing__date_dilevery').val(previousDate);
					$('#billing__time_dilevery').val(hiddenTime);
					$('#inp_data_and_time_speen').prop("checked", false);

				} else {
					// Сохраняем текущие значения и очищаем поля
					previousDate = $('#datepickers').val();
					previousTime = $('input[name="time_dileverys"]').val();
					hiddenTime = $('#billing__time_dilevery').val();
					$('#billing__date_dilevery').val('');
					$('#billing__time_dilevery').val('');
					$('#datepickers').val('');
					$('input[name="time_dileverys"]').val('');
				}
			});

			$('#inp_data_and_time_speen').change(function() {
				if($(this).is(':checked')) {
					$('#inp_data_and_time_dilevery').prop("checked", false);
					// Сохраняем текущие значения и очищаем поля
					previousDate = $('#datepickers').val();
					previousTime = $('input[name="time_dileverys"]').val();
					hiddenTime = $('#billing__time_dilevery').val();
					$('#billing__date_dilevery').val('Чем быстрее, тем лучше');
					$('#billing__time_dilevery').val('');
					$('#datepickers').val('');
					$('input[name="time_dileverys"]').val('');
				}
			});
		});

	});


});

