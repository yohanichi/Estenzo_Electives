# School Management System - OOP Refactor

A PHP web application refactored from procedural code to Object-Oriented Programming (OOP) following PSR-1 and PSR-4 standards.

## Default Admin Credentials

- **Username**: `admin`
- **Password**: `admin123`

## Project Structure

```
project-folder/
├── public/                          # Entry point for HTTP requests
│   ├── login.php                   # Login page
│   ├── logout.php                  # Logout handler
│   ├── home.php                    # Dashboard
│   ├── change_password.php         # Password change form
│   ├── subject/                    # Subject management pages
│   │   ├── subject_list.php
│   │   ├── subject_new.php
│   │   ├── subject_edit.php
│   │   └── delete.php
│   ├── program/                    # Program management pages
│   │   ├── program_list.php
│   │   ├── program_new.php
│   │   ├── program_edit.php
│   │   └── delete.php
│   └── users/                      # User management pages (Admin only)
│       ├── users_list.php
│       ├── users_new.php
│       ├── users_edit.php
│       └── delete.php
├── app/
│   ├── Core/                       # Core application classes
│   │   ├── Database.php            # Database connection (Singleton)
│   │   ├── SessionManager.php      # Session management
│   │   └── Auth.php                # Authentication and authorization
│   ├── Models/                     # Data model classes
│   │   ├── User.php                # User model
│   │   ├── Subject.php             # Subject model
│   │   └── Program.php             # Program model
│   └── Helpers/                    # Utility/helper classes
│       ├── Validator.php           # Input validation & sanitization
│       └── Redirect.php            # Redirect & flash messages
├── config/
│   └── config.php                  # Configuration and autoloader
├── database.sql                    # Database schema and sample data
└── README.md                       # This file
```

## Architecture & Design Patterns

### Core Classes

#### `App\Core\Database` (Singleton)
- Handles MySQLi database connections
- Ensures single database connection instance
- Configuration through constants in `config.php`

```php
$db = Database::getInstance();
$conn = $db->getConnection();
```

#### `App\Core\SessionManager` (Singleton)
- Manages PHP sessions securely
- Provides methods for session data manipulation
- Handles session destruction

```php
$session = SessionManager::getInstance();
$session->set('user_id', 123);
$userId = $session->get('user_id');
```

#### `App\Core\Auth`
- Handles user authentication (login/logout)
- Manages access control and role-based authorization
- Provides methods to check user permissions

```php
$auth = new Auth();
if ($auth->login($username, $password)) {
    // Login successful
}
$auth->requireAdmin();  // Requires admin role
```

### Model Classes

All model classes use static methods and work with the Database singleton:

#### `App\Models\User`
```php
User::findAll();                    // Get all users
User::findById($id);                // Get user by ID
User::findByUsername($username);    // Get user by username
User::existsUsername($username);    // Check if username exists
User::create(...);                  // Create new user
User::update($id, ...);             // Update user
User::updatePassword($id, $hash);   // Update password
User::delete($id);                  // Delete user
```

#### `App\Models\Subject`
```php
Subject::findAll();                 // Get all subjects
Subject::findById($id);             // Get subject by ID
Subject::existsCode($code);         // Check if code exists
Subject::existsTitle($title);       // Check if title exists
Subject::create(...);               // Create new subject
Subject::update($id, ...);          // Update subject
Subject::delete($id);               // Delete subject
```

#### `App\Models\Program`
```php
Program::findAll();                 // Get all programs
Program::findById($id);             // Get program by ID
Program::existsCode($code);         // Check if code exists
Program::existsTitle($title);       // Check if title exists
Program::create(...);               // Create new program
Program::update($id, ...);          // Update program
Program::delete($id);               // Delete program
```

### Helper Classes

#### `App\Helpers\Validator`
Input validation and sanitization utilities:
```php
Validator::required($value);        // Check if required
Validator::email($value);           // Validate email
Validator::numeric($value);         // Check if numeric
Validator::positiveInteger($value); // Check if positive integer
Validator::username($value);        // Validate username format
Validator::passwordStrength($pwd);  // Check password strength
Validator::hashPassword($pwd);      // Hash password (BCRYPT)
Validator::verifyPassword($pwd, $hash); // Verify password
Validator::sanitizeString($value);  // Sanitize user input
```

#### `App\Helpers\Redirect`
Redirect management with flash messages:
```php
Redirect::to($url);                 // Simple redirect
Redirect::withMessage($url, $msg);  // Redirect with flash message
Redirect::withSuccess($url, $msg);  // Redirect with success message
Redirect::withError($url, $msg);    // Redirect with error message
Redirect::getFlashMessage();        // Get flash message
```

## Key Features

### Authentication & Authorization
- Session-based authentication
- Password hashing using BCRYPT
- Role-based access control (RBAC)
- Admin and Admin-Staff roles for management features

### CRUD Operations
- **Subjects**: Create, Read, Update, Delete subjects with unique code and title
- **Programs**: Create, Read, Update, Delete academic programs
- **Users**: Create, Read, Update, Delete user accounts (Admin only)

### Input Validation
- Username existence check
- Subject code and title uniqueness
- Program code and title uniqueness
- Password strength validation
- Form field validation with error messages

### Security
- Prepared statements to prevent SQL injection
- Password hashing with BCRYPT
- Input sanitization
- Session regeneration on login
- CSRF protection through session state validation

## Page Access Levels

