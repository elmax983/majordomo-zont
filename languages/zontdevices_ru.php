<?php

$dictionary = array(
	'ZONT_API' => 'ZONT API',
	'ZONT_API_USERNAME' => 'Имя пользователя API',
	'ZONT_API_PASSWORD' => 'Пароль API',
	'ZONT_PASSWORD_KEEP_HINT' => 'Оставьте пустым, чтобы сохранить текущий пароль',
	'ZONT_POLL_PERIOD' => 'Период опроса API (секунды)',
	'ZONT_POLL_MIN_BEFORE' => 'Минимум',
	'ZONT_POLL_MIN_AFTER' => 'секунд, рекомендуется 60',
	'ZONT_SYSTEM' => 'Система',
	'ZONT_MANUAL' => 'Инструкция',
	'ZONT_ONLINE' => 'Онлайн',
	'ZONT_GTW_MODE' => 'Режим',
	'ZONT_GTW_MODE_COMMENTS' => 'off — Выключен, water — Водонагрев, floor — Тёплый пол, air — Комнатный, week — Недельный, party — Вечеринка, econom — Эконом, workday — Рабочий день, weekend — Выходной день',
	'ZONT_GTW_T_AIR_INT_SENSOR' => 'Внутренний датчик воздуха, T',
	'ZONT_GTW_T_AIR_EXT_SENSOR' => 'Уличный датчик воздуха, T',
	'ZONT_GTW_T_WATER_SENSOR' => 'Датчик воды, T',
	'ZONT_GTW_T_AIR_SET_DISP' => 'Цель авторегулировки воздуха, T',
	'ZONT_GTW_T_WATER_SET_DISP' => 'Цель авторегулировки воды, T',
	'ZONT_GTW_P_WATER' => 'Давление воды',
	'ZONT_GTW_T_WATER' => 'Целевая температура воды',
	'ZONT_GTW_T_AIR' => 'Целевая температура воздуха',
	'ZONT_GTW_GVS' => 'Режим ГВС',
	'ZONT_ERR_NOT_CONFIGURED' => 'Не указаны логин и пароль API ZONT',
	'ZONT_ERR_NO_CURL' => 'Расширение PHP cURL не установлено',
	'ZONT_ERR_CONNECTION' => 'Ошибка соединения: {error} (curl #{code})',
	'ZONT_ERR_AUTH' => 'Ошибка авторизации (HTTP {code}), проверьте логин и пароль API',
	'ZONT_ERR_HTTP' => 'Неожиданный ответ API ZONT (HTTP {code})',
	'ZONT_ERR_PARSE' => 'Не удалось разобрать ответ API ZONT',
	'ZONT_ERR_API' => 'API ZONT вернул ошибку',
	'ZONT_ERR_NO_DEVICES' => 'Список устройств недоступен',
	'ZONT_ERR_NO_HISTORY' => 'История устройства недоступна',
	'ZONT_ERR_BAD_RESPONSE' => 'Ответ отсутствует или некорректен',
	'ZONT_ERR_BAD_MODE' => 'Неверный номер режима термостата',
	'ZONT_ERR_COMMAND_REJECTED' => 'Команда отклонена API ZONT',
	'ZONT_LOG_API_ERROR' => 'zontdevices: {command} - {error}',
	'ZONT_LOG_NO_DATA' => 'Нет устройств с переданными данными',
	'ZONT_LOG_NO_CREDENTIALS' => 'Не заданы учётные данные API ZONT',
	'ZONT_LOG_CYCLE_START' => 'запущен',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
