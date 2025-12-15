# Laravel Clinic Manager

A comprehensive clinic management system built with Laravel 10, featuring product management, appointment scheduling, role-based access control, and a complete RESTful API.

## Features

### Core Functionality
- **User Authentication**: Email verification, password reset, and role-based access
- **Product Management**: CRUD operations with categories and subcategories
- **Appointment Scheduling**: Manage patient appointments with clinicians
- **Dashboard**: Statistics and upcoming appointments overview
- **Audit Trail**: Complete activity logging for all operations
- **RESTful API**: Full API with Sanctum token authentication

### Technical Features
- Laravel 10.x with PHP 8.1+
- Laravel Breeze for authentication
- Laravel Sanctum for API tokens
- Spatie Permission for role management
- Yajra DataTables for efficient data display
- Responsive Tailwind CSS design
- MySQL database with optimized queries
- Clean architecture with services and policies

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 8.0
- Node.js & NPM

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd clinic-manager
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install NPM dependencies**
```bash
npm install
```

4. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configure Database**
Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic_manager
DB_USERNAME=root
DB_PASSWORD=
```

6. **Create Database**
```bash
php -r "try { $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', ''); $pdo->exec('CREATE DATABASE IF NOT EXISTS clinic_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'); echo 'Database created successfully'; } catch (Exception $e) { echo 'Error: ' . $e->getMessage(); }"
```

7. **Run Migrations and Seeders**
```bash
php artisan migrate --seed
```

8. **Build Frontend Assets**
```bash
npm run build
```

9. **Start Development Server**
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Default Credentials (RoleSeeder)

After running `php artisan migrate --seed` you get:

**Admin Account (seed):**
- Email: `admin@clinic.com`
- Password: `password`

**Clinician Account (seed):**
- Email: `clinician@clinic.com`
- Password: `password`

## Demo Data (DemoDataSeeder)

If you run `php artisan db:seed --class=DemoDataSeeder` (included in DatabaseSeeder):
- Ensures exactly **1 admin** (uses existing admin if present, otherwise creates `admin@clinic-demo.com` / `password`)
- Ensures **50 clinician** users (creates the missing ones and assigns clinician role)
- Seeds demo data:
  - Admin: 5 products + 3 appointments
  - Each clinician: 2 products + 2 appointments
  - Products use real categories/subcategories; appointments use the clinic locations below with realistic dates and statuses.

## Project Structure

```
clinic-manager/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Web and API controllers
│   │   ├── Requests/             # Form validation classes
│   │   ├── Resources/            # API resource transformers
│   │   └── Middleware/           # Custom middleware
│   ├── Models/                   # Eloquent models
│   ├── Policies/                 # Authorization policies
│   ├── Services/                 # Business logic layer
│   └── Observers/                # Model observers for audit trail
├── database/
│   ├── migrations/               # Database migrations
│   └── seeders/                  # Database seeders
├── resources/
│   └── views/                    # Blade templates
└── routes/
    ├── web.php                   # Web routes
    └── api.php                   # API routes
```

## API Documentation

### Authentication

**Login**
```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@clinic.com",
  "password": "password"
}
```

Response:
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@clinic.com",
      "roles": ["admin"]
    },
    "token": "1|laravel_sanctum_token..."
  }
}
```

**Logout**
```http
POST /api/logout
Authorization: Bearer {token}
```

### Products API

All product endpoints require authentication via Bearer token.

**List Products**
```http
GET /api/products
Authorization: Bearer {token}
```

**Get Product**
```http
GET /api/products/{id}
Authorization: Bearer {token}
```

**Create Product**
```http
POST /api/products
Authorization: Bearer {token}
Content-Type: application/json

{
  "category": "Medical Equipment",
  "subcategory": "Diagnostic Tools",
  "name": "Digital Thermometer",
  "price": 29.99,
  "quantity": 50,
  "status": "active"
}
```

**Update Product**
```http
PUT /api/products/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "category": "Medical Equipment",
  "subcategory": "Diagnostic Tools",
  "name": "Digital Thermometer - Updated",
  "price": 34.99,
  "quantity": 45,
  "status": "active"
}
```

**Delete Product**
```http
DELETE /api/products/{id}
Authorization: Bearer {token}
```

