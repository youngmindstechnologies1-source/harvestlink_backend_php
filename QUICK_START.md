# HarvestLink Backend - Quick Start Guide

## Overview

This is a complete **PHP + MySQL** conversion of the Node.js HarvestLink backend. It's production-ready and optimized for Hostinger hosting.

## What's Included

✅ **Complete PHP Backend**
- 7 Models (User, Farmer, Customer, Product, Order, Review, OtpLog)
- 5 Controllers (Auth, Farmer, Customer, Payment, Review)
- JWT Authentication
- MySQL Database Schema
- RESTful API with 30+ endpoints
- CORS Support
- Error Handling

✅ **Security**
- JWT-based authorization
- Password hashing (bcrypt)
- OTP verification
- Input validation
- SQL injection prevention

✅ **Integrations**
- Razorpay for payments
- Cloudinary for image uploads
- MSG91 for SMS/OTP
- Firebase for notifications
- Anthropic Claude AI

## Quick Setup (5 Minutes)

### 1. Install Dependencies
```bash
cd harvestlink-backend-laravel
composer install
```

### 2. Configure Environment
```bash
cp .env.example .env
# Edit .env with your database credentials
```

### 3. Create Database
```bash
# For local MySQL
mysql -u root -p
CREATE DATABASE harvestlink_db;

# The tables will be created automatically
```

### 4. Run Tests
```bash
# Test with built-in PHP server
cd public
php -S localhost:8000

# In another terminal:
curl http://localhost:8000/api/health
```

## File Structure

```
harvestlink-backend-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/     ← API endpoints
│   │   ├── Middleware/      ← Auth, CORS, etc.
│   ├── Models/              ← Database models
│   ├── Services/            ← JWT, OTP services
│   ├── Utils/               ← Encryption, Cloudinary
│   └── Exceptions/          ← Custom exceptions
├── bootstrap/
│   ├── app.php              ← App initialization
│   ├── database.php         ← DB connection
│   ├── helpers.php          ← Helper functions
│   └── middleware.php       ← Middleware setup
├── config/                  ← Config files
├── database/
│   └── migrations/          ← SQL schemas
├── public/
│   ├── index.php            ← Entry point
│   └── .htaccess            ← URL rewriting
├── routes/
│   └── api.php              ← Route definitions
├── composer.json
├── .env.example
├── .env.local               ← Local dev settings
├── README.md
├── HOSTINGER_SETUP.md       ← Hostinger guide
└── QUICK_START.md
```

## API Endpoints Summary

### Authentication (No token required)
```
POST   /api/auth/send-otp          - Request OTP
POST   /api/auth/verify-otp        - Verify OTP
POST   /api/auth/register          - Register user
POST   /api/auth/login             - Login
POST   /api/auth/refresh-token     - Get new access token
```

### Farmer (Token required, role=farmer)
```
GET    /api/farmer/profile         - Get profile
PUT    /api/farmer/profile         - Update profile
GET    /api/farmer/products        - List products
POST   /api/farmer/products        - Create product
PUT    /api/farmer/products/{id}   - Update product
DELETE /api/farmer/products/{id}   - Delete product
GET    /api/farmer/orders          - Get orders
GET    /api/farmer/reviews         - Get reviews
GET    /api/farmer/analytics       - Get stats
```

### Customer (Token required, role=customer)
```
GET    /api/customer/profile       - Get profile
PUT    /api/customer/profile       - Update profile
GET    /api/customer/products      - Browse products
GET    /api/customer/orders        - Get orders
POST   /api/customer/orders        - Create order
GET    /api/customer/orders/{id}   - Get order details
```

### Payments
```
POST   /api/payments/create-order  - Create Razorpay order
POST   /api/payments/verify        - Verify payment
GET    /api/payments/status/{id}   - Check status
```

### Reviews
```
POST   /api/reviews                - Create review
GET    /api/reviews/farmer/{id}    - Get farmer reviews
PUT    /api/reviews/{id}           - Edit review
DELETE /api/reviews/{id}           - Delete review
```

### Search
```
GET    /api/products/search        - Search products
GET    /api/products/category/{cat} - By category
GET    /api/farmers/search         - Search farmers
```

## Environment Variables

### Required
```env
DB_HOST=localhost
DB_DATABASE=harvestlink_db
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=your-secure-key-32-chars-min
```

