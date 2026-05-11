# 📚 Online Book Store - Laravel Interview Task

A premium, feature-rich Online Book Store built with **Laravel 11**. This project demonstrates clean MVC architecture, responsive UI design, and advanced API integration.

## 🚀 Unique Features
- **Dual Search Experience:** 
    - **Our Inventory:** Search through the shop's local database.
    - **World Library (Global Search):** Real-time integration with the **Google Books API** allowing users to explore millions of titles globally even if they aren't in stock.
- **Enhanced Metadata:** Automatic fetching of page counts, ratings, and descriptions via ISBN integration.
- **Premium UI/UX:** Built with a custom design system using the 'Outfit' font, glassmorphism effects, and a modern color palette.
- **Admin Suite:** Full dashboard for managing books, stock, pricing, and availability.

## 🛠️ Tech Stack
- **Backend:** Laravel 11 (PHP 8.3)
- **Frontend:** Blade Templates, Vanilla CSS (Modern Grid/Flexbox)
- **Database:** MySQL
- **APIs:** Google Books API

## ⚙️ Setup Instructions

### 1. Installation
1. Clone the repository and navigate to the folder.
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Copy the environment file:
   ```bash
   cp .env.example .env
   ```
4. Generate the application key:
   ```bash
   php artisan key:generate
   ```

### 2. Database & Seeding
1. Configure your database settings in the `.env` file.
2. Run migrations and seed sample data:
   ```bash
   php artisan migrate --seed
   ```

### 3. Run the Application
1. Start the local development server:
   ```bash
   php artisan serve
   ```
2. Open your browser and go to: `http://localhost:8000`

## 📁 Project Structure
- `app/Http/Controllers`: Logic for Storefront and Admin CRUD.
- `resources/views`: Clean Blade templates organized by modules.
- `database/migrations`: Relational schema for Books and Categories.
- `routes/web.php`: Structured routing for Public and Admin areas.

---
*Developed for the Laravel Developer Interview Task [Exp: 1-3 Years].*
