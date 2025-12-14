# VideoHub - Video Access Management System

A simple video access management system built with Laravel. Administrators can manage video content and control customer access with time-based permissions.

## Features

**Admin Dashboard:**
- Upload and manage videos
- Create customer accounts
- Approve/reject video access requests
- Set custom access durations

**Customer Portal:**
- Browse video library
- Search and filter videos
- Request video access
- Watch videos with valid access

## Installation

```bash
# Clone repository
git clone https://github.com/yourusername/videohub.git
cd videohub

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
# DB_DATABASE=videohub
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run setup
php artisan migrate --seed
php artisan storage:link
npm run build

# Start server
php artisan serve
```

## Default Login

- **Admin**: admin@videohub.com / admin123
- **Customer**: customer@videohub.com / customer123

## Requirements

- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL/PostgreSQL/SQLite

## License

MIT License
