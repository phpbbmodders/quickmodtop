<?php
/**
 *
 * Quick-mod Tools at Top extension for the phpBB Forum Software package
 *
 * Extension enablement requirements [English].
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(
	'QUICKMODTOP_NOT_ENABLEABLE' => 'Quick-mod Tools at Top could not be enabled. It requires phpBB 3.3.19 or later and PHP 7.4 or later.',
));
