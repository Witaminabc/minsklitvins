jQuery(function($) {

	// СТИЛИЗОВАННЫЙ СЕЛЕКТ

	// Обработчик для открытия/закрытия опций
	$(document).on('click', function(e) {
		var $customSelects = $('.custom-selected');
		$customSelects.each(function() {
			var $customSelectTop = $(this).find('.custom-select-selected');
			var $options = $(this).find('.options');

			if ($.contains(this, e.target)) {
				if ($customSelectTop.is(e.target) || $customSelectTop.has(e.target).length > 0) {
					$options.toggleClass('open');
					$customSelectTop.toggleClass('active');
				}
			} else {
				$options.removeClass('open');
				$customSelectTop.removeClass('active');
			}
		});
	});

	// Обработчик для выбора опции и генерации события change
	$('.custom-selected .options').on('click', 'li', function() {
		var $selectedOption = $(this).closest('.custom-selected').find('.selected-option');
		var $hiddenInput = $(this).closest('.select_wrapp').find('.selected-value');

		$selectedOption.text($(this).text());
		$hiddenInput.val($(this).data('value'));

		// Закрыть выпадающий список
		$(this).parent().removeClass('open');
		$(this).closest('.custom-selected').find('.custom-select-selected').removeClass('active');

		// Генерируем событие change для скрытого инпута
		$hiddenInput.trigger('change');
	});


	// ОСелект в оформлении заказ
	$(document).on('click', function(e) {
		var $customSelects = $('.custom-selected_time');
		$customSelects.each(function() {
			var $customSelectTop = $(this).find('.custom-select-selected_time');
			var $options = $(this).find('.options_time');

			if ($.contains(this, e.target)) {
				if ($customSelectTop.is(e.target) || $customSelectTop.has(e.target).length > 0) {
					$options.toggleClass('open');
					$customSelectTop.toggleClass('active');
				}
			} else {
				$options.removeClass('open');
				$customSelectTop.removeClass('active');
			}
		});
	});

	// Обработчик для выбора опции и генерации события change
	$('.custom-selected_time .options_time').on('click', 'li', function() {
		var $selectedOption = $(this).closest('.custom-selected_time').find('.selected-option_time');
		var $hiddenInput = $(this).closest('.select_wrapp_time').find('.selected-value_time');

		$selectedOption.text($(this).text());
		$hiddenInput.val($(this).data('value'));

		// Закрыть выпадающий список
		$(this).parent().removeClass('open');
		$(this).closest('.custom-selected_time').find('.custom-select-selected_time').removeClass('active');

		// Генерируем событие change для скрытого инпута
		// $hiddenInput.trigger('change');

		// Когда меняется время
		var timeValue = $('input[name="time_dileverys"]').val();
		$('#billing__time_dilevery').val(timeValue);
	});

	//________________________________________________________________________

	$(window).scroll(function() {
		if($(this).scrollTop() >= 70) {
			$('header').addClass('stickytop');
		}
		else{
			$('header').removeClass('stickytop');
		}
	});

	if($(this).scrollTop() >= 70) {
		$('header').addClass('stickytop');
	}
	else{
		$('header').removeClass('stickytop');
	}
	
	// Toggle classes on button click
	$('.nav_call_btn').click(function() {
		$(this).toggleClass('active');
		$('.nav_call_content').toggleClass('open');
	});

	// Clicking outside the .h_nav_call div
	$(document).click(function(event) {
		var clickInside = $(event.target).closest('.h_nav_call').length;
		if (!clickInside) {
			$('.nav_call_content').removeClass('open');
			$('.nav_call_btn').removeClass('active');
		}
	});

	$('[data-fancybox]').fancybox({
		animationEffect: "zoom-in-out"
	});

	$('a[href^="#"').click(function(){
		 var target = $(this).attr('href');
		 $('html, body').animate({scrollTop: $(target).offset().top -90 }, 800);
		 return false;
	});


	$('.open_menu').click(function() {
		$('.menu_mobile').toggleClass('open');
	});

	$('.menu_mobile a[href^="#"').click(function(){
		 var target = $(this).attr('href');
		 $('.menu_mobile').removeClass('open');
		 setTimeout(function() {
				$('html, body').animate({scrollTop: $(target).offset().top -90 }, 800);
		 }, 1000);
		 
		 return false;
	});

	$('.btn_souvenirs_all').click(function() {
		$(this).fadeOut(10);
		$('.catalog_souvenirs .product_item_wrapp').fadeIn(150);
	});


	var owl_pnew = $(".carousel_review");
		owl_pnew.owlCarousel({
		autoplay: false,
		autoplayHoverPause: true,
		loop: false,
		margin: 24,
		nav:true,
		navText: ["<span class='owl_left'></span>", "<span class='owl_rigth'></span>"],
		smartSpeed: 600,
		responsive:{
				320:{
					autoWidth:true,
					items:3
				},
				500:{
					autoWidth:true,
					items:3
				},
				640:{
					autoWidth:true,
					items:3
				},
				768:{
					autoWidth:true,
					items:3
				},
				992:{
					autoWidth:true,
					items:3
				},
				1140:{
					autoWidth:true,
					items:3
				},
				1200:{
					autoWidth:true,
					items:4
				},
				1601:{
					autoWidth:true,
					items:4
				}
		}
	});

	$(".review_next").click(function(){
		owl_pnew.trigger("next.owl.carousel");
	});
	$(".review_prev").click(function(){
		owl_pnew.trigger("prev.owl.carousel");
	});

	$('.btn_all_reviews').click(function(){
			var $button = $(this);
			var $wrapper = $(this).parents('.review_item').find('.reviews_desc_height');
			
			$wrapper.toggleClass('open');
			
			if ($wrapper.hasClass('open')) {
					$button.text('Свернуть');
			} else {
					$button.text('Развернуть');
			}
	});


	$(document).ready(function($) {
			$('#commentform').submit(function(e) {
					e.preventDefault();
					var commentData = $(this).serialize();

					$.ajax({
							type: 'POST',
							url: $(this).attr('action'),
							data: commentData,
							success: function(response){
								$('#commentform')[0].reset();
								$(".modal_review").modal('hide');
								setTimeout(function() {
									$(".modal_review_thaks").modal('show');
									
								}, 100);
								setTimeout(function() {
									$(".modal_review_thaks").modal('hide');
									
								}, 5000);
									// $('#comment-form').append('<p>Ваш комментарий отправлен на модерацию.</p>');
							},
							error: function(){
									// $('#comment-form').append('<p>Произошла ошибка при отправке комментария.</p>');
							}
					});
			});
	});


	$(document).ready(function($) {
			// При клике на кнопку таба
			$('.contacts_nav button').click(function() {
					// Убираем класс 'active' у всех кнопок табов
					$('.contacts_nav button').removeClass('active');
					// Добавляем класс 'active' только к текущей кнопке
					$(this).addClass('active');

					// Получаем значение атрибута 'data-target-tab' текущей кнопки
					var targetTab = $(this).data('target-tab');

					// Скрываем все вкладки
					$('.contacts_tabs_item').hide();

					// Показываем только выбранную вкладку с анимацией
					$('#' + targetTab).fadeIn();
			});

			// По умолчанию показываем первую вкладку
			$('.contacts_nav button:first').click();
	});

	$(document).ready(function() {
			// Check if the 'body' tag has the 'body_inner' class
			if ($('body').hasClass('body_inner')) {
				 $('.h_menu a[href^="#"]').each(function() {
						$(this).attr('href', '/' + $(this).attr('href'));
				 });
			}
	});


	// $('input[name="phone"]').mask("+375 (99) 999-99-99");

	$(document).ready(function(){
		$('input[name="time_restaurant"]').mask('00:00', {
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

		$("#datepicker").datepicker({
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
			}
		}).datepicker("setDate", new Date()); // Set the initial value to today's date

		// Format today's date on initial load
		var today = new Date();
		var formattedToday = today.getDate() + ' ' + russianMonthsGenitive[today.getMonth()] + ' ' + today.getFullYear();
		$("#datepicker").val(formattedToday);
	});
	

	$('.form_order_table').submit(function() {
			var form = $(this);

			// Hide the order modal
			$('.modal_order_table').modal('hide');

			// Show the thank you modal after 500ms and then hide it after 5 seconds
			setTimeout(function () {
					$('.modal_order_thaks').modal('show');
			}, 500);
			// setTimeout(function () {
			// 		$('.modal_order_thaks').modal('hide');
			// }, 5000);

			// Perform the AJAX request
			$.ajax({
					url: '/wp-content/themes/litvini/php/mail.php', 
					type: 'POST', 
					contentType: false, 
					processData: false, 
					data: new FormData(this), 
					success: function(msg) {
							// Reset the form fields
							form[0].reset();
							// Example of reaching a goal in Yandex.Metrica
							// ym(95155141,'reachGoal','app_site');
							// window.location.href = '/wp-content/themes/litvini/php/mail.php';
					}
			});

			// Prevent the default form submission
			return false;
	});

	$(document).ready(function($) {
		// Toggle 'open' class on .mini_cart or redirect based on screen width
		$('.h_cart').on('click', function(e) {
			// Проверяем ширину экрана
			if ($(window).width() < 689) {
				// Проверяем, пуста ли мини-корзина
				if ($('.mini_cart').is(':empty') || !$('.mini_cart').find('.woocommerce-mini-cart').length) {
					// Если мини-корзина пуста, открываем ее
					e.stopPropagation(); // Предотвращаем всплытие события
					$('.mini_cart').toggleClass('open');
				} else {
					// Если в мини-корзине есть товары, перенаправляем на страницу корзины
					window.location.href = '/checkout'; // Обновите URL на ваш URL страницы корзины
				}
			} else {
				// Если ширина экрана больше 689px, открываем/закрываем мини-корзину
				e.stopPropagation(); // Предотвращаем всплытие события
				$('.mini_cart').toggleClass('open');
			}
		});

		// Remove 'open' class from .mini_cart when clicking outside .h_cart_content
		$(document).on('click', function(e) {
			if (!$(e.target).closest('.h_cart_content').length) {
				$('.mini_cart').removeClass('open');
			}
		});
	});


	$(document).ready(function($) {
		 // Update quantity on minus button click
		 $('body').on('click', '.woocommerce-mini-cart-item .minus', function() {
				 var cart_item_key = $(this).data('cart_item_key');
				 var currentVal = parseInt($('span.quantity', $(this).parent()).text());
				 if (currentVal > 1) {
						 updateQuantity(cart_item_key, currentVal - 1);
				 }
		 });

		 // Update quantity on plus button click
		 $('body').on('click', '.woocommerce-mini-cart-item .plus', function() {
				 var cart_item_key = $(this).data('cart_item_key');
				 var currentVal = parseInt($('span.quantity', $(this).parent()).text());
				 updateQuantity(cart_item_key, currentVal + 1);
		 });

		 // Function to update quantity
		 function updateQuantity(cart_item_key, new_quantity) {
				 $.ajax({
						 type: 'POST',
						 url: ajax_object.ajax_url,
						 data: {
								 action: 'update_mini_cart_quantity',
								 cart_item_key: cart_item_key,
								 new_quantity: new_quantity
						 },
						 success: function(response) {
							$('.widget_shopping_cart_content').html(response);
						 }
				 });
		 }
	});

	//________________________________________________________________________

	// Функция сохранения выбора селекта
function saveSelection(text, value, checkboxState) {
    var checkboxState = checkboxState ? 'true' : undefined;

    $.ajax({
        url: ajax_object.ajax_url,
        type: 'POST',
        data: {
            'action': 'save_cafe_address',
            'cafe_address': text,
            'cafe_slug': value,
            'checkbox_state': checkboxState,
            'security': ajax_object.ajax_nonce
        },
        success: function(response) {
            if (response.success) {
                console.log('Успешно: ', response.data);
                // Сохраняем cafe_slug в сессионном хранилище
                sessionStorage.setItem('cafeSlug', value);
            } else {
                console.error('Ошибка: ', response.data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Проблема при сохранении выбора: ', status, error);
        }

    });
}

// Применение cafe_slug к элементу <body>
function applyCafeSlugToBody() {
    var cafeSlug = sessionStorage.getItem('cafeSlug');
	$('body').removeClass('grodno');
	$('body').removeClass('minsk');
    if (cafeSlug === 'grodno') {
		$('body').removeClass('minsk');
        $('body').addClass('grodno');
    } else if (cafeSlug === 'minsk') {
		$('body').removeClass('grodno');
        $('body').addClass('minsk');
    }
}

$(document).on('click', '.options li', function() {
    var LiText = $(this).text();
    var LiValue = $(this).data('value');
    var checkboxState = 'true';

    $('body').addClass(LiValue);
    saveSelection(LiText, LiValue, checkboxState);
});

$(document).ready(function() {
    // Применяем cafe_slug к <body> при загрузке страницы
    applyCafeSlugToBody();

	$(document).on('click', '.custom-select-selected', function() {
		$('body').removeClass('minsk');
		$('body').removeClass('grodno');
	});

    $(document).on('click', '.btn_city_edit', function() {
        $('.btn_city_edit').removeClass('active');
        $(this).addClass('active');
    });

    function updateSelectedOptionFromCookies() {
        var CafeAddress = $.cookie('CafeAddress');
        var CafeSlug = $.cookie('CafeSlug');
        $hiddenInput = $('.selected-value');

        $('.main_promo_select .selected-option').text(CafeAddress);
        $('.main_promo_select .selected-value').val(CafeSlug);
        // Генерируем событие change для скрытого инпута
        $hiddenInput.trigger('change');
    }

    if ($(".modal_select_city").length > 0) {
        $(".modal_select_city").modal('show');

        $(document).on('click', '.select-city', function() {
            $(".modal_select_city").modal('hide');

            var LiText = $('.btn_city_edit.active').attr('data-address');
            var LiValue = $('.btn_city_edit.active').attr('data-slug');

            // Получаем состояние чекбокса
            var checkboxState = $('.modal_select_city .def_choice').is(':checked');

            // Передаем состояние чекбокса в функцию saveSelection
            saveSelection(LiText, LiValue, checkboxState);

            setTimeout(function() {
                updateSelectedOptionFromCookies();
            }, 1000);

            setTimeout(function() {
                $('.catalog_nav li:first-child .btn_filter_cats').addClass('active');
                // Применяем cafe_slug к <body> после выбора города
                applyCafeSlugToBody();
            }, 500);
        });
    }
});


	// $(document).ready(function() {

	// 	function updateSelectedOptionFromCookies() {
	// 		var CafeAddress = $.cookie('CafeAddress');
	// 		var CafeSlug = $.cookie('CafeSlug');
	// 		$hiddenInput = $('.selected-value');

	// 		$('.main_promo_select .selected-option').text(CafeAddress);
	// 		$('.main_promo_select .selected-value').val(CafeSlug);
	// 		// Генерируем событие change для скрытого инпута
	// 		$hiddenInput.trigger('change');
	// 	}

	// 	if ($(".modal_select_city").length > 0) {
	// 		$(".modal_select_city").modal('show');

	// 		$(document).on('click', '.select-city', function() {
	// 			$(".modal_select_city").modal('hide');

	// 			var LiText = $('.btn_city_edit.active').attr('data-address');
	// 			var LiValue = $('.btn_city_edit.active').attr('data-slug');

	// 			// Получаем состояние чекбокса
	// 			var checkboxState = $('.modal_select_city .def_choice').is(':checked');

	// 			// Передаем состояние чекбокса в функцию saveSelection
	// 			saveSelection(LiText, LiValue, checkboxState);


	// 			setTimeout(function() {
	// 				updateSelectedOptionFromCookies();
	// 			}, 1000);

	// 			setTimeout(function() {
	// 				$('.catalog_nav li:first-child .btn_filter_cats').addClass('active');
	// 			}, 500);
	// 		});

	// 	}

		
	// });

	// Функция фильтрации продуктов
	function filterProducts(slugAddress, slugMenu, slugMenuName, delActive) {
			$.ajax({
					url: ajax_object.ajax_url, // Путь к обработчику AJAX
					type: 'POST',
					data: {
							'action': 'filter_products', // Название действия
							'slug_menu': slugMenu, // Слаг категории
							'slug_address': slugAddress,
							'security': ajax_object.ajax_nonce
					},
					success: function(response) {
							// Предполагается, что сервер возвращает объект JSON с двумя полями: 'productsHTML' и 'categoriesHTML'
							var catalogProduct = $('.catalog_product');
							var catName = $('.cat-name');
							var catalogNav = $('.catalog_nav');

							if (response.productsHTML && response.categoriesHTML) {
								catName.add(catalogProduct).fadeOut(200, function() {
									// Обновляем контент
									catalogProduct.html(response.productsHTML);
									catalogNav.html(response.categoriesHTML);
									catName.text(slugMenuName);

									if (!delActive) {
										$('.catalog_nav .active').removeClass('active');
									}
									
									$('button[data-slug="'+slugMenu+'"]').addClass('active');

									catalog_time = $('.catalog_time');

									inform_all = $('.inform_all');
									inform_lunch = $('.inform_lunch');

									catalog_informer = $('.catalog_informer');

									if(slugMenu == 'lunch-menu'){
										catalog_time.removeClass('active');
										inform_lunch.addClass('active');
										catalog_informer.fadeIn(200);
									} else{
										catalog_time.removeClass('active');
										inform_all.addClass('active');
										catalog_informer.fadeOut(0);
									}

									$('catalog_product').find('[data-fancybox]').fancybox({
										animationEffect: "zoom-in-out"
									});

									catName.add(catalogProduct).fadeIn(200);
								});
							}


							// // Меняю информеры в зависимости от категории меню по умолчанию
							// if (slugMenu == defaultCat.Slug) {
							// 	$('.catalog_time').removeClass('active');
							// 	$('.inform_lunch').addClass('active');
							// } else{
							// 	$('.catalog_time').removeClass('active');
							// 	$('.inform_all').addClass('active');
							// }
					},
					error: function(jqXHR, textStatus, errorThrown) {
							console.error('Ошибка AJAX запроса: ' + textStatus);
					}
			});
	}


	// Функция анимации фильтрации продуктов
	// function animateFilteringProducts(slugAddress, slugMenu, slugMenuName, delActive) {
	// 		var $catalogProduct = $('.catalog_product');
	// 		var $catName = $('.cat-name');

	// 		$catName.add($catalogProduct).fadeOut(200);
	// 		filterProducts(slugAddress, slugMenu, slugMenuName, delActive);
	// 		$catName.add($catalogProduct).fadeIn(200);
	// }

	// Обработчик клика, использующий делегирование для динамически добавляемых элементов
	$('.catalog_nav').on('click', '.btn_filter_cats', function() {
			var slugMenu = $(this).data('slug');
			var slugAddress = $('.main_promo_select .selected-value').val();
			var slugMenuName = $(this).find('.name').text();
			var delActive = false;

			slugMenuName = slugMenuName === 'Все' ? 'Все блюда' : slugMenuName;

			filterProducts(slugAddress, slugMenu, slugMenuName, delActive);
	});

	// Слушаю поле селект для применения фильтра продуктов
	$('.selected-value').change(function() {
			var slugAddress = $(this).val();
			var slugMenu = defaultCat.Slug; // Передаю из function.php
			var slugMenuName = defaultCat.Name; // Передаю из function.php
			var delActive = true;

			slugMenuName = slugMenu === 'menu' ? 'Все блюда' : slugMenuName;

			filterProducts(slugAddress, slugMenu, slugMenuName, delActive);

	});

});

jQuery(document).ready(function($) {

 // Замените 'body' на более близкий статический родительский элемент, если возможно
	$('.catalog_product, .catalog_souvenirs').on('click', '.single_add_to_cart_button', function(e) {
		e.preventDefault(); // Предотвратить стандартную отправку формы

		var cart = $('.h_cart'); // Выберите иконку вашей корзины
		var imgtodrag = $(this).closest('.product_item'); // Найти карточку товара

		if (imgtodrag.length) {
			var imgOffset = imgtodrag.offset(); // Начальное положение карточки товара
			var originalHeight = imgtodrag.outerHeight();
			var originalWidth = imgtodrag.outerWidth();
			var cartOffset = cart.offset(); // Положение иконки корзины
			var cartHeight = cart.outerHeight();
			var cartWidth = cart.outerWidth();

			var imgclone = imgtodrag.clone()
				.offset({
					top: imgOffset.top,
					left: imgOffset.left
				})
				.css({
					'opacity': '1',
					'position': 'absolute',
					'height': originalHeight, 
					'width': originalWidth,
					'z-index': '1000',
					'transform': 'scale(1)',
					'border-radius': '40px',
					'transition': 'transform 2s ease, opacity 2s ease, box-shadow 0.5s ease'
				})
				.appendTo($('body'))
				// Эффект вспышки
				.css({
					'border-radius': '40px',
					'box-shadow': '0 0 10px 10px white',
					'transform': 'scale(1.1)',
					'transition': 'transform 2s ease, opacity 2s ease, box-shadow 0.5s ease'
				});

			setTimeout(function() {
				imgclone
					.animate({
						// Перемещение к иконке корзины с учётом размеров
						top: cartOffset.top + cartHeight/2 - originalHeight/2 + 80,
						left: cartOffset.left + cartWidth/2 - originalWidth/2 + 0
					}, 1000, 'swing')
					.css({
						// Пропорциональное уменьшение и плавное исчезновение
						'transform': 'scale(0.001)',
						'opacity': '0',
						'border-radius': '40px',
						'box-shadow': 'none' // Убрать вспышку
					});
			}, 150); // Длительность эффекта вспышки

			setTimeout(function(){
				imgclone.detach(); // Удалить клонированную карточку после анимации
			}, 1000);
		}
	});



	$(document).ready(function($){
		var loading = false;
		var page = 1;
		var maxPages = $('#load-more-button').data('maxpage');

		$('#load-more-button').on('click', function(){
				if (!loading) {
						loading = true;
						var button = $(this);
						button.text('Загрузка...');

						$.ajax({
								url: ajax_object.ajax_url,
								type : 'POST',
								data : {
										page : page,
										action : "load_more_posts",
										'security': ajax_object.ajax_nonce
								},
								success : function(response){
										button.text('Показать еще');
										loading = false;
										page++;

										if (response.trim() == '') {
												button.hide();
										} else {
												var newPosts = $(response).hide();
												$('.posts-container').append(newPosts);
												newPosts.fadeIn();
										}

										// Если мы на последней странице
										if (page == maxPages) {
												button.hide(); // Скрываем кнопку на предпоследней странице
										}
								},
								error : function(response){
										console.log(response);
								},
						});
				}
		});
});


	$(document).ready(function(){
			var $window = $(window);
			var $parallaxContainer = $('.main_interior_container');
			var $parallaxItems = $('.parallax-item');

			// Проверка на наличие необходимых элементов
			if (!$parallaxContainer.length || !$parallaxItems.length) {
				return;
			}

			// Проверяем, есть ли необходимые элементы на странице
			if ($parallaxContainer.length && $parallaxItems.length) {

					$window.scroll(function() {
							var windowTop = $window.scrollTop();
							var containerTop = $parallaxContainer.offset().top;
							var containerHeight = $parallaxContainer.height();

							// Активируем параллакс только когда контейнер находится на расстоянии 120px от верха экрана
							if(windowTop > containerTop - 120) {
									$parallaxItems.each(function(){
											var $this = $(this);
											var speed = $this.data('speed');
											var itemHeight = $this.height();

											// Вычисляем новую позицию для картинки
											var newTop = -(windowTop - containerTop) / speed;

											// Проверяем, чтобы верхняя и нижняя части картинки не выходили за пределы контейнера
											if (newTop > 0) {
													newTop = 0; // Не двигаем картинку выше верхнего края контейнера
											} else if (Math.abs(newTop) + itemHeight > containerHeight) {
													newTop = -(containerHeight - itemHeight); // Не двигаем картинку ниже нижнего края контейнера
											}

											$this.css('transform', 'translateY(' + newTop + 'px)');
									});
							}
					});
			}
	});


		// Обновление иконки корзины
		  // Функция для выполнения AJAX-запроса и обновления счетчика корзины
			 function fetchAndUpdateCartCount() {
				 $.ajax({
					 url: ajax_object.ajax_url,
					 type: 'POST',
					 data: {
						 'action': 'get_cart_count'
					 },
					 success: function(data) {
						 updateCartCount(data);
					 }
				 });
			 }

			 // Функция для обновления иконки корзины
			 function updateCartCount(data) {
				 var $cartIcon = $('.h_cart');
				 if (data > 0) {
					 if ($cartIcon.find('.number_products').length === 0) {
						 $cartIcon.append('<span class="number_products" style="display: none;">' + data + '</span>');
						 $cartIcon.find('.number_products').fadeIn();
					 } else {
						 $cartIcon.find('.number_products').text(data);
					 }
				 } else {
					 $cartIcon.find('.number_products').fadeOut('slow', function() {
						 $(this).remove();
					 });
				 }
			 }

			 // Выполняем начальное обновление счетчика корзины
			 fetchAndUpdateCartCount();

			 // Добавляем делегированный обработчик события на добавление в корзину
			 $(document.body).on('added_to_cart', function() {
				 fetchAndUpdateCartCount();
			 });

// $(document).ready(function() {
// 	  var $parallaxContainer = $('.parallax-container'); // Reference to the container
// 	  var containerOffset = $parallaxContainer.offset().top; // Get the initial offset of the container

// 	  $(window).on('scroll', function() {
// 	    var windowScrollTop = $(window).scrollTop(); // Scroll position of the window

// 	    $('.parallax-item').each(function() {
// 	      var speed = $(this).data('speed');
// 	      var itemOffsetTop = $(this).offset().top; // Get the initial offset of the item
// 	      var containerHeight = $parallaxContainer.outerHeight();
// 	      var itemStartScroll = itemOffsetTop - containerOffset; // When the item starts scrolling

// 	      // Check if the container is in view
// 	      if (windowScrollTop + $(window).height() > containerOffset && windowScrollTop < containerOffset + containerHeight) {
// 	        // Calculate position of the item relative to the container
// 	        var position = (windowScrollTop - containerOffset) * speed;
					
// 	        // Set the transform property for parallax effect
// 	        $(this).css('transform', 'translateY(' + position + 'px)');

// 	        // Calculate and set the opacity for a fade-in effect
// 	        var opacity = (windowScrollTop - containerOffset) / (containerHeight / 2); // Adjust the denominator as needed
// 	        opacity = Math.max(0, Math.min(1, opacity)); // Ensure the opacity stays between 0 and 1
// 	        $(this).css('opacity', opacity);
// 	      }
// 	    });
// 	  });
// 	});



});