### Appointments API

**List Appointments**
```http
GET /api/appointments
Authorization: Bearer {token}
```

**Get Appointment**
```http
GET /api/appointments/{id}
Authorization: Bearer {token}
```

**Create Appointment**
```http
POST /api/appointments
Authorization: Bearer {token}
Content-Type: application/json

{
  "patient_name": "John Doe",
  "clinic_location": "Main Clinic - Downtown",
  "clinician_id": 2,
  "appointment_date": "2025-12-20 14:00:00",
  "status": "booked"
}
```

**Update Appointment**
```http
PUT /api/appointments/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "patient_name": "John Doe",
  "clinic_location": "North Branch",
  "clinician_id": 2,
  "appointment_date": "2025-12-21 15:00:00",
  "status": "completed"
}
```

**Delete Appointment**
```http
DELETE /api/appointments/{id}
Authorization: Bearer {token}
```

## Postman Collection

Import `Clinic_Manager_API.postman_collection.json` into Postman for testing all API endpoints.

### Environment Variables
Set these variables in your Postman environment:
- `base_url`: `http://localhost:8000`
- `auth_token`: (automatically set after login)
- `user_id`: (automatically set after login)

## Product Categories

The system supports the following product categories:

1. **Medical Equipment**
   - Diagnostic Tools
   - Surgical Instruments
   - Patient Monitoring

2. **Pharmaceuticals**
   - Antibiotics
   - Pain Relief
   - Vitamins & Supplements

3. **Medical Supplies**
   - Bandages & Dressings
   - Syringes & Needles
   - Personal Protective Equipment

4. **Dental Products**
   - Dental Instruments
   - Dental Materials
   - Oral Care

5. **Laboratory**
   - Lab Equipment
   - Test Kits
   - Lab Supplies

## Clinic Locations

Available clinic locations:
- Main Clinic - Downtown
- North Branch
- South Branch
- East Medical Center
- West Health Hub

## Role-Based Access Control

### Admin Role
- Full access to all features
- Can view all products and appointments
- Can manage all users

### Clinician Role
- Can manage their own products
- Can view only their assigned appointments
- Limited dashboard view

## Authorization Policies

- **Products**: Users can only manage their own products (except admins)
- **Appointments**: Clinicians can only manage their assigned appointments (except admins)

## Audit Trail

All create, update, and delete operations are automatically logged in the `activity_logs` table with:
- User who performed the action
- Model type and ID
- Action type (created, updated, deleted)
- Old and new values
- IP address and user agent
- Timestamp

## Development Commands

**Clear cache:**
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

**Run migrations:**
```bash
php artisan migrate
php artisan migrate:fresh --seed
```

**View routes:**
```bash
php artisan route:list
```

**Check database:**
```bash
php artisan migrate:status
```

## Database Schema

### Users Table
- id, name, email, password
- email_verified_at, remember_token
- timestamps

### Products Table
- id, user_id, category, subcategory
- name, price, quantity, status
- timestamps

### Appointments Table
- id, patient_name, clinic_location
- clinician_id, appointment_date, status
- timestamps

### Activity Logs Table
- id, user_id, model_type, model_id
- action, old_values, new_values
- ip_address, user_agent
- timestamp

## Technologies Used

- **Backend**: Laravel 10.x, PHP 8.1+
- **Database**: MySQL 8.0
- **Authentication**: Laravel Breeze, Laravel Sanctum
- **Authorization**: Spatie Laravel Permission
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **DataTables**: Yajra DataTables
- **Build Tool**: Vite

## Performance Optimizations

- Eager loading of relationships
- Query scopes for reusable queries
- Database indexing on foreign keys
- Dashboard statistics caching (5 minutes)
- Optimized DataTables server-side processing

## Code Quality

- PSR-12 coding standards
- Clean architecture with service layer
- Form Requests for validation
- Policies for authorization
- DocBlocks for all methods
- DRY principles applied

## Testing

The application is ready for manual testing with:
- Seeded data for immediate use
- Postman collection for API testing
- Multiple user roles for access testing

## License

This project is open-sourced software licensed under the MIT license.

## Support

For issues or questions, please check the documentation or contact the development team.

---

**Built with Laravel** 🚀
