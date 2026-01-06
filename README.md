# 🚌 Bus Management System

A comprehensive bus reservation and management system built with Laravel 11. This RESTful API enables users to book bus tickets, manage routes, schedules, and reservations, while providing administrators with tools to manage buses, drivers, routes, and the entire transportation network.

## ✨ Features

### 🔐 Authentication & Authorization
- **JWT-based authentication** for secure API access
- User registration and login
- Email verification with code-based system
- Password reset and change functionality
- Protected routes with middleware

### 🎫 Ticket & Reservation Management
- Create, view, and manage bus reservations
- Generate and manage tickets with unique ticket numbers
- View detailed ticket information including:
  - Passenger details
  - Bus information (number, type)
  - Seat assignments
  - Route details (origin, destination, distance)
  - Departure and arrival times

### 🚍 Bus & Route Management
- **Bus Management**: Add, update, and manage buses with details like:
  - Bus number and type
  - Seat capacity
  - Bus images
  - Status (active/inactive)
- **Route Management**: Create and manage routes with:
  - Start and end destinations
  - Total distance
  - Departure and arrival times
- **Bus Stops**: Manage bus stop locations along routes

### 📅 Schedule Management
- Create and manage bus schedules
- Link schedules to specific buses and routes
- Track departure and arrival times

### 👥 User Management
- User profile management
- Admin panel for user administration
- Role-based access control

### 🚗 Fleet Management
- **Driver Management**: Assign and manage drivers for buses
- **Garage Management**: Track bus garages and maintenance locations
- **Seat Management**: Manage seat assignments and availability

## 🛠️ Tech Stack

- **Framework**: Laravel 11
- **PHP**: ^8.2
- **Authentication**: JWT Auth (php-open-source-saver/jwt-auth)
- **API**: RESTful API with Laravel Sanctum
- **Frontend**: Tailwind CSS, Vite
- **Database**: MySQL/PostgreSQL/SQLite (configurable)

## 📋 Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM
- Database (MySQL/PostgreSQL/SQLite)

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/busapp.git
   cd busapp
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   - Update `.env` file with your database credentials
   - Run migrations:
     ```bash
     php artisan migrate
     ```

6. **Seed database (optional)**
   ```bash
   php artisan db:seed
   ```

7. **Start development server**
   ```bash
   php artisan serve
   # Or use the dev script
   composer run dev
   ```

## 📡 API Endpoints

### Authentication
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - User login
- `POST /api/auth/logout` - User logout (protected)
- `GET /api/auth/me` - Get current user (protected)
- `POST /api/auth/refresh` - Refresh JWT token (protected)
- `POST /api/auth/forget-password` - Request password reset
- `POST /api/auth/reset-password` - Reset password
- `POST /api/auth/send-verification-code` - Send verification code
- `POST /api/auth/verify-code` - Verify email code

### Resources (All protected routes)
- `GET/POST/PUT/DELETE /api/auth/users` - User management
- `GET/POST/PUT/DELETE /api/auth/admins` - Admin management
- `GET/POST/PUT/DELETE /api/auth/buses` - Bus management
- `GET/POST/PUT/DELETE /api/auth/routes` - Route management
- `GET/POST/PUT/DELETE /api/auth/reservations` - Reservation management
- `GET/POST/PUT/DELETE /api/auth/tickets` - Ticket management
- `GET/POST/PUT/DELETE /api/auth/seats` - Seat management
- `GET/POST/PUT/DELETE /api/auth/schedules` - Schedule management
- `GET/POST/PUT/DELETE /api/auth/drivers` - Driver management
- `GET/POST/PUT/DELETE /api/auth/garages` - Garage management
- `GET/POST/PUT/DELETE /api/auth/bus_stops` - Bus stop management

## 📁 Project Structure

```
busapp/
├── app/
│   ├── Http/Controllers/     # API Controllers
│   ├── Models/                # Eloquent Models
│   ├── Policies/              # Authorization Policies
│   ├── Enums/                 # Enumerations
│   ├── Traits/                # Reusable Traits
│   └── Mail/                  # Email Classes
├── database/
│   ├── migrations/            # Database Migrations
│   └── seeders/               # Database Seeders
├── routes/
│   └── api.php                # API Routes
└── resources/
    ├── views/                 # Blade Templates
    ├── js/                    # JavaScript Files
    └── css/                   # Stylesheets
```

## 🔒 Security Features

- JWT token-based authentication
- Password hashing
- CSRF protection
- SQL injection prevention (Eloquent ORM)
- Input validation and sanitization
- Protected API routes

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Support

For support, email your-email@example.com or open an issue in the repository.

---

Built with ❤️ using Laravel
