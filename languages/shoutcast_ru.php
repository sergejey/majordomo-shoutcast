<?php

$dictionary = array(
	'SHOUTCAST_API_KEY' => 'API-ключ:',
	'SHOUTCAST_OPTIONAL' => '(опционально)',
	'SHOUTCAST_DEFAULT_TERMINAL' => 'Терминал по умолчанию:',
	'SHOUTCAST_HOME' => 'Главная',
	'SHOUTCAST_TOP500' => 'Топ 500',
	'SHOUTCAST_PLAYBACK' => 'Воспроизведение',
	'SHOUTCAST_ADD_TO_FAVORITES' => 'Добавить в избранное',
	'SHOUTCAST_STREAM_NOT_SELECTED' => 'Поток не выбран.',
	'SHOUTCAST_NO_FAVORITES' => 'В избранном нет станций.',
	'SHOUTCAST_PAGES' => 'Страницы:',
	'SHOUTCAST_PLAY' => 'Слушать',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
