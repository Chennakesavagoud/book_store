
# Online Book Store – Laravel Project

A simple online book store built with Laravel 12. Admin can manage books and categories. Visitors can browse books and see recommendations from OpenLibrary API.

---

## Features

### For Visitors (Public)
- Home page – shows recent books from store and books from OpenLibrary API.
- Book listing – browse all books, search by title/author, filter by category.
- Book details – view full book information (title, author, description, price, availability, cover image).

### For Admin
- Secure login – only admin users can access dashboard.
- Categories management – add, edit, delete categories.
- Books management – add, edit, delete books with cover image upload.
- Dashboard – view total categories, total books, available books count.

### API Integration
- Uses OpenLibrary API to fetch recommended books on home page.
- Displays book cover, title, author, and a mock price (OpenLibrary does not give real prices).

---

## Admin Credentials

- Email: admin@gmail.com
- Password: password123

You can change the admin user by editing the seeder or creating a new user manually.

---

## How to Run the Project

Follow these steps one by one to get the project running on your computer.

### Step 1: Prerequisites
Make sure you have installed:
- PHP 8.2 or higher
- Composer
- MySQL
- Node.js and NPM

### Step 2: Clone or Download the Project


cd book_store

## Step 3: Install PHP Dependencies

composer install

## Step 4: Environment Configuration

Copy the example environment file:

cp .env.example .env

Then open the .env file and set your database details like this:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_store
DB_USERNAME=root
DB_PASSWORD=

## Step 5: Generate Application Key

php artisan key:generate


## Step 6: Install and Build Frontend Assets

npm install
npm run build

## Step 7: Run Database Migrations

php artisan migrate


## Step 8: Seed the Admin User

php artisan db:seed --class=AdminUserSeeder
This creates an admin user with email admin@gmail.com and password password123.

## Step 9: Create Storage Link (for book cover images)

php artisan storage:link


## Step 10: Start the Development Server

php artisan serve


## How to Access Admin Panel

Go to http://127.0.0.1:8000/login

Enter the admin email and password given above.

After login, you will see the admin dashboard.

Use the dashboard menu to manage categories and books.


## API Integration Details

API used: OpenLibrary Search API

Endpoint: https://openlibrary.org/search.json?q=javascript&limit=8

Displayed on: public home page (section "Recommended from OpenLibrary API")

Data shown: book cover, title, author, mock price (because OpenLibrary has no pricing data)

## Technologies Used

Laravel 12

MySQL

Laravel Breeze (authentication)

Bootstrap 5 (public frontend)

Custom CSS (admin panel)

OpenLibrary REST API


