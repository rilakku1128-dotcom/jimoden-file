# ジモデンファイルを GitHub で管理する手順

GitHub アカウントを作成しました。次のステップでリポジトリを作成し、このプロジェクトをプッシュします。

---

## 事前準備：Git のインストール

1. **Git が入っているか確認**
   - Cursor や VS Code のターミナルで `git --version` を実行
   - バージョンが表示されれば OK

2. **インストールされていない場合**
   - https://git-scm.com/download/win から「Windows」用をダウンロードしてインストール
   - インストール後、Cursor を一度閉じて開き直す

---

## ステップ 1：GitHub で新しいリポジトリを作る

1. ブラウザで **https://github.com** にログイン
2. 右上の **「+」** → **「New repository」** をクリック
3. 次のように入力：
   - **Repository name**: `jimoden-file` など（好きな名前でOK）
   - **Description**: 「ジモデン 電気工事業者サイト ソースコード」など（任意）
   - **Public** を選択
   - **「Add a README file」はチェックしない**（既にローカルにファイルがあるため）
4. **「Create repository」** をクリック
5. 作成後、**「…or push an existing repository from the command line」** のところに表示されるコマンドをメモ（あとで使います）

---

## ステップ 2：このフォルダで Git を初期化してプッシュする

**ジモデンファイル** のフォルダを開いた状態で、Cursor のターミナル（`` Ctrl+` ``）で以下を**順番に**実行します。

```powershell
# 1. プロジェクトフォルダに移動（パスは自分の環境に合わせてください）
cd "c:\Users\plo23\OneDrive\デスクトップ\ジモデンファイル"

# 2. Git リポジトリとして初期化
git init

# 3. 初回のみ：名前とメールを設定（GitHub に登録したメール推奨）
git config user.name "あなたのGitHubユーザー名"
git config user.email "あなたのGitHubのメールアドレス"

# 4. 全ファイルをステージング
git add .

# 5. 最初のコミット
git commit -m "Initial commit: ジモデンファイル プロジェクト"

# 6. メインブランチ名を設定（GitHub の標準に合わせる）
git branch -M main

# 7. GitHub のリポジトリを「リモート」として追加
#    以下の YOUR_USERNAME と YOUR_REPO を、実際のGitHubユーザー名・リポジトリ名に書き換えてください
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git

# 8. GitHub にプッシュ
git push -u origin main
```

- **YOUR_USERNAME** → GitHub のユーザー名（例: `tanaka-taro`）
- **YOUR_REPO** → ステップ 1 で作ったリポジトリ名（例: `jimoden-file`）

プッシュ時に **GitHub のユーザー名とパスワード** を聞かれた場合：
- パスワードには **Personal Access Token (PAT)** を使います（通常のログイン用パスワードは使えません）
- PAT の作り方: GitHub → **Settings** → **Developer settings** → **Personal access tokens** → **Generate new token**

---

## ステップ 3：今後の運用（変更を GitHub に反映する）

```powershell
cd "c:\Users\plo23\OneDrive\デスクトップ\ジモデンファイル"

git add .
git status
git commit -m "〇〇を修正しました"
git push
```

- `git status` で変更されたファイルを確認
- `git commit -m "..."` のメッセージは、何をしたか分かるように書く

---

## .gitignore について

プロジェクト直下の `.gitignore` で、次のファイル・フォルダは **Git に含めない** ようにしてあります。

- `_notes/` … OneDrive 同期用
- `.tmp.driveupload/` … 同上
- `.DS_Store` など OS の一時ファイル

必要なら `.gitignore` に追記して、除外するファイルを増やせます。

---

## 困ったとき

| 状況 | 対処 |
|------|------|
| `git` と打っても反応しない | Git をインストールし、Cursor を再起動 |
| `git push` で認証エラー | Personal Access Token を使う、または GitHub Desktop の利用を検討 |
| 日本語パスでエラー | ターミナルで `chcp 65001` を実行してから再度試す |

---

リポジトリの URL ができたら、チームで共有したり、Cursor の「Clone」で別 PC から取得したりできます。
