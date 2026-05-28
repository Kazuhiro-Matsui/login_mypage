# login_mypage

素の PHP（フレームワーク非使用）+ PDO + MySQL で作った、**会員登録 → ログイン → マイページ閲覧 → プロフィール編集 → ログアウト** という一連のフローを学ぶための学習用 Web アプリです。Laravel などのフレームワークに触れる前に、「セッション・Cookie・PDO・ファイルアップロード・画面遷移」を素の PHP で一度通しで書いてみることを目的にしています。

> ⚠️ **学習用プロジェクトです**。パスワード平文保存、PDO 認証情報のハードコード、出力エスケープ漏れなど、**そのままでは本番運用できない既知の問題が複数あります**（後述）。

---

## 🧭 採用担当者向け要約

| 項目 | 内容 |
|---|---|
| **位置づけ** | フレームワーク（Laravel など）を使わず、素の PHP でセッション認証一式を実装した学習用アプリ |
| **ドメイン** | 会員制サイトの最小構成（登録・ログイン・マイページ・編集・ログアウト） |
| **アーキテクチャ** | 1 ファイル = 1 画面の手続き型 PHP。フォーム → 確認 → 登録／更新の 3 段階遷移 |
| **技術スタック** | PHP（PDO）, MySQL, HTML / CSS, ファイルアップロード（`move_uploaded_file`） |
| **学習で身につけたこと** | `session_start()` / `$_SESSION`、`setcookie` による「ログイン保持」、PDO のプリペアドステートメント、`enctype="multipart/form-data"` での画像アップロード、画面遷移と `header("Location: ...")` リダイレクト |

---

## 🎯 背景・目的

`kazuhiro_board`（Laravel）に取り組む前のステップとして、**「フレームワークが裏で何をやってくれているのか」を素の PHP で書いて理解する** ことを目的にしました。具体的には次を素朴な PHP で再現しています。

- ルーティング → ファイル名そのものを URL に
- コントローラ → 各 `.php` ファイルの先頭処理
- モデル → `PDO` 直接利用
- ビュー → 同じ `.php` 内の HTML
- 認証 → `$_SESSION['user']` に丸ごと格納
- 「ログイン状態保持」 → `setcookie` で 30 日

`register → register_confirm → register_insert` のように **確認画面を挟む 3 段階フォーム** も意識して実装しました。

---

## 🧩 画面・処理一覧

| ファイル | 役割 |
|---|---|
| `index.php` | トップページ（「新規登録」「ログイン」ボタン） |
| `register.php` | 会員登録フォーム（氏名・メール・パスワード・確認・写真・コメント） |
| `register_confirm.php` | 入力内容の確認画面。プロフィール画像を `./img/` に保存 |
| `register_insert.php` | 確認後の DB INSERT 処理 → `after_register.html` へリダイレクト |
| `after_register.html` | 登録完了ページ |
| `login.php` | ログインフォーム。Cookie からメール／パスワードの初期値を復元 |
| `login_check.php` | 認証処理。成功で `$_SESSION['user']` に保存、「ログイン保持」ON 時に Cookie へ 30 日保存 |
| `mypage.php` | マイページ。セッション未保持なら `login.php` へリダイレクト |
| `mypage_hensyu.php` | プロフィール編集フォーム（「hensyu」＝編集） |
| `mypage_update.php` | 編集内容を DB UPDATE → セッション再読み込み → `mypage.php` |
| `log_out.php` / `logout.php` | `session_destroy()` でログイン解除（ほぼ同じ機能の 2 ファイル） |
| `test_db.php` | DB 接続疎通確認用の小スクリプト |
| `index.css` / `login.css` / `register.css` / `register_confirm.css` / `mypage.css` / `mypage_hensyu.css` | 各画面用スタイル |
| `img/` | プロフィール画像の保存先（アップロード時に自動生成） |

### 画面遷移図

```text
index.php
  ├── register.php ──► register_confirm.php ──► register_insert.php ──► after_register.html
  │                              │
  │                              └── 画像を ./img/ に保存
  │
  └── login.php ──► login_check.php ──► mypage.php
                                            ├── mypage_hensyu.php ──► mypage_update.php ──► mypage.php
                                            └── log_out.php / logout.php ──► login.php
```

---

## 🗃️ データベース

DB 名は `lessonphp`、テーブル名は `login_mypage` を想定しています。`register_insert.php` / `login_check.php` / `mypage_update.php` の SQL から、最低限以下のカラムが必要です。

| カラム | 型（推定） | 用途 |
|---|---|---|
| `id` | INT AUTO_INCREMENT PRIMARY KEY | 主キー |
| `name` | VARCHAR | 氏名 |
| `mail` | VARCHAR | メールアドレス（ログイン ID として使用） |
| `password` | VARCHAR | パスワード（**現状は平文保存**） |
| `picture` | VARCHAR | アップロードしたプロフィール画像のファイル名 |
| `comments` | TEXT | 自己紹介コメント |

セットアップ用の DDL 例：

