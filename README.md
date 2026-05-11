# PortoMate - Backend API 🚀

Backend API service for **PortoMate**, a student portfolio and academic record management system. Built with modern PHP and the Laravel framework, this service provides robust RESTful APIs and secure authentication for the PortoMate mobile application.

## 🛠 Tech Stack
* **Framework:** Laravel 11
* **Database:** MySQL
* **Authentication:** Laravel Sanctum (Token-based)

## ✨ Features
* **Secure Authentication:** User registration and login using Sanctum API tokens.
* **Profile Management:** Manage student data including NIS, Major, and Class details.
* **Portfolio System:** Complete CRUD operations for student project showcases.
* **Certification Records:** Manage and serve academic and professional certificates data.

## 🚀 Getting Started

### Prerequisites
* PHP >= 8.2
* Composer
* MySQL Database

### Installation

1. Clone the repository:
   ```bash
   git clone <your-repo-url>
Install PHP dependencies:

Bash
composer install
Setup environment variables:

Bash
cp .env.example .env
php artisan key:generate
Configure your .env file with your MySQL database credentials (e.g., DB_DATABASE=PortoMate).

Run database migrations to create the tables:

Bash
php artisan migrate
Start the local development server (accessible via mobile/network):

Bash
php artisan serve --host 0.0.0.0
