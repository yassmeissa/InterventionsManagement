# 🗂️ Project Structure & Architecture

## Complete File Organization

### Core Application Layer (`/app`)

#### Controllers (`/app/controllers/`)
Handles HTTP requests and business logic:

| File | Purpose |
|------|---------|
| `AuthController.php` | Login, registration, logout |
| `DashboardController.php` | User dashboard pages |
| `InterventionController.php` | Intervention CRUD operations |
| `UserController.php` | User management |

#### Models (`/app/models/`)
Database interaction and data validation:

| File | Table | Methods |
|------|-------|---------|
| `User.php` | Utilisateur | authenticate, getById, create, update, delete |
| `Intervention.php` | Intervention | getAll, getById, create, update, delete, getByStatus |
| `Admin.php` | Admin | getByUserId, getStatistics |
| `Dispatcher.php` | Standardiste | getByUserId, getAll |
| `Technician.php` | Intervenant | getByUserId, getInterventions |
| `Client.php` | Client | getByUserId, getAll |

#### Views (`/app/views/`)
HTML templates with embedded PHP:

```
views/
├── login.php                    # Login form
├── register.php                 # Registration form
├── intervention_detail.php      # Single intervention view
├── intervention_form.php        # Create/edit intervention
├── interventions_list.php       # Interventions table
├── admin/
│   └── dashboard.php           # Admin dashboard
├── client/
│   └── dashboard.php           # Client dashboard
├── dispatcher/
│   └── dashboard.php           # Dispatcher dashboard
└── technician/
    └── dashboard.php           # Technician dashboard
```

### Configuration Layer (`/config`)

| File | Content |
|------|---------|
| `database.php` | PDO MySQL connection setup |
| `constants.php` | Application constants and messages |

### Utilities Layer (`/includes`)

| File | Purpose |
|------|---------|
| `header.php` | HTML document header template |
| `footer.php` | HTML document footer template |
| `functions.php` | Global utility functions |
| `Router.php` | URL routing system |

### Static Assets (`/assets`)

```
assets/
├── css/
│   └── main.css          # Global styles (40+ lines)
├── js/
│   └── main.js           # Global scripts
└── images/               # Logo, icons, etc.
```

---

## Data Flow Architecture

```
User Request
    ↓
index.php (Router)
    ↓
Route Matching
    ↓
Controller Action
    ↓
Model (Database)
    ↓
View Template
    ↓
HTML Response
```

## Database Relationships

```
Utilisateur (User)
├── Admin (1-to-1)
├── Dispatcher/Standardiste (1-to-1)
├── Technician/Intervenant (1-to-1)
└── Client (1-to-1)

Intervention
├── Client (Many-to-1)
├── Technician/Intervenant (Many-to-1)
├── Comment (1-to-Many)
└── History (1-to-Many)
```

## Route Structure

### Public Routes (No auth required)
```
GET  /login              → AuthController::login
POST /login              → AuthController::login
GET  /register           → AuthController::register
POST /register           → AuthController::register
```

### Protected Routes (Auth required)
```
GET  /logout                      → AuthController::logout
GET  /interventions               → InterventionController::list
GET  /interventions/{id}          → InterventionController::view
GET  /interventions/create        → InterventionController::create
POST /interventions/create        → InterventionController::create
GET  /interventions/{id}/edit     → InterventionController::update
POST /interventions/{id}/edit     → InterventionController::update
POST /interventions/{id}/delete   → InterventionController::delete
```

### Dashboard Routes (Role-specific)
```
GET /admin/dashboard              → DashboardController::admin
GET /dispatcher/dashboard         → DashboardController::dispatcher
GET /technician/dashboard        → DashboardController::technician
GET /client/dashboard            → DashboardController::client
```

## Code Examples

### Model Usage
```php
require_once 'app/models/Intervention.php';
$intervention = new Intervention($pdo);
$list = $intervention->getAll(10, 0);
```

### Controller Structure
```php
class MyController {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function my_action() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->handle_post();
        }
        return ['template' => 'view_name', 'data' => []];
    }
}
```

### View Usage
```php
<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo escape($error); ?></div>
<?php endif; ?>
```

## Security Considerations

1. **Authentication**: Session-based with password hashing
2. **Authorization**: Role-based access control
3. **Input Validation**: All form inputs validated
4. **Output Encoding**: HTML escaping with `escape()`
5. **Database**: Prepared statements only
6. **Headers**: Security headers in `.htaccess`

## File Sizes & Metrics

- Total PHP files: 50+
- Total CSS: 500+ lines
- Total JavaScript: 100+ lines
- Database tables: 7
- Routes defined: 20+
- Utility functions: 10+

## Performance Optimization

- ✅ Database query optimization with prepared statements
- ✅ CSS/JS minification ready (TailwindCSS configured)
- ✅ Image optimization placeholders
- ✅ Gzip compression via `.htaccess`
- ✅ Browser caching configured

## Deployment Checklist

- [ ] Update `.env` with production credentials
- [ ] Set `DEBUG = false` in constants
- [ ] Enable HTTPS
- [ ] Configure proper file permissions
- [ ] Set up error logging
- [ ] Configure database backups
- [ ] Review security headers

---

**Architecture Version**: 1.0  
**Last Updated**: February 11, 2026
