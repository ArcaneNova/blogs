# Laravel Blog Application

A complete, professional blog application built with Laravel that automatically adapts to any hosting environment without code changes.

## ✨ Key Features

- **Universal Deployment** - Works in any folder structure automatically
- **Complete Admin Panel** - User management, posts, categories, settings
- **Dynamic Menu System** - Create menus from admin panel
- **SEO Optimized** - Meta tags, sitemaps, structured data
- **Responsive Design** - Works on all devices
- **Mail Configuration** - SMTP settings through admin
- **Authentication System** - Login, register, password reset
- **Search Functionality** - Full-text search with filters

## 🚀 Quick Start

1. **Download/Clone** the project
2. **Install dependencies**: `composer install && npm install`
3. **Setup environment**: Copy `.env.example` to `.env` and configure database
4. **Generate key**: `php artisan key:generate`
5. **Setup database**: `php artisan migrate --seed`
6. **Link storage**: `php artisan storage:link`
7. **Compile assets**: `npm run dev`

## 📖 Complete Setup Guide

For detailed installation instructions, troubleshooting, and deployment information, see **[SETUP.md](SETUP.md)**

## 🎯 Admin Access

- **URL**: `/admin` (relative to your site)
- **Default Login**: `admin@example.com` / `password`
- **⚠️ Change default password immediately!**

## 🌐 Deployment Flexibility

This application automatically works in:
- XAMPP/WAMP subfolders: `http://localhost/project/blogs/`
- Direct installations: `http://localhost/blogs/`
- Hosting root: `https://yourdomain.com/`
- Hosting subfolders: `https://yourdomain.com/blog/`

**No code changes needed** - it auto-detects the environment!

## 📁 What's Included

- ✅ Complete blog functionality (posts, categories, tags)
- ✅ User management with role-based access
- ✅ Admin dashboard with statistics
- ✅ Dynamic navigation menus
- ✅ Contact forms and mail configuration
- ✅ SEO optimization features
- ✅ Responsive frontend design
- ✅ Search and filtering capabilities

## 🛠️ Built With

- **Laravel 12** - PHP Framework
- **MySQL** - Database
- **Bootstrap** - Frontend Framework
- **Blade** - Templating Engine

## 📋 Requirements

- PHP 8.1+
- MySQL 5.7+
- Composer
- Node.js & NPM

## 🔧 Need Help?

Check the **[SETUP.md](SETUP.md)** file for:
- Detailed installation steps
- Troubleshooting guide
- Production deployment tips
- Security recommendations

---

**Ready to blog? Follow the setup guide and you'll be running in minutes! 🚀**