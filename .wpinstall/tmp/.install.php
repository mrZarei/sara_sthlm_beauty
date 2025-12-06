<?php

/**
 * This file will install WordPress in the current directory.
 */

# Fail-safe to remove this file after a certain period
$ctime = filectime(__file__);
if (($ctime + 300 < time() && file_exists('wp-blog-header.php')) || $ctime + 86400 < time() ) {
        unlink(__file__);
}      

include '/usr/local/libexec/loopia/wordpress/installer/wp-installer.class.php';

$installer = new WP_Installer(array(
	'db_host' => 's680.loopia.se',
	'db_user' => 'wrdprs@s340271',
	'db_password' => 'npdbur6bwthf8nab',
	'db_name' => 'sarasthlmbeauty_com',
	'db_table_prefix' => 'wp_sarasthlmbeauty_com_',

	'wp_site_title' => 'Sara STHLM Beauty',
	'wp_user' => 'sara',
	'wp_password' => 'Sara@2023',
	'wp_email' => 'info@sarasthlmbeauty.com',
	'wp_locale' => 'sv_SE',

	'wp_path' => dirname(__FILE__) . '/',

	'install_plugins' => [
		
	]
));
$installer->install();
