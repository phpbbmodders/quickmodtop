<?php
/**
 *
 * Quick-mod Tools at Top extension for the phpBB Forum Software package
 *
 * Extension enablement requirements.
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\quickmodtop;

/**
 * Quick-mod Tools at Top extension base
 */
class ext extends \phpbb\extension\base
{
	/**
	 * Refuse to enable below the minimum phpBB and PHP versions.
	 *
	 * @return bool|string True if enableable, otherwise the reason
	 */
	public function is_enableable()
	{
		if ($this->check_phpbb_version() && $this->check_php_version())
		{
			return true;
		}

		$language = $this->container->get('language');
		$language->add_lang('quickmodtop_install', 'phpbbmodders/quickmodtop');

		return $language->lang('QUICKMODTOP_NOT_ENABLEABLE');
	}

	/**
	 * Require phpBB 3.3.19 due to several security fixes in the phpBB software.
	 *
	 * @return bool
	 */
	protected function check_phpbb_version()
	{
		return phpbb_version_compare(PHPBB_VERSION, '3.3.19', '>=');
	}

	/**
	 * Requires PHP 7.4.0 or later.
	 *
	 * @return bool
	 */
	protected function check_php_version()
	{
		return PHP_VERSION_ID >= 70400;
	}
}
