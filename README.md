# Christoper A. Isiderio | IT 110 final portfolio

The midterm portfolio now uses the Laravel Vue Starter Kit with Inertia, Vue, FormKit and SQLite. The owner can publish work and read visitor messages. The profile, skills and experience live in `resources/js/pages/Welcome.vue`. Original images, fonts and styles are under `public/`.

## Fresh installation

Clone the repository and enter the project folder.

~~~sh
git clone https://github.com/christoperisiderio/Portfolio-Activity.git](https://github.com/christoperisiderio/Final-Project-CSC110.git
cd Portfolio-Activity
~~~

Use PHP 8.4 with PDO SQLite, SQLite3, mbstring, curl, OpenSSL, fileinfo, DOM and XML, Composer 2, and Node.js 22.12+ with npm. Run these commands from the repository root on a new checkout.

```sh
composer install
php -r "copy('.env.example', '.env');"
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
npm ci
npm run build
php artisan portfolio:owner
php artisan serve
```

Enter an email and a password of 12–72 characters when prompted. The command creates a verified owner and refuses a second owner. Public registration is disabled. Never commit credentials, the SQLite file or the local environment file. The seed adds four demo projects to an empty projects table. Skip seeding if you want an empty portfolio.

Open [the portfolio](http://127.0.0.1:8000) and use **Owner sign in** in the footer or open [the dashboard](http://127.0.0.1:8000/dashboard). Use **Manage Projects** in the sidebar to add, edit or delete work. Commas separate category tags. A blank URL hides the external link. **Inbox** contains contact submissions and lets you mark them as read.

For frontend development run `npm run dev` in another terminal or rebuild after changes.

## Verification

Chrome checks used a separate SQLite database. At 1440 and 390 pixels, the public page and management panel fit the viewport. Opening management while signed out led to sign-in and returned to management after login. A missing title produced an inline error. Adding, editing and deleting a project changed the public list after refreshing. A contact submission appeared in the inbox and could be marked read.

Run `php artisan test` after building. Feature tests cover non-owner denial, disabled registration, invalid titles and URLs, and persistence. Run `npm run types:check` for Vue and TypeScript.

![Public portfolio](docs/portfolio.png)
![Owner dashboard](docs/dashboard.png)
![Project management](docs/projects.png)

[Phone portfolio](docs/mobile.png) · [Phone management panel](docs/mobile-projects.png)
