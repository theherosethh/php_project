# Doorlist (Laravel) - setup

These files go on top of a fresh Laravel project. They add the event booking system:
models, migrations, controllers, Blade views, routes, middleware, a booking service and a seeder.

## 1. Create the project
```
composer create-project laravel/laravel my-project
```

## 2. Copy these files into the project
Extract this zip so its folders (app, database, public, resources, routes) merge into `my-project`.
Say YES to overwrite when asked. Three default files are replaced:
`app/Models/User.php`, `database/seeders/DatabaseSeeder.php`, `routes/web.php`.
(You can ignore this SETUP-EVENT-BOOKING.md file.)

## 3. Run
```
cd my-project
php artisan migrate:fresh --seed
php artisan serve
```
Open http://127.0.0.1:8000

Needs the `pdo_sqlite` PHP extension (Laravel's default database is SQLite).
Using MySQL/XAMPP instead: create an empty database (e.g. `event_booking`) in phpMyAdmin and set in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_booking
DB_USERNAME=root
DB_PASSWORD=
```
then run `php artisan migrate:fresh --seed` again.

No npm / Vite is needed: Bootstrap and the fonts load from CDNs, CSS and JS are in `public/`.

## Demo logins
- Admin: admin@example.com / Admin123!
- Organizer: organizer@example.com / Organizer123!
- Visitor: user@example.com / User123!

Reset the data any time: `php artisan migrate:fresh --seed`

## Requirement map
- Auth: AuthController, `Hash::make` on register and in the seeder, `Auth::attempt` on login
- Roles: admin / organizer / user. `EnsureRole` middleware on route groups (routes/web.php) plus `User::canManage()` checks in controllers (server-side)
- CRUD + validation: EventController (events + ticket types), BookingController, UserController
- Relationships: category/user -> events, event -> ticket_types (one-to-many); bookings <-> ticket_types via booking_items (many-to-many, `Booking::ticketTypes()`)
- File upload: banner in EventController (image + mimes + max 2 MB, random file name via `hashName()`, saved in `public/uploads/banners`)
- AJAX: `public/js/event.js` calls JSON endpoints (availability polling, booking, waitlist)
- Search/filter: title, category and date range (`Event::scopeFilter`)
- Security: Eloquent / query builder bindings, Blade `{{ }}` escaping, `@csrf` on forms and `X-CSRF-TOKEN` on AJAX
- Overbooking: `App\Services\BookingService` re-checks capacity inside `DB::transaction` with `lockForUpdate`
- Seed data: `database/seeders/DatabaseSeeder.php`
- Stretch: booking reference + QR code, calendar view, waitlist, revenue on the dashboard
