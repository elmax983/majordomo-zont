<?php

$dictionary = array(
	'ZONT_API' => 'ZONT API',
	'ZONT_API_USERNAME' => 'API username',
	'ZONT_API_PASSWORD' => 'API password',
	'ZONT_PASSWORD_KEEP_HINT' => 'Leave empty to keep the stored password',
	'ZONT_POLL_PERIOD' => 'API polling period (seconds)',
	'ZONT_POLL_MIN_BEFORE' => 'Minimum',
	'ZONT_POLL_MIN_AFTER' => 'seconds, 60 is recommended',
	'ZONT_SYSTEM' => 'System',
	'ZONT_MANUAL' => 'Manual',
	'ZONT_ONLINE' => 'Online',
	'ZONT_GTW_MODE' => 'Mode',
	'ZONT_GTW_MODE_COMMENTS' => 'off — Off, water — Water heating, floor — Floor heating, air — Room, week — Weekly, party — Party, econom — Economy, workday — Workday, weekend — Day off',
	'ZONT_GTW_T_AIR_INT_SENSOR' => 'Int. air sensor, T',
	'ZONT_GTW_T_AIR_EXT_SENSOR' => 'Ext. air sensor, T',
	'ZONT_GTW_T_WATER_SENSOR' => 'Water sensor, T',
	'ZONT_GTW_T_AIR_SET_DISP' => 'Auto Air target, T',
	'ZONT_GTW_T_WATER_SET_DISP' => 'Auto Water target, T',
	'ZONT_GTW_P_WATER' => 'Water pressure',
	'ZONT_GTW_T_WATER' => 'Water target',
	'ZONT_GTW_T_AIR' => 'Air target',
	'ZONT_GTW_GVS' => 'Mode GVS',
	'ZONT_ERR_NOT_CONFIGURED' => 'ZONT API username/password is not configured',
	'ZONT_ERR_NO_CURL' => 'PHP cURL extension is not installed',
	'ZONT_ERR_CONNECTION' => 'Connection error: {error} (curl #{code})',
	'ZONT_ERR_AUTH' => 'Authorization failed (HTTP {code}), please check API username and password',
	'ZONT_ERR_HTTP' => 'Unexpected answer from ZONT API (HTTP {code})',
	'ZONT_ERR_PARSE' => 'Unable to parse ZONT API answer',
	'ZONT_ERR_API' => 'ZONT API returned an error',
	'ZONT_ERR_NO_DEVICES' => 'Device list is not available',
	'ZONT_ERR_NO_HISTORY' => 'Device history is not available',
	'ZONT_ERR_BAD_RESPONSE' => 'Missing or invalid response',
	'ZONT_ERR_BAD_MODE' => 'Invalid thermostat mode number',
	'ZONT_ERR_COMMAND_REJECTED' => 'Command was rejected by ZONT API',
	'ZONT_LOG_API_ERROR' => 'zontdevices: {command} - {error}',
	'ZONT_LOG_NO_DATA' => 'No devices with reported data',
	'ZONT_LOG_NO_CREDENTIALS' => 'ZONT API credentials are not set',
	'ZONT_LOG_CYCLE_START' => 'running',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