| Page | Public | Logged In | Admin |
|------|--------|-----------|-------|
| login.php | ✓ | - | - |
| home.php | - | ✓ | ✓ |
| subject_list.php | - | ✓ | ✓ |
| subject_new/edit | - | ✓ | ✓ |
| program_list.php | - | ✓ | ✓ |
| program_new/edit | - | ✓ | ✓ |
| users_list.php | - | - | ✓ |
| users_new/edit | - | - | ✓ |
| change_password.php | - | ✓ | ✓ |

## Installation

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite enabled

### Steps

1. **Extract project files** to your web server directory (e.g., `htdocs`)

2. **Create database**:
   ```bash
   mysql -u root -p < database.sql
   ```

3. **Configure database** in `config/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'school');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Set permissions** (if needed):
   ```bash
   chmod -R 755 /path/to/project
   ```

5. **Access the application**:
   - Navigate to: `http://localhost/Estenzo_Johann%20Sebastian_Exer2/public/login.php`
   - Login with default credentials: `admin` / `admin123`

## Namespace & PSR-4 Autoloading

The project uses PSR-4 autoloading configured in `config/config.php`:

```
Namespace → File Path
App\Core\Database → app/Core/Database.php
App\Models\User → app/Models/User.php
App\Helpers\Validator → app/Helpers/Validator.php
```

## Configuration Reference

Key constants in `config/config.php`:

```php
// Database
DB_HOST              = 'localhost'
DB_NAME              = 'school'
DB_USER              = 'root'
DB_PASS              = ''

// Session
SESSION_TIMEOUT      = 3600 seconds (1 hour)
SESSION_NAME         = 'school_session'

// Security
PASSWORD_ALGO        = PASSWORD_BCRYPT
PASSWORD_OPTIONS     = ['cost' => 12]

// Roles
ROLE_ADMIN           = 'admin'
ROLE_ADMIN_STAFF     = 'admin-staff'
```

## Database Schema

### users table
```sql
id (PK)
username (UNIQUE)
password (hashed)
account_type
created_on
created_by (FK to users.id)
updated_on
updated_by (FK to users.id)
```

### subject table
```sql
subject_id (PK)
code (UNIQUE)
title (UNIQUE)
unit
created_on
updated_on
```

### program table
```sql
program_id (PK)
code (UNIQUE)
title (UNIQUE)
years
created_on
updated_on
```

## Code Examples

### Using the Auth Class

```php
require __DIR__ . '/../config/config.php';

use App\Core\Auth;

$auth = new Auth();

// Require login
$auth->requireLogin();

// Check if admin
if ($auth->isAdmin()) {
    // Admin only code
}

// Get current user info
$currentUser = $auth->getCurrentUser();
echo $currentUser['username'];
```

### Using Models

```php
require __DIR__ . '/../config/config.php';

use App\Models\Subject;
use App\Helpers\Validator;

// Get all subjects
$subjects = Subject::findAll();

// Find by ID
$subject = Subject::findById(1);

// Create new subject
if (Subject::create('CS101', 'Computer Science', 3)) {
    echo "Subject created!";
}

// Validate input
if (Validator::required($code) && !Subject::existsCode($code)) {
    // Safe to create
}
```

### Using Session Manager

```php
require __DIR__ . '/../config/config.php';

use App\Core\SessionManager;

$session = SessionManager::getInstance();

// Set session value
$session->set('user_preferences', ['theme' => 'dark']);

// Get session value
$prefs = $session->get('user_preferences');

// Check if exists
if ($session->has('flash_message')) {
    echo $session->get('flash_message');
    $session->remove('flash_message');
}
```

## Error Handling

All validation errors are displayed in alert boxes on the same page:

```php
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
```

Success and error messages are stored in the session and displayed on redirect:

```php
Redirect::withSuccess('./subject_list.php', 'Subject created successfully!');
```

## Best Practices Implemented

1. **OOP Principles**: Classes with clear responsibilities
2. **PSR-1**: Class names in PascalCase, methods in camelCase
3. **PSR-4**: Namespace-based autoloading with matching directory structure
4. **Singleton Pattern**: Database and SessionManager for single instances
5. **Prepared Statements**: All database queries use prepared statements
6. **Input Validation**: All user input is validated and sanitized
7. **Password Hashing**: BCRYPT algorithm with configurable cost
8. **Separation of Concerns**: Logic moved from views to classes
9. **DRY (Don't Repeat Yourself)**: Common functionality in helpers
10. **Security**: Session regeneration, SQL injection prevention, XSS protection

## Troubleshooting

### Database Connection Error
- Check database credentials in `config/config.php`
- Ensure MySQL server is running
- Verify database `school` exists

### Login Issues
- Clear browser cookies and session data
- Verify admin user exists in database
- Check password hashing in User model

### Access Denied Errors
- Verify user role in database
- Check `requireAdmin()` or `requireLogin()` calls
- Review access control logic in Auth class

## Support & Maintenance

For adding new features:
1. Create appropriate Model class in `app/Models/`
2. Create helper methods in `app/Helpers/` if needed
3. Create views in `public/` folder
4. Register routes/pages in appropriate handlers
5. Update config if new constants needed

## License

Educational project for demonstration purposes.

## Changelog

### Version 2.0 (OOP Refactor)
- Refactored from procedural to OOP architecture
- Implemented singleton pattern for Database and SessionManager
- Created PSR-4 compliant namespace structure
- Added comprehensive helper classes for common operations
- Improved code maintainability and reusability
- Enhanced security with BCRYPT password hashing
- Maintained all original functionality

---

**Created**: March 2026
**Framework**: PHP OOP
**Database**: MySQL
**Standards**: PSR-1, PSR-4
