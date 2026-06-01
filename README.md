## アプリケーション名

KURAHASHI-CONTACTFORM

## 環境構築

リポジトリからダウンロード

```
git clone git@github.com:kurahasy703/kurahashi-contactform.git

cd kurahashi-contactform

docker-compose up -d --build
```

---

### Laravel環境構築

```
docker-compose exec php bash
```

```
composer install
```

---

### .envファイル作成

```
cp .env.example .env
```

.envファイルを以下のように修正

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```

---

### アプリケーションキー作成

```
php artisan key:generate
```

---

### マイグレーション実行

```
php artisan migrate
```

---

### シーディング実行

```
php artisan db:seed
```

---

### シンボリックリンク作成

```
php artisan storage:link
```

---

### 権限設定

"The stream or file could not be opened" エラーが発生した場合

```
chmod -R 777 storage bootstrap/cache
```

## 使用技術(実行環境)

言語/フレームワーク: PHP 8.1, Laravel 8.x
データベース: MySQL
インフラ: Docker / Docker Compose
認証: Fortify

## URL

お問い合わせ入力画面: /
管理画面（ログインが必要）: /admin
ユーザー登録画面: /register
ログイン画面:http://localhost/login

## ER図

![ER図](ER.drawio.png)作成
