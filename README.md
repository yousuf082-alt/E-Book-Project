<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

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

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## PDF & audio uploads, format catalogue, sample data

**Admin > Books > Add a title / Edit** now shows fields according to the chosen format:

| Format | Stock | Upload |
|---|---|---|
| Hard copy | yes (shipped) | none — works exactly as before |
| PDF edition | no (digital) | **PDF file, required** (max 20 MB) → `storage/app/editions` |
| Audio CD | yes (shipped) | **audio file, optional** (mp3/wav/ogg/m4a/aac/flac, max 50 MB) → `storage/app/audio` |

* Files are stored on the **private** disk, never in `/public`. Short-summary PDFs are served only to buyers
  (`orders.pdf`, `orders.read`); full-story audio is streamed at `/books/{id}/audio` (seekable) **only to members
  who bought that title** (and to admins previewing it). Both are presented only in **My Library** after purchase;
  the catalogue and book detail pages show no audio player and no Read/Download buttons.
* Audio titles are narrated storytelling (audiobook style), not music. The bundled sample `.mp3` files are short
  placeholder clips: upload the real narrated recordings from Admin > Books > Edit.
* Admins can download the stored originals from the inventory table (`admin/books/{id}/files/{pdf|audio}`).
* Deleting a title now also deletes its PDF/audio/cover files. On edit you can replace the file, or tick
  "Remove the current audio file".
* Catalogue (`/catalogue`): when "All formats" is selected the list is split into **Hard copies / PDF books /
  Audio CDs** sections; the format chips show counts, and each chip filters to one format. Admin inventory has the same tabs.

### Setup after pulling these changes
```bash
php artisan migrate                       # adds audio_* / pdf_size columns (existing data untouched)
php artisan storage:link                  # needed for cover images (public disk)
php artisan db:seed                       # 10 PDF books + 10 audio CDs + 10 dealers (idempotent)
# or individually:
php artisan db:seed --class=SampleCatalogueSeeder
php artisan db:seed --class=SampleDealerSeeder
```
Large uploads: in `php.ini` set `upload_max_filesize = 64M` and `post_max_size = 70M`, then restart the server
(the PHP default of 2 MB will reject most audio files).

Sample files live in `database/seeders/sample-assets/` (generated demo PDFs and synthesised audio — no
copyrighted content). Dealer names/phone numbers are fictional.
