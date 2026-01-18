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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


# Bike Comparison & EMI Calculator (React + Laravel)

A full-stack web application to compare bikes and calculate EMI.
Built using React for frontend and Laravel for backend REST API with admin panel.

## Features
- Bike listing from database
- Compare two bikes
- EMI calculator
- Laravel admin panel (CRUD)
- REST API integration
- Responsive UI

## Tech Stack
- React.js
- Laravel 10
- MySQL
- Axios
- Bootstrap

## Installation

### Backend (Laravel)
```bash
composer install
php artisan migrate
php artisan serve



👉 **Ye README recruiter ko clear picture deta hai**

---

# ✅ 2️⃣ INTERVIEW QUESTIONS (FROM THIS PROJECT)

### 🔹 React Questions
**Q1. API call React me kaise ki?**  
👉 Axios + useEffect ka use kiya

**Q2. Component structure kaise design ki?**  
👉 Reusable components (BikeCard, EMI Calculator)

**Q3. State management kaise handle ki?**  
👉 useState + props

---

### 🔹 Laravel Questions
**Q4. REST API kya hoti hai?**  
👉 Frontend & backend ke beech data exchange ka standard

**Q5. CRUD ka matlab?**  
👉 Create, Read, Update, Delete

**Q6. Migration ka use?**  
👉 Database structure version control ke liye

---

### 🔹 Full Stack Questions
**Q7. React & Laravel kaise connect kiya?**  
👉 Axios se Laravel API call

**Q8. CORS error kaise fix kiya?**  
👉 Laravel `config/cors.php`

👉 **Agar aap ye jawab bol sakte ho = job ready**

---

# ✅ 3️⃣ DATABASE SEED DATA (REALISTIC DATA)

### 📄 `database/seeders/BikeSeeder.php`
```php
use App\Models\Bike;
use Illuminate\Database\Seeder;

class BikeSeeder extends Seeder
{
    public function run()
    {
        Bike::insert([
            [
                'name' => 'Hero Splendor',
                'price' => 75000,
                'interest_rate' => 9,
                'tenure' => 36,
            ],
            [
                'name' => 'Bajaj Pulsar 150',
                'price' => 110000,
                'interest_rate' => 10,
                'tenure' => 36,
            ],
            [
                'name' => 'TVS Apache 160',
                'price' => 120000,
                'interest_rate' => 10,
                'tenure' => 48,
            ]
        ]);
    }
}