### Optional (3rd party services)
```env
RAZORPAY_KEY_ID=...
RAZORPAY_KEY_SECRET=...
CLOUDINARY_CLOUD_NAME=...
MSG91_AUTH_KEY=...
```

## Authentication Flow

1. **Send OTP**
   ```bash
   POST /api/auth/send-otp
   { "phone": "+919876543210" }
   ```

2. **Verify OTP & Register**
   ```bash
   POST /api/auth/register
   {
     "phone": "+919876543210",
     "otp": "123456",
     "name": "John Farmer",
     "role": "farmer",
     "password": "password123"
   }
   ```

3. **Get Tokens**
   Response includes:
   - `access_token` (15 min expiry)
   - `refresh_token` (7 day expiry)

4. **Use in Requests**
   ```bash
   GET /api/farmer/profile
   Authorization: Bearer <access_token>
   ```

5. **Refresh Token**
   ```bash
   POST /api/auth/refresh-token
   { "refresh_token": "<token>" }
   ```

## Common Tasks

### Add a New API Endpoint

1. **Create controller method** in `app/Http/Controllers/`
2. **Add route** in `routes/api.php`
3. **Test** with curl or Postman

Example:
```php
// Controller
public function myNewEndpoint() {
    $data = json_decode(file_get_contents('php://input'), true);
    return $this->jsonResponse(['success' => true], 200);
}

// Route
$r->post('/api/my/endpoint', 'App\Http\Controllers\MyController@myNewEndpoint');
```

### Add Database Table

1. **Create migration SQL** in `database/migrations/`
2. **Add PHP model** in `app/Models/`
3. **Test** with SQL query

### Add Validation

```php
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['required_field'])) {
    return $this->jsonResponse(['error' => 'Field is required'], 400);
}
```

## Deployment to Hostinger

See `HOSTINGER_SETUP.md` for step-by-step instructions.

Quick checklist:
- [ ] Upload files via FTP
- [ ] Create MySQL database
- [ ] Configure .env with Hostinger credentials
- [ ] Set document root to `/public`
- [ ] Run database migrations
- [ ] Enable SSL
- [ ] Test health endpoint

## Testing

### Test Health Check
```bash
curl http://localhost:8000/api/health
```

### Test Registration (Mock OTP)
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "phone": "+919876543210",
    "otp": "000000",
    "name": "Test User",
    "role": "farmer",
    "password": "password123"
  }'
```

### Test Protected Endpoint
```bash
curl -H "Authorization: Bearer <token>" \
  http://localhost:8000/api/farmer/products
```

## Troubleshooting

### 404 on /api/ routes
- Verify .htaccess is in `/public`
- Check mod_rewrite is enabled
- Verify document root

### Database Connection Failed
- Check credentials in .env
- Verify MySQL is running
- Test with `mysql -u root -p`

### JWT Token Invalid
- Verify JWT_SECRET is set
- Check token hasn't expired
- Ensure Authorization header format is correct

### CORS Errors
- Update CORS_ORIGIN in .env
- Check browser console for details

## Development Tips

1. **Use Postman** for API testing
2. **Enable DEBUG mode** in .env for development
3. **Check logs** in browser console
4. **Use git** for version control
5. **Test locally first** before Hostinger

## Production Checklist

- [ ] Set APP_ENV=production
- [ ] Disable APP_DEBUG
- [ ] Set strong JWT_SECRET
- [ ] Configure CORS_ORIGIN properly
- [ ] Set up HTTPS/SSL
- [ ] Create database backups
- [ ] Monitor error logs
- [ ] Test payment integration
- [ ] Setup email notifications

## Support Resources

- **README.md** - Full documentation
- **HOSTINGER_SETUP.md** - Hosting guide
- **API Endpoints** - See README.md for full list
- **Models** - See app/Models/ for database structure

## Next Steps

1. ✅ PHP backend is ready
2. ⬜ Update React/Flutter apps to use new API URLs
3. ⬜ Deploy to Hostinger
4. ⬜ Test with production database
5. ⬜ Configure payment processing
6. ⬜ Setup monitoring/logging

---

**Created**: 2024
**Version**: 1.0.0
**Status**: Production Ready

For detailed information, see README.md
