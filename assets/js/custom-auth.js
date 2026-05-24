/* global PUM */
(function ($) {
	'use strict';

	const LOGIN_POPUP_ID = 290;    // Popup Maker ID for login modal
	const REGISTER_POPUP_ID = 124; // Popup Maker ID for register modal

	const handleLoginSuccess = () => {
		if (window.PUM && typeof PUM.close === 'function') {
			PUM.close(LOGIN_POPUP_ID);
		}
		setTimeout(() => window.location.reload(), 1000);
	};

	// UM AJAX success events (covers modern UM event bus and fallback AJAX watch)
	$(document).on('um_submit_form_success um_login_success um_after_user_login um_user_login_success', function (e, data) {
		const action = data && (data.action || data.mode || data.form_type);
		if (action === 'login') {
			handleLoginSuccess();
		}
	});

	// Fallback: watch AJAX responses that include the UM login action
	$(document).ajaxSuccess(function (event, xhr, settings) {
		if (!settings || !settings.data) return;
		if (settings.data.indexOf('action=um_login') === -1 && settings.data.indexOf('action=um_ajax_login') === -1) return;

		try {
			const response = JSON.parse(xhr.responseText);
			if (response && response.success) {
				handleLoginSuccess();
			}
		} catch (err) {
			/* ignore parse errors */
		}
	});

	// Menu triggers open the corresponding popups instead of navigating
	$(document).on('click', '.wp-block-woocommerce-customer-account', function (e) {
		// 阻止父元素或子元素的默认行为，确保我们自己的逻辑被执行
		e.preventDefault(); 
		e.stopPropagation(); // 阻止事件冒泡，防止点击内部链接也触发两次
		// 判断用户是否已登录
		// 确保你在 functions.php 中使用 wp_localize_script 传递了 wp_data.is_logged_in
		//if (typeof wp_data !== 'undefined' && !wp_data.is_logged_in) {
			if (window.PUM && typeof PUM.open === 'function') {
				PUM.open(LOGIN_POPUP_ID);
			}
		//} else {
			// 如果用户已经登录，我们仍希望它执行原始的导航行为
			// 找到这个块内部的第一个链接并点击它，或者直接跳转
			//const $link = $(this).find('a').first();
			//if ($link.length) {
			//	window.location.href = $link.attr('href');
			//}
			// 如果没有找到链接，或者你希望它什么都不做，可以移除上面的 else 分支内容
		//}
	});

	$(document).on('click', '.menu-item-register > a', function (e) {
		e.preventDefault();
		if (window.PUM && typeof PUM.open === 'function') {
			PUM.open(REGISTER_POPUP_ID);
		}
	});
})(jQuery);
