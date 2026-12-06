# DuLeVibeCord

<p align="center">
  <img src="public/dulevibecord-mark.svg" alt="DuLeVibeCord logo" width="96">
</p>

DuLeVibeCord is an open-source web messenger for simple, comfortable conversations. It brings together private and group chats, friend requests, and a clean interface without requiring a separate database server.

The project is built with Laravel 12, PHP, Blade, SQLite, and Vite. The interface is responsive and includes dark, grape, and aqua themes.

## Features

- Register, sign in with an email address or username, and sign out.
- Find users by username and manage incoming friend requests.
- Create private conversations and group chats.
- Send messages, react to messages, and delete your own messages.
- Edit your profile and choose an interface theme.
- Use the responsive interface on desktop and mobile screens.

New messages are checked in the browser every four seconds. This version does not use WebSockets.

## Requirements

- PHP 8.2 or newer
- Composer 2
- Node.js 20.19+ or 22.12+, with npm
- PHP extensions: `ctype`, `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3`, `tokenizer`, `xml`, and `zip`
- Git, if you are cloning the repository

Check which PHP configuration is active with `php --ini`, and check enabled extensions with `php -m`.

## Run on Windows

Install PHP, Composer, Node.js, and Git first. Make sure `php`, `composer`, `node`, `npm`, and `git` are available in PowerShell. In particular, PHP must have the SQLite extensions enabled.

Open PowerShell and run:

```powershell
git clone https://github.com/YOUR_ACCOUNT/DuLeVibeCord.git
Set-Location DuLeVibeCord

if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
}

if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File -Path database/database.sqlite | Out-Null
}

composer install
php artisan key:generate
php artisan migrate
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8080
```

Replace `YOUR_ACCOUNT` in the clone URL with the GitHub account or organization that hosts the repository. Keep the server terminal open, then visit [http://127.0.0.1:8080/start](http://127.0.0.1:8080/start) and create an account.

If the repository is already on your computer, start from `Set-Location DuLeVibeCord`. The `.env` file and SQLite database are local files and are excluded from Git.

## Run on macOS or Linux

Install PHP 8.2+, Composer 2, Node.js, npm, and Git. From a terminal:

```bash
git clone https://github.com/YOUR_ACCOUNT/DuLeVibeCord.git
cd DuLeVibeCord

cp .env.example .env
mkdir -p database
touch database/database.sqlite

composer install
php artisan key:generate
php artisan migrate
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8080
```

Open [http://127.0.0.1:8080/start](http://127.0.0.1:8080/start) and register. If you already have a `.env` or database, keep your existing files and skip the corresponding copy or creation command.

## Frontend development

For live CSS and JavaScript updates, install dependencies with `npm ci`, then run the Laravel server and Vite in separate terminals:

```bash
php artisan serve --host=127.0.0.1 --port=8080
```

```bash
npm run dev
```

For a regular local run or a deployment build, use `npm run build` instead of keeping the Vite development server running. Use `php artisan serve` to start the application; it routes built frontend files correctly.

## Tests

Run the backend feature and unit tests with:

```bash
php artisan test
```

Check that production frontend assets compile with:

```bash
npm run build
```

## Configuration and data

The default database is SQLite at `database/database.sqlite`. Laravel uses the database for application data, sessions, cache, and queued jobs. The required tables are created by:

```bash
php artisan migrate
```

Application settings are read from `.env`. For local development, the defaults in `.env.example` are sufficient. Never publish a real `.env` file or production application key.

## Troubleshooting

- **`php` is not recognized:** Add the directory containing `php.exe` to the Windows `PATH`, reopen PowerShell, and check with `php -v`.
- **A PHP extension is missing:** Run `php --ini`, enable the required extension in the loaded `php.ini`, then reopen the terminal. SQLite requires both `pdo_sqlite` and `sqlite3`.
- **SQLite database cannot be opened:** Create `database/database.sqlite` as shown above and make sure the application can write to the `database` directory.
- **Vite manifest is missing:** Run `npm ci` and `npm run build` from the project root.
- **Port 8080 is already in use:** Choose another port, for example `php artisan serve --host=127.0.0.1 --port=8081`, and open the matching URL.
- **The page still shows old styles:** Hard-refresh the browser with `Ctrl+F5`.

## License

DuLeVibeCord is available under the [MIT License](LICENSE).
