<?php
/**
 *
 * Recent Topics NG. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2022, IMC, https://github.com/IMC-GER / LukeWCS, https://github.com/LukeWCS
 * @copyright (c) 2017, Sajaki, https://www.avathar.be
 * @copyright (c) 2015, PayBas
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 *
 * Based on the original NV Recent Topics by Joas Schilling (nickvergessen)
 */

/**
 * DO NOT CHANGE
 */
if (!defined('IN_PHPBB'))
{
	exit;
}
if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
//
// Some characters you may want to copy&paste:
// ‚ ‘ ’ « » “ ” … „ “
//
$lang = array_merge($lang, [
	// Language pack author
	'RTNG_LANG_DESC'				=> '日本語',
	'RTNG_LANG_VER' 				=> '1.2.4',
	'RTNG_LANG_AUTHOR' 				=> 'IMC-GER / LukeWCS',

	// ACP forums
	'RTNG_FORUMS'					=> '「Recent Topics NG」に表示する',
	'RTNG_FORUMS_EXPLAIN'			=> 'チェックを入れると、このフォーラムのトピックを最新トピックの一覧に表示します。',

	// ACP nav
	'RTNG_NAME'						=> '最新トピック',
	'RTNG_CONFIG'					=> '設定',

	// ACP module
	'RTNG_EXPLAIN'					=> 'このページでは、拡張機能<strong>「%s」</strong>の設定を変更できます。<br><br>特定のフォーラムを表示対象に含める、または除外するには、管理用コントロールパネルで該当するフォーラムを編集してください。<br>また、ユーザーパーミッションも必ず確認してください。パーミッションを与えると、以下の設定の一部をユーザー自身が変更できるようになります。',

	// ACP load
	'RTNG_LOAD_OPTIONS'					=> '「Recent Topics NG」のオプション',
	'RTNG_LOAD_FIRST_UNRD_POST'			=> '最初の未読記事へのアクセスを許可する',
	'RTNG_LOAD_FIRST_UNRD_POST_EXPLAIN' => '有効にすると、最初の未読記事のデータを読み込み、以降の処理で利用できるようにします。<br>「<u><a href="#load_db_lastread">サーバサイドによるトピックの既読を有効にする</a></u>」が有効になっている必要があります。',

	// Global settings
	'RTNG_GLOBAL_SETTINGS'			=> '全体設定',
	'RTNG_INDEX_DISPLAY_EXP'		=> '掲示板トップに表示します。',
	'RTNG_ALL_TOPICS'				=> '最新トピックの全ページを表示する',
	'RTNG_ALL_TOPICS_EXP'			=> 'この機能は「…ページ数」の各オプションより優先され、オプションで設定したページ数に関係なく全てのページを表示します。',
	'RTNG_MIN_TOPIC_LEVEL'			=> 'トピックタイプの最低レベル',
	'RTNG_MIN_TOPIC_LEVEL_EXP'		=> '表示するトピックタイプの最低レベルを指定します。指定したレベル以上のトピックだけが表示されます。',
	'RTNG_ANTI_TOPICS'				=> '除外するトピックのID',
	'RTNG_ANTI_TOPICS_EXP'			=> '除外するトピックのIDを半角カンマ区切りで入力してください（例: 7,9）。全てのトピックを表示する場合は 0 を入力します。トピックIDは、URL <code>viewtopic.php?t=12345</code> の数字の部分です。',
	'RTNG_PARENTS'					=> '親フォーラムを表示する',
	'RTNG_PARENTS_EXP'				=> '最新トピックの各トピック行に親フォーラムを表示します。',
	'RTNG_SIMPLE_LINK'				=> '簡易ページへのリンク',
	'RTNG_SIMPLE_TOPICS_QTY'		=> '簡易表示での１ページあたりのトピック表示数',
	'RTNG_SIMPLE_TOPICS_QTY_EXP'	=> '簡易表示で、一覧の１ページに表示するトピックの最大数を指定します。',
	'RTNG_SIMPLE_PAGE_QTY'			=> '簡易表示でのページ数',
	'RTNG_SIMPLE_PAGE_QTY_EXP'		=> '簡易表示で、一覧を最大何ページまで表示するかを指定します。',

	// User Overridable settings. these apply for anon users and can be overridden by UCP
	'RTNG_OVERRIDABLE'				=> 'ユーザーCPで変更可能な設定',
	'RTNG_OVERRIDABLE_EXPLAIN'		=> 'ユーザーがユーザーCPでこれらの設定を変更できるようにするには、パーミッション管理で対応するユーザーパーミッションを与える必要があります。パーミッションを持たないユーザーには、ここで指定したデフォルト設定が適用されます。これらの値は、新規ユーザーとゲストにも設定されます。<br><br>最初の未読記事のタイトル、投稿者、日時をトピックタイトルの表示に選択できるようにするには、<u><a href="%s">サーバ負荷設定</a></u>でこのオプションを有効にする必要があります。',
	'RTNG_ENABLE'					=> '最新トピックを表示する',
	'RTNG_LOCATION'					=> '表示位置',
	'RTNG_LOCATION_EXP'				=> '最新トピックを表示する位置を選択します。',
	'RTNG_TOP'						=> '上部に表示',
	'RTNG_BOTTOM'					=> '下部に表示',
	'RTNG_SIDE'						=> 'サイドに表示',
	'RTNG_SEPARATE'					=> '個別ページのみ',
	'RTNG_SORT_START_TIME'			=> 'トピックの作成日時で並べ替える',
	'RTNG_SORT_START_TIME_EXP'		=> '有効にすると、最新トピックを最後の記事の投稿日時ではなく、トピックの作成日時で並べ替えます。',
	'RTNG_UNREAD_ONLY'				=> '未読トピックのみを表示する',
	'RTNG_UNREAD_ONLY_EXP'			=> '有効にすると、「最新」かどうかに関係なく未読トピックだけを表示します。フォーラムやトピックの除外などの設定は、通常モードと同じものが使用されます。<br>注意: この機能はログイン中のユーザーにのみ有効です。ゲストには通常の一覧が表示されます。',
	'RTNG_DISP_LAST_POST'			=> 'トピックタイトルのリンク先',
	'RTNG_DISP_LAST_POST_EXP'		=> 'トピックタイトルをクリックしたときに、トピックの最初の記事と最後の記事のどちらへ移動するかを指定します。トピックタイトルには、移動先の記事のタイトルが使用されます。',
	'RTNG_FIRST_POST'				=> '最初の記事',
	'RTNG_LAST_POST'				=> '最後の記事',
	'RTNG_DISP_FIRST_UNRD_POST'		=> 'トピックタイトルから未読記事へリンクする',
	'RTNG_DISP_FIRST_UNRD_POST_EXP'	=> '有効にすると、トピックに未読記事がある場合、トピックタイトルをクリックしたときに最初の未読記事へ移動します。トピックタイトルには、移動先の記事のタイトルが使用されます。未読記事がない場合、またはこのオプションが無効の場合は、「トピックタイトルのリンク先」の設定が適用されます。',
	'RTNG_INDEX_TOPICS_QTY'			=> '掲示板トップでの１ページあたりのトピック表示数',
	'RTNG_INDEX_TOPICS_QTY_EXP'		=> '掲示板トップで、一覧の１ページに表示するトピックの最大数を指定します。',
	'RTNG_INDEX_PAGE_QTY'			=> '掲示板トップでのページ数',
	'RTNG_INDEX_PAGE_QTY_EXP'		=> '掲示板トップで、一覧を最大何ページまで表示するかを指定します。',
	'RTNG_SEPARATE_TOPICS_QTY'		=> '個別ページでの１ページあたりのトピック表示数',
	'RTNG_SEPARATE_TOPICS_QTY_EXP'	=> '個別ページで、一覧の１ページに表示するトピックの最大数を指定します。',
	'RTNG_SEPARATE_PAGE_QTY'		=> '個別ページでのページ数',
	'RTNG_SEPARATE_PAGE_QTY_EXP'	=> '個別ページで、一覧を最大何ページまで表示するかを指定します。',
	'RTNG_RESET_DEFAULT'			=> 'ユーザー設定を上書きする',
	'RTNG_RESET_DEFAULT_EXP'		=> '有効にすると、全ユーザーの設定が上書きされます。無効の場合は、新規ユーザーとゲスト用のデフォルト値だけが設定されます。',
	'RTNG_RESET_ASK_BEFORE_EXP'		=> '全てのユーザー設定を、ここで指定したデフォルト値で上書きします。<br><strong>この操作は元に戻せません！</strong>',
]);
