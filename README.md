# HarvestLink Backend - PHP/MySQL Version

A modern PHP backend for the HarvestLink farm-to-table platform, using MySQL database and JWT authentication.

## Architecture

- **Framework**: Pure PHP 8.2+ with Laravel-inspired structure
- **Database**: MySQL (compatible with Hostinger)
- **Authentication**: JWT (JSON Web Tokens)
- **API**: RESTful API with consistent JSON responses

## Features

- ✅ User authentication (farmers & customers)
- ✅ OTP verification via SMS (MSG91)
- ✅ Product management
- ✅ Order management
- ✅ Payment integration (Razorpay)
- ✅ Review system
- ✅ File uploads (Cloudinary)
- ✅ JWT-based authorization
- ✅ CORS support
- ✅ Error handling

## Project Structure

```
harvestlink-backend-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # API Controllers
│   │   ├── Middleware/      # HTTP Middleware
│   ├── Models/              # Database Models (PHP classes)
│   ├── Services/            # Business logic services
│   ├── Utils/               # Utility classes
│   └── Exceptions/          # Custom exceptions
├── bootstrap/
│   ├── app.php              # Application initialization
│   ├── database.php         # Database configuration
│   └── middleware.php       # Middleware registration
├── config/                  # Configuration files
│   ├── database.php
│   ├── auth.php
│   ├── cloudinary.php
│   ├── payment.php
│   └── sms.php
├── database/
│   └── migrations/          # Database schema
├── public/
│   └── index.php            # Main entry point
├── routes/
│   └── api.php              # API routes definition
├── composer.json            # PHP dependencies
├── .env.example             # Environment variables template
└── README.md                # This file
```

## Requirements

- PHP 8.2 or higher
- MySQL 5.7 or higher
- Composer (for dependency management)
- Hostinger hosting with PHP support

## Installation

### Step 1: Clone and Setup

```bash
# Clone or download the project
cd harvestlink-backend-laravel

# Copy environment file
cp .env.example .env

# Install dependencies
composer install
```

### Step 2: Configure Environment Variables

Edit `.env` file with your Hostinger database credentials:

```env
# Database
DB_HOST=your_hostinger_mysql_host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password

# JWT
JWT_SECRET=your_secure_random_string_min_32_chars

# External Services
CLOUDINARY_CLOUD_NAME=your_cloud_name
RAZORPAY_KEY_ID=your_razorpay_key
RAZORPAY_KEY_SECRET=your_razorpay_secret
MSG91_AUTH_KEY=your_msg91_key
```

### Step 3: Setup Database

1. Create a new MySQL database on Hostinger
2. Run the migration SQL:

```bash
# The database tables will be created automatically on first request
# Or manually run: database/migrations/001_create_all_tables.sql
```

### Step 4: Deploy on Hostinger

1. Upload files to your Hostinger account via FTP or File Manager
2. Set public folder to `/public`
3. Update `.env` with Hostinger credentials
4. Ensure PHP version is 8.2+

## API Endpoints

### Authentication
- `POST /api/auth/send-otp` - Send OTP to phone
- `POST /api/auth/verify-otp` - Verify OTP
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/refresh-token` - Refresh access token
- `POST /api/auth/logout` - Logout user

### Farmer Endpoints
- `GET /api/farmer/profile/{farmerId}` - Get farmer profile
- `PUT /api/farmer/profile` - Update profile
- `GET /api/farmer/products` - Get farmer's products
- `POST /api/farmer/products` - Create product
- `PUT /api/farmer/products/{id}` - Update product
- `DELETE /api/farmer/products/{id}` - Delete product
- `GET /api/farmer/orders` - Get farmer's orders
- `GET /api/farmer/reviews` - Get farmer's reviews
- `GET /api/farmer/analytics` - Get analytics

### Customer Endpoints
- `GET /api/customer/profile` - Get customer profile
- `PUT /api/customer/profile` - Update profile
- `GET /api/customer/products` - Get available products
- `GET /api/customer/orders` - Get customer's orders
- `POST /api/customer/orders` - Create order
- `GET /api/customer/orders/{id}` - Get order details

### Payment Endpoints
- `POST /api/payments/create-order` - Create Razorpay order
- `POST /api/payments/verify` - Verify payment
- `GET /api/payments/status/{id}` - Get payment status

### Review Endpoints
- `POST /api/reviews` - Create review
- `GET /api/reviews/farmer/{id}` - Get farmer reviews
- `PUT /api/reviews/{id}` - Update review
- `DELETE /api/reviews/{id}` - Delete review

### Search Endpoints
- `GET /api/products/search?q=query` - Search products
- `GET /api/products/category/{category}` - Get by category
- `GET /api/farmers/search?q=query` - Search farmers

## Authentication

All protected endpoints require JWT token in Authorization header:

```
Authorization: Bearer <your_jwt_token>
```

## Configuration

### Database Configuration
Edit `config/database.php` for custom database settings.

### JWT Configuration
Edit `config/auth.php` for JWT settings:
- Access token expiry (default: 15 minutes)
- Refresh token expiry (default: 7 days)

### External Services
Configure integrations in `.env`:
- Cloudinary for image uploads
- Razorpay for payments
- MSG91 for SMS
- Firebase for push notifications

## Development

### Local Testing with PHP Server

```bash
cd public
php -S localhost:8000
```

Access API at `http://localhost:8000/api/`

### Database Seeding

For development data:

```bash
# Seeds can be added in database/seeders/
# Execute seeds as needed
```

## Error Handling

All responses follow a consistent format:

### Success Response
```json
{
  "message": "Success",
  "data": {}
}
```

### Error Response
```json
{
  "error": "Error message",
  "code": 400
}
```

## Security

- JWT-based authentication
- Password hashing (bcrypt)
- CORS protection
- SQL injection prevention (use prepared statements)
- XSS protection with JSON responses
- Rate limiting (implement in middleware)

## Dependencies

- `firebase/php-jwt` - JWT token handling
- `razorpay/razorpay` - Payment processing
- `cloudinary/cloudinary_php` - Image uploads
- `phpmailer/phpmailer` - Email sending
- `guzzlehttp/guzzle` - HTTP client
- `vlucas/phpdotenv` - Environment variables

## Troubleshooting

### Database Connection Failed
- Verify `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD` in `.env`
- Ensure MySQL port is accessible (usually 3306)
- Check Hostinger database credentials

### CORS Errors
- Update `CORS_ORIGIN` in `.env`
- Ensure preflight requests are handled

### JWT Token Issues
- Verify `JWT_SECRET` is set and consistent
- Check token expiry times
- Ensure Authorization header format: `Bearer <token>`

## License

ISC License - HarvestLink 2024

## Support

For issues and questions, contact the development team.
