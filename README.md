# 🍴 CloneEloquentModel

> A technical demonstration of intelligent model duplication and Many-to-Many relationship management in Laravel.

---

## 📝 Project Overview
This project explores the **cloning method** within the Laravel ecosystem. The core objective is to allow users to create new meals within a menu by using existing meals as templates, significantly speeding up the data entry process while maintaining relational integrity.

---

## 🚀 Key Features
* **Menu Management**: Create custom meals with specific ingredient selections.
* **Dynamic Display**: View a comprehensive list of all registered meals and their components.
* **Smart Duplication**: Generate new meals instantly by modifying or cloning an existing record.

---

## 🛠️ Technical Stack
| Component | Technology |
| :--- | :--- |
| **Backend** | Laravel 12 / PHP 8.2 |
| **Frontend** | Blade Templates |
| **Database** | MySQL |



---

## 📦 Installation Guide

Follow these steps to get the project running locally:

### 1. Clone the repository
```bash
git clone [https://github.com/Maelguedou/clone](https://github.com/Maelguedou/clone)
cd clone

### 2. Install dependencies
composer install
npm install && npm run build

###3. Environment configuration
cp .env.example .env
php artisan key:generate

###4. Database setup
php artisan migrate