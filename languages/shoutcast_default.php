<?php

$dictionary = array(
	'SHOUTCAST_API_KEY' => 'API KEY:',
	'SHOUTCAST_OPTIONAL' => '(optional)',
	'SHOUTCAST_DEFAULT_TERMINAL' => 'Default terminal:',
	'SHOUTCAST_HOME' => 'Home',
	'SHOUTCAST_TOP500' => 'Top 500',
	'SHOUTCAST_PLAYBACK' => 'Playback',
	'SHOUTCAST_ADD_TO_FAVORITES' => 'Add to favorites',
	'SHOUTCAST_STREAM_NOT_SELECTED' => 'Stream is not selected.',
	'SHOUTCAST_NO_FAVORITES' => 'No items in favorites.',
	'SHOUTCAST_PAGES' => 'Pages:',
	'SHOUTCAST_PLAY' => 'PLAY',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
