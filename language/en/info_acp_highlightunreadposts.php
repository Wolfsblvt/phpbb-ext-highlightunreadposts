<?php

if (!defined('IN_PHPBB'))
{
    exit;
}

$lang = array_merge($lang, [
    'HIGHLIGHTUNREADPOSTS_COLOR' => 'Unread post highlight color',
    'HIGHLIGHTUNREADPOSTS_COLOR_EXPLAIN' => 'The border color of unread posts in a topic. The default is #669933.',
    'HIGHLIGHTUNREADPOSTS_COLOR_INVALID' => 'The unread post highlight color must be a six-digit HTML color such as #669933.',
]);
