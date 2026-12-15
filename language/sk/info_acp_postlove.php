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
	'POSTLOVE_CONTROL'				=> 'Post Love',
	'POSTLOVE_SHOW_LIKES'			=> 'Zobraziť, koľko príspevkov používateľ označil ako obľúbené',
	'POSTLOVE_SHOW_LIKES_EXPLAIN'	=> 'Zobrazí celkový počet príspevkov, ktoré používateľ označil ako obľúbené, v jeho profilovej oblasti pri každom príspevku.',
	'POSTLOVE_SHOW_LIKED'			=> 'Zobraziť, koľko označení „Páči sa mi“ používateľ získal',
	'POSTLOVE_SHOW_LIKED_EXPLAIN'	=> 'Zobrazí celkový počet označení „Páči sa mi“, ktoré získali príspevky používateľa, v jeho profilovej oblasti pri každom príspevku.',

	//Version 1.1 langs
	'ACP_POSTLOVE_GRP'	=> 'Post Love',
	'ACP_POSTLOVE'		=> 'Post Love',
	'POSTLOVE_EXPLAIN'	=> 'Tu môžete zmeniť niektoré nastavenia rozšírenia Post Love',
	'CONFIRM_MESSAGE'	=> 'Zmeny boli uložené!<br><br><a href="%1$s">Späť</a>',

	'POSTLOVE_AUTHOR_LIKE'			=> 'Povoliť používateľom označovať vlastné príspevky ako obľúbené',
	'POSTLOVE_AUTHOR_LIKE_EXPLAIN'	=> 'Ak je povolené, používatelia môžu označovať vlastné príspevky ako obľúbené. Ak je zakázané, tlačidlo „Páči sa mi“ je pri vlastných príspevkoch skryté.',

	'POSTLOVE_CLEAN_LOVES'			=> 'Vyčistiť označenia Post Love',
	'POSTLOVE_CLEAN_LOVES_EXPLAIN'	=> 'Ak ste rozšírenie Post Love nainštalovali pred zavedením automatického čistenia označení príspevkov a používateľov, stlačením tlačidla Vyčistiť odstránite nepotrebné označenia Post Love.',
	'CLEAN'	=> 'Vyčistiť',

	//Version 2.0
	'POSTLOVE_FIELDSET_BEHAVIOUR'		=> 'Správanie označení „Páči sa mi“',
	'POSTLOVE_FIELDSET_SUMMARY'			=> 'Prehľad najobľúbenejších príspevkov',
	'POSTLOVE_SUMMARY_PERMISSION_NOTICE'	=> 'Viditeľnosť tohto prehľadu určuje používateľské oprávnenie <em>Môže vidieť prehľad najobľúbenejších príspevkov</em>. Nastavíte ho v ACP &raquo; Oprávnenia.',
	'POSTLOVE_SUMMARY_POSITION'			=> 'Umiestnenie prehľadu na hlavnej stránke',
	'POSTLOVE_SUMMARY_POSITION_EXPLAIN'	=> 'Vyberte, či sa prehľad najobľúbenejších príspevkov zobrazí nad zoznamom fór, alebo pod ním.',
	'POSTLOVE_SUMMARY_ABOVE'			=> 'Nad zoznamom fór',
	'POSTLOVE_SUMMARY_BELOW'			=> 'Pod zoznamom fór',
	'POSTLOVE_SUMMARY_PERIOD'			=> 'Obdobie prehľadu',
	'POSTLOVE_HOWMANY_MOST_LIKED_DAY'	=> 'Koľko najobľúbenejších príspevkov dňa zobraziť',
	'POSTLOVE_HOWMANY_MOST_LIKED_WEEK'	=> 'Koľko najobľúbenejších príspevkov týždňa zobraziť',
	'POSTLOVE_HOWMANY_MOST_LIKED_MONTH'	=> 'Koľko najobľúbenejších príspevkov mesiaca zobraziť',
	'POSTLOVE_HOWMANY_MOST_LIKED_YEAR'	=> 'Koľko najobľúbenejších príspevkov roka zobraziť',
	'POSTLOVE_HOWMANY_MOST_LIKED_EVER'	=> 'Koľko najobľúbenejších príspevkov celkovo zobraziť',
	'POSTLOVE_FORUM'					=> 'Koľko zobraziť na stránkach fóra',
	'POSTLOVE_INDEX'					=> 'Koľko zobraziť na hlavnej stránke',
	'POSTLOVE_SHOW_BUTTON'				=> 'Zobraziť počet označení v lište akcií?',
	'POSTLOVE_SHOW_BUTTON_EXPLAIN'		=> 'Ak je povolené, počet označení a odkaz na akciu sa zobrazia ako tlačidlo v lište akcií príspevku (vedľa Odpovedať, Citovať atď.). Ak je zakázané, zobrazia sa pod obsahom príspevku.',

	'POSTLOVE_IMPORT_THANKS'			=> array(
		1 => '%d záznam poďakovania na import',
		2 => '%d záznamy poďakovania na import',
		3 => '%d záznamov poďakovania na import',
	),
	'POSTLOVE_IMPORT_THANKS_EXPLAIN'	=> 'Záznamy poďakovaní možno importovať z rozšírenia Thanks for Posts. Údaje iného rozšírenia sa nezmenia',
	'POSTLOVE_IMPORT_NO_THANKS_EXPLAIN'	=> 'Záznamy poďakovaní možno importovať z rozšírenia Thanks for Posts, ale nenašli sa žiadne vhodné záznamy',
	'IMPORT'							=> 'Importovať',
));
