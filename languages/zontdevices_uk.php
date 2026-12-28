<?php

$dictionary = array(
	'ZONT_API' => 'ZONT API',
	'ZONT_API_USERNAME' => 'Ім\'я користувача API',
	'ZONT_API_PASSWORD' => 'Пароль API',
	'ZONT_PASSWORD_KEEP_HINT' => 'Залиште порожнім, щоб зберегти поточний пароль',
	'ZONT_POLL_PERIOD' => 'Період опитування API (секунди)',
	'ZONT_POLL_MIN_BEFORE' => 'Мінімум',
	'ZONT_POLL_MIN_AFTER' => 'секунд, рекомендується 60',
	'ZONT_SYSTEM' => 'Система',
	'ZONT_MANUAL' => 'Інструкція',
	'ZONT_ONLINE' => 'Онлайн',
	'ZONT_GTW_MODE' => 'Режим',
	'ZONT_GTW_MODE_COMMENTS' => 'off — Вимкнено, water — Нагрів води, floor — Тепла підлога, air — Кімнатний, week — Тижневий, party — Вечірка, econom — Економ, workday — Робочий день, weekend — Вихідний день',
	'ZONT_GTW_T_AIR_INT_SENSOR' => 'Внутрішній датчик повітря, T',
	'ZONT_GTW_T_AIR_EXT_SENSOR' => 'Вуличний датчик повітря, T',
	'ZONT_GTW_T_WATER_SENSOR' => 'Датчик води, T',
	'ZONT_GTW_T_AIR_SET_DISP' => 'Ціль авторегулювання повітря, T',
	'ZONT_GTW_T_WATER_SET_DISP' => 'Ціль авторегулювання води, T',
	'ZONT_GTW_P_WATER' => 'Тиск води',
	'ZONT_GTW_T_WATER' => 'Цільова температура води',
	'ZONT_GTW_T_AIR' => 'Цільова температура повітря',
	'ZONT_GTW_GVS' => 'Режим ГВП',
	'ZONT_ERR_NOT_CONFIGURED' => 'Не вказано логін і пароль API ZONT',
	'ZONT_ERR_NO_CURL' => 'Розширення PHP cURL не встановлено',
	'ZONT_ERR_CONNECTION' => 'Помилка з\'єднання: {error} (curl #{code})',
	'ZONT_ERR_AUTH' => 'Помилка авторизації (HTTP {code}), перевірте логін і пароль API',
	'ZONT_ERR_HTTP' => 'Неочікувана відповідь API ZONT (HTTP {code})',
	'ZONT_ERR_PARSE' => 'Не вдалося розібрати відповідь API ZONT',
	'ZONT_ERR_API' => 'API ZONT повернув помилку',
	'ZONT_ERR_NO_DEVICES' => 'Список пристроїв недоступний',
	'ZONT_ERR_NO_HISTORY' => 'Історія пристрою недоступна',
	'ZONT_ERR_BAD_RESPONSE' => 'Відповідь відсутня або некоректна',
	'ZONT_ERR_BAD_MODE' => 'Невірний номер режиму термостата',
	'ZONT_ERR_COMMAND_REJECTED' => 'Команду відхилено API ZONT',
	'ZONT_LOG_API_ERROR' => 'zontdevices: {command} - {error}',
	'ZONT_LOG_NO_DATA' => 'Немає пристроїв із переданими даними',
	'ZONT_LOG_NO_CREDENTIALS' => 'Не задано облікові дані API ZONT',
	'ZONT_LOG_CYCLE_START' => 'запущено',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
