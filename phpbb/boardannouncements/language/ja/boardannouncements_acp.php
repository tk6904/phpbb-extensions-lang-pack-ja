<?php
/**
*
* Board Announcements extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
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
	$lang = array();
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
// ’ » “ ” …
//

$lang = array_merge($lang, array(
	'BOARD_ANNOUNCEMENTS_SETTINGS'			=> '掲示板のお知らせの設定',
	'BOARD_ANNOUNCEMENTS_SETTINGS_EXPLAIN'	=> 'ここでは、掲示板のお知らせを作成・管理できます。',

	'BOARD_ANNOUNCEMENTS_DESC'				=> '説明',
	'BOARD_ANNOUNCEMENTS_DESC_EXPLAIN'		=> 'このお知らせの簡単な説明です。お知らせを見分けるためのもので、管理用コントロールパネル内でのみ表示されます。',
	'BOARD_ANNOUNCEMENTS_DESC_TOO_LONG'		=> '説明が長すぎます。一部の特殊文字は、保存により多くの容量を必要とします。',

	'BOARD_ANNOUNCEMENTS_USERS'				=> 'このお知らせを閲覧できるユーザー',
	'BOARD_ANNOUNCEMENTS_DISMISS'			=> 'ユーザーがこのお知らせを非表示にすることを許可する',
	'BOARD_ANNOUNCEMENTS_LOCATIONS'			=> 'このお知らせを表示する場所',

	'BOARD_ANNOUNCEMENTS_EVERYONE'			=> '全員',

	'BOARD_ANNOUNCEMENTS_BGCOLOR'			=> '背景色',
	'BOARD_ANNOUNCEMENTS_BGCOLOR_EXPLAIN'	=> '色を選択するか、6桁の16進数カラーコードを入力してください。「掲示板のスタイルを使用」を選択している場合は、コードを空白にすると掲示板の背景色が使用されます。',
	'BOARD_ANNOUNCEMENTS_BGCOLOR_PICKER'	=> '背景色のカラーピッカー',
	'BOARD_ANNOUNCEMENTS_BGCOLOR_HEX'		=> '背景色の16進数カラーコード',
	'BOARD_ANNOUNCEMENTS_BGCOLOR_INVALID'	=> '背景色は6桁の16進数カラーコードで入力してください。',

	'BOARD_ANNOUNCEMENTS_EXPIRY'			=> '終了日時',
	'BOARD_ANNOUNCEMENTS_EXPIRY_EXPLAIN'	=> '空白にすると、お知らせは無期限で表示されます。',
	'BOARD_ANNOUNCEMENTS_EXPIRY_INVALID'	=> '終了日時が無効か、すでに過ぎています。',

	'BOARD_ANNOUNCEMENTS_TEXT_INVALID'		=> 'お知らせの本文が入力されていません',
	'BOARD_ANNOUNCEMENTS_TEXT'				=> 'お知らせの本文',
	'BOARD_ANNOUNCEMENTS_PREVIEW'			=> '掲示板のお知らせ - プレビュー',

	'BOARD_ANNOUNCEMENTS_UPDATED'			=> '掲示板のお知らせを更新しました。',

	'BOARD_ANNOUNCEMENTS_TH_DESCRIPTION'	=> 'お知らせ',
	'BOARD_ANNOUNCEMENTS_TH_SHOW_TO'		=> '表示対象',

	'BOARD_ANNOUNCEMENTS_EVERYWHERE'		=> '全てのページ',
	'BOARD_ANNOUNCEMENTS_INDEX_PAGE'		=> '掲示板トップ',

	'BOARD_ANNOUNCEMENTS_EMPTY'				=> '表示する掲示板のお知らせはありません',
	'BOARD_ANNOUNCEMENTS_ADD'				=> 'お知らせを作成',
	'BOARD_ANNOUNCEMENTS_EDIT'				=> 'お知らせを編集',
	'BOARD_ANNOUNCEMENTS_EDITOR_EXPLAIN'	=> '本文を作成し、表示対象と表示期間を設定します。',
	'BOARD_ANNOUNCEMENTS_CONTENT'			=> '内容',
	'BOARD_ANNOUNCEMENTS_TITLE'				=> 'お知らせの見出し',
	'BOARD_ANNOUNCEMENTS_TITLE_EXPLAIN'		=> 'お知らせの本文の上に表示する見出しです（任意）。',
	'BOARD_ANNOUNCEMENTS_TITLE_TOO_LONG'	=> 'お知らせの見出しは255文字以内で入力してください。',
	'BOARD_ANNOUNCEMENTS_APPEARANCE'		=> '外観',
	'BOARD_ANNOUNCEMENTS_TONE'				=> '色調',
	'BOARD_ANNOUNCEMENTS_TONE_EXPLAIN'		=> '各ユーザーの掲示板スタイルに合わせるか、用意された配色またはカスタムカラーを選択します。',
	'BOARD_ANNOUNCEMENTS_TONE_THEME'		=> '掲示板のスタイルを使用',
	'BOARD_ANNOUNCEMENTS_PREVIEW_THEME'		=> 'このプレビューには管理画面のスタイルが使用されています。実際のお知らせは、閲覧者それぞれの掲示板スタイルで表示されます。',
	'BOARD_ANNOUNCEMENTS_TONE_NEUTRAL'		=> '標準',
	'BOARD_ANNOUNCEMENTS_TONE_INFO'			=> '情報',
	'BOARD_ANNOUNCEMENTS_TONE_SUCCESS'		=> '成功',
	'BOARD_ANNOUNCEMENTS_TONE_WARNING'		=> '警告',
	'BOARD_ANNOUNCEMENTS_TONE_CRITICAL'		=> '重大',
	'BOARD_ANNOUNCEMENTS_TONE_CUSTOM'		=> 'カスタムカラー',
	'BOARD_ANNOUNCEMENTS_TONE_INVALID'		=> '有効な色調を選択してください。',
	'BOARD_ANNOUNCEMENTS_AUDIENCE_LOCATION'	=> '表示対象と表示場所',
	'BOARD_ANNOUNCEMENTS_SELECTED_GROUPS'	=> '選択したグループ',
	'BOARD_ANNOUNCEMENTS_GROUPS_REQUIRED'	=> '「選択したグループ」を選んだ場合は、グループを1つ以上選択してください。',
	'BOARD_ANNOUNCEMENTS_SELECTED_LOCATIONS' => '選択した場所',
	'BOARD_ANNOUNCEMENTS_LOCATIONS_REQUIRED' => '「選択した場所」を選んだ場合は、場所を1つ以上選択してください。',
	'BOARD_ANNOUNCEMENTS_LOCATION_MODE_INVALID' => '有効な表示場所を選択してください。',
	'BOARD_ANNOUNCEMENTS_INCLUDE_CHILDREN'	=> 'サブフォーラムにも表示する',
	'BOARD_ANNOUNCEMENTS_LOCATION_EMPTY'	=> '検索条件に一致する場所はありません。',
	'BOARD_ANNOUNCEMENTS_SCHEDULE_BEHAVIOR'	=> 'スケジュールと動作',
	'BOARD_ANNOUNCEMENTS_SCHEDULE'			=> 'スケジュール',
	'BOARD_ANNOUNCEMENTS_START'				=> '開始日時',
	'BOARD_ANNOUNCEMENTS_START_EXPLAIN'		=> '空白にすると、公開したお知らせはすぐに表示されます。',
	'BOARD_ANNOUNCEMENTS_START_INVALID'		=> '開始日時が無効です。',
	'BOARD_ANNOUNCEMENTS_FILTER'			=> '絞り込み',
	'BOARD_ANNOUNCEMENTS_STATUS'			=> '状態',
	'BOARD_ANNOUNCEMENTS_STATUS_ALL'		=> '全て',
	'BOARD_ANNOUNCEMENTS_STATUS_ACTIVE'		=> '表示中',
	'BOARD_ANNOUNCEMENTS_STATUS_SCHEDULED'	=> '予約済み',
	'BOARD_ANNOUNCEMENTS_STATUS_DRAFT'		=> '下書き',
	'BOARD_ANNOUNCEMENTS_STATUS_EXPIRED'	=> '期限切れ',
	'BOARD_ANNOUNCEMENTS_STATUS_ARCHIVED'	=> 'アーカイブ済み',
	'BOARD_ANNOUNCEMENTS_STATE_INVALID'		=> '有効な状態を選択してください。',
	'BOARD_ANNOUNCEMENTS_PUBLISH'			=> '公開する',
	'BOARD_ANNOUNCEMENTS_PUBLISHED'			=> '公開',
	'BOARD_ANNOUNCEMENTS_SHOW_AGAIN'		=> '全員に再表示する',
	'BOARD_ANNOUNCEMENTS_SHOWN_AGAIN'		=> 'お知らせは全員に再表示されます。',
	'BOARD_ANNOUNCEMENTS_ARCHIVE'			=> 'アーカイブする',
	'BOARD_ANNOUNCEMENTS_ARCHIVED'			=> 'お知らせをアーカイブしました。',
	'BOARD_ANNOUNCEMENTS_DUPLICATE'			=> '複製する',
	'BOARD_ANNOUNCEMENTS_DUPLICATED'		=> 'お知らせを下書きとして複製しました。',
	'BOARD_ANNOUNCEMENTS_COPY_OF'			=> '%s のコピー',
	'BOARD_ANNOUNCEMENTS_NOW'				=> '即時',
	'BOARD_ANNOUNCEMENTS_NO_END'			=> '終了日時なし',
	'BOARD_ANNOUNCEMENTS_UNTITLED'			=> '無題のお知らせ',
	'BOARD_ANNOUNCEMENTS_EMERGENCY_SWITCH'	=> '掲示板のお知らせの表示',
	'BOARD_ANNOUNCEMENTS_GLOBAL_DISABLED'	=> '現在、全てのお知らせが非表示になっています。',
	'BOARD_ANNOUNCEMENTS_EMERGENCY_SWITCH_EXPLAIN' => '個々のお知らせの状態を変更せずに、全てのお知らせの表示/非表示を切り替えます。',
	'BOARD_ANNOUNCEMENTS_DISMISS_EXPLAIN'	=> '閲覧者は、お知らせを読んだ後に非表示にできます。',
	'BOARD_ANNOUNCEMENTS_REORDER_FILTERED'	=> 'お知らせの順序を変更するには、絞り込みを解除してください。',
	'BOARD_ANNOUNCEMENTS_FILTER_EMPTY'		=> '絞り込み条件に一致するお知らせはありません。',
	'BOARD_ANNOUNCEMENTS_BULK_ACTION'		=> '一括操作',
	'BOARD_ANNOUNCEMENTS_BULK_UPDATED'		=> '選択したお知らせを更新しました。',
	'BOARD_ANNOUNCEMENTS_DELETE_PERMANENTLY' => '完全に削除する',
	'BOARD_ANNOUNCEMENTS_PREVIEW_MOBILE'	=> 'モバイル幅',
	'BOARD_ANNOUNCEMENTS_JAVASCRIPT_REQUIRED' => 'プレビューとエディタの全機能を使用するには、JavaScript を有効にする必要があります。',

	'BOARD_ANNOUNCEMENTS_DELETE_SUCCESS'	=> '掲示板のお知らせを削除しました',
	'BOARD_ANNOUNCEMENTS_DELETE_ERROR'		=> '掲示板のお知らせを削除できませんでした',

	// Nested set exception messages (only appears in PHP error logging)
	// Translating these strings is optional.
	'BOARD_ANNOUNCEMENTS_LOCK_FAILED_ACQUIRE'	=> '掲示板のお知らせで、テーブルロックを取得できませんでした。別のプロセスがロックを保持している可能性があります。ロックは1時間のタイムアウト後に強制的に解除されます。',
	'BOARD_ANNOUNCEMENTS_INVALID_ITEM'			=> '指定されたお知らせは存在しません。',
	'BOARD_ANNOUNCEMENTS_INVALID_PARENT'		=> '指定されたお知らせには親がありません。',
));
