Afforium BackEnd Assessment
Laravel API-only backend that acts as a clean layer over the rick and morty public API
it proxies requests, normalizes responses, handles pagination + search, chaches responses, and returns clean error messages.

Requirements:
PHP 8.1+
Laravel 10+
Composer

Setup / Installation:
composer install
cp .env.example .env
php artisan key:generate

Environment Variables:
add this to .env:
API_BASE_URL=https://rickandmortyapi.com/api
API_TIMEOUT=5
API_TTL_CACHE=600

CACHE_STORE=database

Run the project :
php artisan serve

endpoints:
1- List Characters 
GET http://127.0.0.1:8000/api/chracters
Query params : 
page
name

2- Character details
GET http://127.0.0.1:8000/api/chracter/{id}

Caching:
use laravel cache (Cache::remember)to cache:
characters list per (page + name)
single character details per id

Architecture Decisions
API-only: uses routes/api.php and returns JSON only (no Blade).
Service layer (app/Services/ApiService.php):
Controller layer


Testing:
Run tests:
php artisan test

Tests use Http::fake() to mock upstream responses so tests are fast and reliable.