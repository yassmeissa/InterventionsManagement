# 🏢 Intervention Management System

A comprehensive web application for managing interventions with multi-role support (Admin, Dispatcher, Client, Technician).

## 📁 Project Structure

```
intervention-management/
├── app/
│   ├── controllers/        # Application logic layer
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── InterventionController.php
│   │   └── UserController.php
│   ├── models/            # Database interaction layer
│   │   ├── Admin.php
│   │   ├── Client.php
│   │   ├── Dispatcher.php
│   │   ├── Intervention.php
│   │   ├── Technician.php
│   │   └── User.php
│   └── views/             # HTML templates
│       ├── login.php
│       ├── register.php
│       ├── intervention_detail.php
│       ├── intervention_form.php
│       ├── interventions_list.php
│       ├── admin/
│       ├── client/
│       ├── dispatcher/
│       └── technician/
├── config/
│   ├── database.php       # Database connection
│   └── constants.php      # Global constants
├── includes/
│   ├── header.php         # HTML header template
│   ├── footer.php         # HTML footer template
│   ├── functions.php      # Global utility functions
│   └── Router.php         # Simple routing system
├── assets/
│   ├── css/main.css      # Global styles
│   ├── js/main.js        # Global scripts
│   └── images/           # Images and icons
├── public/
│   └── style.css         # Public styles
├── logs/                 # Application logs
├── index.php             # Main entry point
├── project_php.sql       # Database dump
├── .htaccess            # Apache configuration
├── .env.example         # Environment template
└── .gitignore           # Git ignore rules
```

## 🚀 Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL/MariaDB 5.7+
- Composer (optional)

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd projet_php
```

2. **Create the database**
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS projet_php;"
```

3. **Import the SQL file**
```bash
mysql -u root projet_php < projet_php.sql
```

4. **Start the PHP development server**
```bash
php -S localhost:8000
```

5. **Access the application**
Open your browser and navigate to:
```
http://localhost:8000
```

## 🔐 User Roles

| Role | Permissions | Dashboard |
|------|------------|-----------|
| **Admin** | Manage all users, view reports, system configuration | `/admin/dashboard` |
| **Dispatcher** | Create/assign interventions, manage technicians | `/dispatcher/dashboard` |
| **Technician** | View assigned interventions, update status | `/technician/dashboard` |
| **Client** | Create interventions, track status | `/client/dashboard` |

## 📝 API Endpoints

### Authentication
- `GET/POST /login` - User login
- `GET/POST /register` - User registration
- `GET /logout` - User logout

### Interventions
- `GET /interventions` - List all interventions
- `GET /interventions/{id}` - View intervention details
- `GET/POST /interventions/create` - Create new intervention
- `GET/POST /interventions/{id}/edit` - Edit intervention
- `POST /interventions/{id}/delete` - Delete intervention

### Users
- `GET /users` - List all users (admin only)
- `GET /users/{id}` - View user profile
- `GET/POST /users/{id}/edit` - Edit user
- `POST /users/{id}/delete` - Delete user (admin only)

### Dashboards
- `GET /admin/dashboard` - Admin dashboard
- `GET /dispatcher/dashboard` - Dispatcher dashboard
- `GET /technician/dashboard` - Technician dashboard
- `GET /client/dashboard` - Client dashboard

## 🛠️ Development

### File Organization Best Practices

1. **Controllers**: Handle HTTP requests and business logic
2. **Models**: Manage database operations
3. **Views**: Display HTML to users
4. **Config**: Store configuration settings
5. **Includes**: Reusable components

### Adding a New Feature

1. Create the model in `/app/models/`
2. Create the controller in `/app/controllers/`
3. Create views in `/app/views/`
4. Register routes in `index.php`
5. Add tests and documentation

### Utility Functions

- `is_logged_in()` - Check if user is authenticated
- `get_user_id()` - Get current user ID
- `get_user_role()` - Get current user role
- `escape($data)` - Prevent XSS attacks
- `redirect($url)` - Redirect to URL
- `format_date($date)` - Format date/time
- `truncate_string($str, $len)` - Truncate long strings
- `flash_message($key)` - Get flash message
- `set_flash($key, $msg)` - Set flash message
- `check_permission($role)` - Verify user permission
- `log_error($msg)` - Log error message

## 📊 Database Schema

The application uses the following main tables:
- `Utilisateur` - User accounts
- `Admin` - Admin user records
- `Dispatcher` - Dispatcher records
- `Technician` (Intervenant) - Technician records
- `Client` - Client records
- `Intervention` - Intervention records
- `Comment` - Intervention comments
- `History` - Intervention history log

## 🔒 Security Features

- ✅ Password hashing with bcrypt
- ✅ CSRF protection with sessions
- ✅ XSS prevention with HTML escaping
- ✅ SQL injection prevention with prepared statements
- ✅ Input validation on all forms
- ✅ Role-based access control
- ✅ HTTP security headers

## 📦 Dependencies

- **PHP**: Core language
- **MySQL/MariaDB**: Database
- **Bootstrap**: CSS framework (optional)
- **TailwindCSS**: CSS utility framework (optional)

## 🐛 Troubleshooting

### "Database not found" error
```bash
mysql -u root -e "CREATE DATABASE projet_php;"
mysql -u root projet_php < projet_php.sql
```

### Session issues
Ensure `/logs` directory is writable:
```bash
chmod 755 logs/
```

### 404 errors
Check that routes are registered in `index.php` and match the requested path.

## 📄 License

All rights reserved.

## 👥 Authors

- Project Team 2024

---

**Last Updated**: February 11, 2026

# InterventionsManagement
