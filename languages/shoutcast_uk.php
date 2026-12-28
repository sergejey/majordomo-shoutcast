<?php

$dictionary = array(
	'SHOUTCAST_API_KEY' => 'API-ключ:',
	'SHOUTCAST_OPTIONAL' => '(необов’язково)',
	'SHOUTCAST_DEFAULT_TERMINAL' => 'Термінал за замовчуванням:',
	'SHOUTCAST_HOME' => 'Головна',
	'SHOUTCAST_TOP500' => 'Топ 500',
	'SHOUTCAST_PLAYBACK' => 'Відтворення',
	'SHOUTCAST_ADD_TO_FAVORITES' => 'Додати до обраного',
	'SHOUTCAST_STREAM_NOT_SELECTED' => 'Потік не вибрано.',
	'SHOUTCAST_NO_FAVORITES' => 'В обраному немає станцій.',
	'SHOUTCAST_PAGES' => 'Сторінки:',
	'SHOUTCAST_PLAY' => 'Слухати',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
