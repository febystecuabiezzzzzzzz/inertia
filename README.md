<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Nexadesk workspace

This project uses Laravel 12, Inertia.js, Vue 3, Tailwind CSS, and MySQL. It includes a public landing page, Breeze authentication, a protected dashboard, and account-scoped CRUD for posts, ebooks, and tutorial sets.

### Local setup with Laragon

1. Start Apache and MySQL in Laragon, then create the MySQL database configured in `.env`.
2. Set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. Keep credentials local and do not commit them.
3. Install dependencies and prepare the database:

   ```powershell
   composer install
   npm install
   php artisan migrate
   ```

   Run `php artisan key:generate` only if `APP_KEY` is empty in `.env`.

4. Run the Laravel and Vite development servers in separate terminals:

   ```powershell
   php artisan serve
   ```

   ```powershell
   npm run dev
   ```

5. Open `http://127.0.0.1:8000/`, register an account, and sign in. Posts, ebooks, and tutorial sets require authentication and are scoped to the signed-in account.

For a production asset build, run `npm run build`. The test suite uses an isolated in-memory SQLite database; enable the PHP `pdo_sqlite` and `sqlite3` extensions before running tests.

## Deploy to Vercel

This project can run on Vercel's Container Runtime (currently in beta), using the root `Dockerfile`. The app needs an external MySQL database; the container's local filesystem is not persistent, so do not use it for user uploads or other data that must survive a restart.

1. Create a MySQL database with a provider that allows connections from Vercel. Install the Vercel CLI through `npx` and sign in:

   ```powershell
   npx vercel@latest login
   npx vercel@latest link
   ```

2. Select the linked Vercel project and set its framework to Container:

   ```powershell
   npx vercel@latest project update --framework container --yes
   ```

3. In the Vercel project dashboard, open **Settings > Environment Variables** and add these for **Production**:

   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY`: generate locally with `php artisan key:generate --show`; add the output only to Vercel, never to source control.
   - `APP_URL`: use the Vercel `*.vercel.app` URL assigned to the project.
   - `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`: use the values from the database provider.
   - `SESSION_DRIVER=database`, `CACHE_STORE=database`, and `QUEUE_CONNECTION=database`.
   - `LOG_CHANNEL=stderr`

4. Run the migrations against the production database, using the Production variables configured in Vercel:

   ```powershell
   npx vercel@latest env run --environment=production -- php artisan migrate --force
   ```

5. Deploy:

   ```powershell
   npx vercel@latest --prod
   ```

6. Open the assigned `*.vercel.app` URL and verify the landing page, registration, login, and dashboard. Add a custom domain later in **Settings > Domains** if needed.

The deployment uses Vercel's beta Container Runtime and inherits Vercel Functions' limits and pricing. Docker Desktop is not needed for a remote CLI deployment; it is needed only for local container testing.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
