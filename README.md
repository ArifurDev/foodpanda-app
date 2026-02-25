# 🍔 Foodpanda Application

JWT Based Single Sign-On (SSO) Client

This is a Laravel-based Foodpanda application that works as the **Client
Application** in a JWT-based Single Sign-On (SSO) system.

When a user logs in to the Ecommerce application, they are automatically
authenticated in this Foodpanda application using JWT token
verification.

------------------------------------------------------------------------

## 🚀 Features

-   Laravel 11 Application
-   JWT Token Verification
-   SSO Auto Login
-   Secure Dashboard Access
-   Authentication Middleware Protection
-   Clean Architecture
-   Production Ready Setup

------------------------------------------------------------------------

## 🧰 Tech Stack

-   Laravel
-   PHP 8+
-   MySQL
-   JWT (tymon/jwt-auth)
-   Bootstrap (Blade UI)

------------------------------------------------------------------------

# 📦 Installation Guide

## 1️⃣ Clone the Repository

    git clone https://github.com/ArifurDev/foodpanda-app.git
    cd foodpanda-app

------------------------------------------------------------------------

## 2️⃣ Install Backend Dependencies

    composer install

------------------------------------------------------------------------

## 3️⃣ Install Frontend Dependencies

    npm install
    npm run build

------------------------------------------------------------------------

## 4️⃣ Create Environment File

    cp .env.example .env

------------------------------------------------------------------------

## 5️⃣ Configure Environment Variables

Update `.env`:

APP_NAME=Foodpanda\
APP_ENV=local\
APP_DEBUG=true\
APP_URL=http://127.0.0.1:8001

DB_CONNECTION=mysql\
DB_HOST=127.0.0.1\
DB_PORT=3306\
DB_DATABASE=your_database_name\
DB_USERNAME=your_database_username\
DB_PASSWORD=your_database_password

------------------------------------------------------------------------

## 🔐 JWT Configuration (VERY IMPORTANT)

⚠ This application must use the SAME `JWT_SECRET` as the Ecommerce app.

Generate JWT secret (if needed):

    php artisan jwt:secret

If using shared SSO, manually copy the same `JWT_SECRET` from Ecommerce
app.

Example:

JWT_SECRET=shared_super_secret_key_here

------------------------------------------------------------------------

## 6️⃣ Generate Application Key

    php artisan key:generate

------------------------------------------------------------------------

## 7️⃣ Run Database Migration

    php artisan migrate

(Optional)

    php artisan db:seed

------------------------------------------------------------------------

## 8️⃣ Start Development Server

    php artisan serve --port=8001

Visit:

http://127.0.0.1:8001

------------------------------------------------------------------------

# 🔄 How SSO Works

1.  User logs in to Ecommerce app.

2.  Ecommerce generates JWT token.

3.  User is redirected to:

    /sso-login?token=JWT_TOKEN

4.  Foodpanda verifies token using:

    JWTAuth::setToken(\$token)-\>authenticate()

5.  If token is valid:

    -   User is logged in using Auth::login(\$user)
    -   Redirected to dashboard

If token is invalid or expired, access is denied.

------------------------------------------------------------------------

# 🛡 Security Notes

-   CSRF protection enabled
-   Route protected by auth middleware
-   JWT expiration configured
-   Shared secret validation required
-   Use HTTPS in production
-   Set APP_DEBUG=false in production

------------------------------------------------------------------------

# 🚀 Production Setup

Update `.env`:

APP_ENV=production\
APP_DEBUG=false

Then run:

    php artisan config:cache
    php artisan route:cache
    php artisan view:cache

Ensure:

-   Same JWT_SECRET as Ecommerce
-   Correct database credentials
-   Domain points to /public
-   HTTPS enabled

------------------------------------------------------------------------

# 🔑 Demo Credentials (If Applicable)

Email:

user@user.com

Password:

12345678

------------------------------------------------------------------------

# 👨‍💻 Author

Arifur Rahman Rifat\
GitHub: https://github.com/ArifurDev

------------------------------------------------------------------------

# 📜 License

This project is built for educational and demonstration purposes.