```sql
CREATE DATABASE IF NOT EXISTS lessonphp
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE lessonphp;

CREATE TABLE IF NOT EXISTS login_mypage (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(50)  NOT NULL,
  mail      VARCHAR(255) NOT NULL UNIQUE,
  password  VARCHAR(255) NOT NULL,
  picture   VARCHAR(255) DEFAULT NULL,
  comments  TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## 🛠️ 技術選定の理由

- **素の PHP**：フレームワークが抽象化している「セッション・リダイレクト・SQL・テンプレート」を 1 階下の視点で書いてみるため。
- **PDO + プリペアドステートメント**：SQL インジェクション対策の基本作法を体に入れるため（`bindValue`、プレースホルダ）。
- **MySQL**：XAMPP / MAMP などローカル環境で手早く起動できるため。
- **3 段階フォーム（入力 → 確認 → 登録）**：実務でよくあるパターンを写経的に体験するため。

---

## 🚀 実行方法

### 1. 前提

- PHP 7.4 以上（8.x でも動作するはず）
- MySQL 5.7+ / 8.x
- Apache などの Web サーバ（XAMPP / MAMP / `php -S` のいずれでも可）

### 2. ソース取得

```bash
git clone https://github.com/Kazuhiro-Matsui/login_mypage.git
cd login_mypage
```

### 3. データベース準備

MySQL に接続し、上記 DDL で `lessonphp` データベースと `login_mypage` テーブルを作成します。

```bash
mysql -u root -p < schema.sql   # 上記 DDL を schema.sql として保存した場合
```

### 4. DB 接続情報の差し替え（**必須**）

現状、以下のファイルに `root` / `Kazuhiro63@` というローカル開発用のパスワードがハードコードされています。**ご自身の環境に書き換えてください**。

- `register_insert.php`
- `login_check.php`
- `mypage_update.php`
- `test_db.php`

```php
$pdo = new PDO("mysql:dbname=lessonphp;host=localhost;", "root", "あなたのパスワード");
```

> セキュリティ的には `getenv()` などで環境変数から取るのが望ましく、本来は 1 ファイル（例：`config.php`）に集約すべきです（後述のリファクタ候補）。

### 5. 起動

#### A. XAMPP / MAMP を使う場合

リポジトリを `htdocs/login_mypage/` 配下に置き、ブラウザで `http://localhost/login_mypage/index.php` を開く。

#### B. PHP ビルトインサーバで手早く確認する場合

```bash
php -S localhost:8000
```

ブラウザで `http://localhost:8000/index.php` を開きます。

### 6. 動作確認の流れ

1. `index.php` → 「新規登録」
2. 氏名・メール・パスワード・プロフィール写真・コメントを入力 → 「登録する」
3. 確認画面で内容を確認 → 「登録する」
4. 登録完了 → ログイン画面で同じメールアドレス／パスワードでログイン
5. マイページに情報が表示される → 「編集する」で内容更新 → 「ログアウト」

`test_db.php` にアクセスすると `接続成功` と表示されれば、DB 接続設定は OK です。

---

## 📚 学んだこと

- `session_start()` + `$_SESSION` でユーザー状態を保持する基本パターン
- `setcookie()` による「次回からメール／パスワードを覚える」ログイン保持機能
- PDO の `prepare()` / `bindValue()` / `execute()` の使い分け
- `enctype="multipart/form-data"` と `$_FILES`、`move_uploaded_file()` を使ったファイルアップロード
- `header("Location: ...")` + `exit` による画面遷移
- 「入力 → 確認 → 登録」3 段フォームの実装パターン（`hidden` フィールドでデータを引き継ぐ）

---

## ⚠️ 限界・既知の課題（リファクタ候補）

このアプリは **学習用** なので、実運用前提では次のような問題があります。次に手を入れる時に直したいリストとしてメモしておきます。

- **パスワードが平文保存・平文比較**：`password_hash()` / `password_verify()` を使うべき。
- **「ログイン状態を保持する」で Cookie に平文パスワードを保存**：本来は「ログイン保持用のトークン（remember_token）」を発行して DB と紐付けるべき。
- **DB 認証情報のハードコード**：`config.php` に集約し、`.env` や環境変数経由に。リポジトリには `config.example.php` のみ含める。
- **XSS 対策不足**：`mypage.php` や `register_confirm.php` で `$_POST` / `$_SESSION` の値を `htmlspecialchars()` を通さずに `echo` している箇所がある。
- **CSRF 対策なし**：登録・更新・ログアウトに CSRF トークン未導入。
- **アップロードファイルの検証不足**：ファイル名がそのまま `./img/` に保存されるため、拡張子偽装・パストラバーサルのリスク。MIME チェックとファイル名再生成が必要。
- **`log_out.php` と `logout.php` が重複**：実質同じ処理。どちらかに統一すべき。
- **エラー処理が `die()` 中心**：ユーザー向けエラーページ＋ロガーへ切り出すのが望ましい。
- **メールアドレスの重複チェック未実装**：`register_insert.php` は `mail` のユニーク制約に頼っており、UI 側で事前チェックしていない。
- **テストなし**：自動テスト 0。

---


---

## 🗂️ ファイル構成（抜粋）

```text
login_mypage/
├─ index.php                # トップ
├─ index.css
├─ register.php             # 登録フォーム
├─ register_confirm.php     # 登録確認
├─ register_insert.php      # 登録 INSERT
├─ after_register.html      # 登録完了
├─ register.css / register_confirm.css
├─ login.php                # ログインフォーム
├─ login_check.php          # 認証処理
├─ login.css
├─ mypage.php               # マイページ
├─ mypage_hensyu.php        # プロフィール編集
├─ mypage_update.php        # 編集 UPDATE
├─ mypage.css / mypage_hensyu.css
├─ log_out.php / logout.php # ログアウト（重複）
├─ test_db.php              # DB 接続疎通確認
└─ img/                     # プロフィール画像保存先
```

---

## 👤 Author

**Kazuhiro Matsui** — GitHub: [@Kazuhiro-Matsui](https://github.com/Kazuhiro-Matsui)
