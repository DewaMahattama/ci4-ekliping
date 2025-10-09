# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.  
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.  
It has been built from the [development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/) corresponding to the latest version of the framework.

---

Catatan: Ekstensi imagick tidak dapat diinstall melalui Composer karena merupakan ekstensi PHP native.
Jika ekstensi imagick belum tersedia di environment Anda, silakan ikuti panduan instalasinya di kanal YouTube ini:
Cara Install ImageMagick untuk PHP: https://youtu.be/qZ9_rq6c9uY

## ✅ How to Clone & Run This Project

Follow these steps to clone and run this CodeIgniter 4 project:

```bash
# 1. Clone this repository
git clone https://github.com/DewaMahattama/ci4-ekliping.git

# 2. Go into the project directory
cd ci4-ekliping

# 3. Install dependencies via Composer
composer install

# 4. Copy the .env file and configure it
cp env .env

# 5. Set your baseURL and database credentials in .env

# 6. Run database migrations/seeds if necessary
php spark migrate
php spark db:seed

# 7. Start the local development server
php spark serve
