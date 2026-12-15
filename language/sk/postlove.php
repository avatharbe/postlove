<?php
/**
 * Post Love extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2015 Stanislav Atanasov
 * @copyright (c) 2026 Avathar.be
 * @license GNU General Public License, version 2 (GPL-2.0)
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
	'POSTLOVE_USER_LIKES'	=> 'Udelené označenia',
	'POSTLOVE_USER_LIKED'	=> 'Prijaté označenia',

	'NOTIFICATION_POSTLOVE_ADD'	=> 'Používateľovi %s sa <b>páči</b> váš príspevok:',
	'NOTIFICATION_TYPE_POST_LOVE'	=> 'Obľúbené príspevky.',

	// Ver 1.1
	'LOVELIST_LIKED'	=> 'sa páči príspevok používateľa',
	'LOVELIST_POST_OF'	=> '',
	'LOVELIST_IN_TOPIC'	=> 'v téme',
	'POSTLOVE_LIST'	=> 'Označenia „Páči sa mi“',
	'POSTLOVE_LIST_VIEW'	=> 'Zobraziť zoznam všetkých označení',

	// Ver 2.0
	'CLICK_TO_LIKE' 	=> 'kliknutím označíte príspevok ako obľúbený',
	'CLICK_TO_UNLIKE'   => 'kliknutím zrušíte označenie príspevku ako obľúbeného',
	'LOGIN_TO_LIKE_POST' => 'prihláste sa, aby ste mohli označiť príspevok ako obľúbený',
	'NO_PERMISSION_TO_LIKE_POST' => 'nemáte oprávnenie označiť tento príspevok ako obľúbený',
	'CANT_LIKE_OWN_POST' => 'ľutujeme, vlastný príspevok nemôžete označiť ako obľúbený',
	'POST_OF_THE_DAY'	=> 'Najobľúbenejšie príspevky',
	'POST_LIKES'		=> 'Obľúbené',
	'POSTED_AT'			=> 'Odoslané',
	'LIKED_BY'			=> 'príspevok sa páči: ',
	'TOTAL_LIKES_IN_TOPIC'	=> 'Celkový počet označení v tejto téme',
	'POSTED_BY'			=> 'Autor',
	'LIKES_TODAY'   	=> array(
		1	=> 'Raz dnes',
		2	=> '%d razy dnes',
		3	=> '%d ráz dnes',
	),
	'LIKES_THIS_WEEK'   	=> array(
		1	=> 'Raz tento týždeň',
		2	=> '%d razy tento týždeň',
		3	=> '%d ráz tento týždeň',
	),
	'LIKES_THIS_MONTH'  	 => array(
		1	=> 'Raz tento mesiac',
		2	=> '%d razy tento mesiac',
		3	=> '%d ráz tento mesiac',
	),
	'LIKES_THIS_YEAR'   	=> array(
		1	=> 'Raz tento rok',
		2	=> '%d razy tento rok',
		3	=> '%d ráz tento rok',
	),
	'LIKES_EVER'	   => array(
		1	=> 'Raz celkovo',
		2	=> '%d razy celkovo',
		3	=> '%d ráz celkovo',
	),
	'POSTLOVE_HIDE' 			=> 'Skryť tlačidlo „Páči sa mi“ pri príspevkoch',
	'POSTLOVE_HIDE_EXPLAIN'	=> 'Skryje tlačidlo „Páči sa mi“ pri každom príspevku. Odkaz „Obľúbené“ vo vašom profile, počet označení v zozname tém a prehľady najobľúbenejších príspevkov sa nastavujú samostatne nižšie.',
	'POSTLOVE_HIDE_PROFILE'	=> 'Skryť odkaz a počty „Obľúbené“',
	'POSTLOVE_HIDE_PROFILE_EXPLAIN'	=> 'Skryje odkaz „Obľúbené“ vo vašom vlastnom profile a počty udelených/prijatých označení zobrazené pri vašich príspevkoch. Neovplyvňuje tlačidlo „Páči sa mi“.',
	'POSTLOVE_HIDE_TOPICS'	=> 'Skryť počet označení v zozname tém',
	'POSTLOVE_HIDE_TOPICS_EXPLAIN'	=> 'Skryje počet označení zobrazený pri každej téme v zozname tém. Neovplyvňuje tlačidlo „Páči sa mi“ pri príspevkoch.',
	'POSTLOVE_HIDE_SUM'	=> 'Skryť prehľady najobľúbenejších príspevkov',
	'POSTLOVE_HIDE_SUM_EXPLAIN'	=> 'Skryje panely najobľúbenejších príspevkov na hlavnej stránke a vo fórach. Neovplyvňuje tlačidlo „Páči sa mi“ pri príspevkoch.',
	'ACL_U_POSTLOVE'			=> 'Post Love: Môže označovať príspevky ako obľúbené',
	'ACL_U_POSTLOVE_SUMMARY'	=> 'Post Love: Môže vidieť prehľad najobľúbenejších príspevkov',

	// Ver 2.1 — is_enableable() error messages
	'POSTLOVE_PHP_VERSION_FAIL'		=> 'Toto rozšírenie vyžaduje PHP %1$s alebo novšie. Používate PHP %2$s.',
	'POSTLOVE_PHPBB_VERSION_FAIL'	=> 'Toto rozšírenie vyžaduje phpBB %1$s alebo novšie. Používate phpBB %2$s.',

	'POSTLOVE_PAGE_TITLE'			=> 'Post Love',
	'NO_ACTIONS_FOUND'				=> 'Nenašli sa žiadne označenia.',
));
