# phpBB 拡張モジュール 日本語言語パック

phpBB 3.3 系の拡張モジュールを日本語化する、非公式の言語パックです。日本語の言語ファイルだけを収録しています。拡張モジュール本体は、それぞれの配布元から入手してください。

## 収録している言語パック

| 拡張モジュール | 対応バージョン | 機能 | ダウンロード |
| --- | --- | --- | --- |
| [Board Announcements](https://github.com/phpbb-extensions/boardannouncements) | 2.0.1 | 掲示板全体にお知らせを表示する | [phpbb_boardannouncements_v2.0.1_ja.zip](https://github.com/tk6904/phpbb-extensions-lang-pack-ja/raw/main/phpbb_boardannouncements_v2.0.1_ja.zip) |
| [Recent Topics NG](https://github.com/IMC-GER/RecentTopicsNG) | 1.2.4 | 掲示板トップなどに最新トピックの一覧を表示する | [imcger_recenttopicsng_v1.2.4_ja.zip](https://github.com/tk6904/phpbb-extensions-lang-pack-ja/raw/main/imcger_recenttopicsng_v1.2.4_ja.zip) |

対応バージョンは、翻訳の元にした英語版のバージョンです。

## 必要なもの

- phpBB 本体の日本語言語パック（[phpbb-language-pack](https://github.com/tk6904/phpbb-language-pack) など、言語コードが `ja` のもの）
- 拡張モジュール本体と、その動作環境

| 拡張モジュール | phpBB | PHP |
| --- | --- | --- |
| Board Announcements 2.0.1 | 3.3.2 以上 | 7.1.3 以上 |
| Recent Topics NG 1.2.4 | 3.3.5 以上 3.4.0 未満 | 8.0 以上 8.6 未満 |

## インストール

1. 拡張モジュール本体を、phpBB の `ext/` フォルダに設置します。
2. 上の表から言語パックの zip をダウンロードして展開します。
3. 展開してできたフォルダ（`phpbb` または `imcger`）の中の `ja` フォルダを、次の場所にアップロードします。

   ```text
   ext/phpbb/boardannouncements/language/ja/
   ext/imcger/recenttopicsng/language/ja/
   ```

4. 管理用コントロールパネルの「カスタマイズ」→「拡張モジュールの管理」で、拡張モジュールを有効化します。すでに有効な場合は、管理用コントロールパネルのトップページで「キャッシュの消去」を実行します。

ユーザーの言語設定が日本語になっていれば、拡張モジュールの表示が日本語に切り替わります。

拡張モジュール本体を更新するときに古いフォルダを削除すると、`ja` フォルダも消えます。その場合は、手順 3 と 4 をやり直してください。

## 翻訳の誤りを見つけたら

[Issues](https://github.com/tk6904/phpbb-extensions-lang-pack-ja/issues) でお知らせください。

## ライセンス

[GNU General Public License v2.0](LICENSE)

各拡張モジュールの著作権は、それぞれの開発者に帰属します。
