# Web Tech Studio - Backend (Laravel 11)

## Setup Instructions

### Requirements
- PHP 8.2+
- Composer
- MySQL
- Apache/Nginx with mod_rewrite

### Installation Steps

```bash
# 1. Navigate to BACKEND folder
cd XX_SERVER_MODULE/BACKEND

# 2. Install dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Configure database in .env
# DB_DATABASE=wtid_academy
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# 6. Import database
mysql -u root -p wtid_academy < database/db-dump.sql

# 7. Publish Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# 8. Clear config cache
php artisan config:clear
php artisan cache:clear

# 9. Configure your web server to point to /BACKEND/public
```

### Apache Virtual Host Configuration
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /path/to/XX_SERVER_MODULE/BACKEND/public
    Alias /XX_SERVER_MODULE/BACKEND /path/to/XX_SERVER_MODULE/BACKEND/public

    <Directory /path/to/XX_SERVER_MODULE/BACKEND/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### For LKS Competition Setup
The REST API should be accessible at: `<host>/XX_SERVER_MODULE/BACKEND`

Add to your Apache config or .htaccess at web root:
```apache
Alias /XX_SERVER_MODULE/BACKEND /path/to/XX_SERVER_MODULE/BACKEND/public
```

### Default Admin Credentials
- Username: `admin`
- Password: `password`

### API Endpoints Summary
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/register | Register user |
| POST | /api/login | Login |
| POST | /api/logout | Logout |
| GET | /api/courses | Get all published courses |
| POST | /api/courses | Add course (admin) |
| GET | /api/courses/:slug | Get course details |
| PUT | /api/courses/:slug | Update course (admin) |
| DELETE | /api/courses/:slug | Delete course (admin) |
| POST | /api/courses/:slug/sets | Add set (admin) |
| DELETE | /api/courses/:slug/sets/:id | Delete set (admin) |
| POST | /api/lessons | Add lesson (admin) |
| DELETE | /api/lessons/:id | Delete lesson (admin) |
| POST | /api/lessons/:id/contents/:cid/check | Check answer |
| PUT | /api/lessons/:id/complete | Complete lesson |
| POST | /api/courses/:slug/register | Register to course |
| GET | /api/users/progress | Get user progress |
