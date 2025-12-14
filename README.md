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
git clone https://github.com/fhatoni/video-permission-system.git
cd video-permission-system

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

- **Admin**: email = admin@example.com / password = password
- **Customer**: email = customer1@example.com / password = password

## Requirements

- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL/PostgreSQL/SQLite

## License

MIT License
