# Job Application Tracker

A full-featured web application for tracking job applications, built with PHP following the MVC (Model-View-Controller) architectural pattern. This project replicates a Figma design with exact styling and functionality.

## Features

- **User Authentication**: Secure login and registration with password hashing
- **Dashboard Overview**: Statistics and recent applications at a glance
- **CRUD Operations**: Create, read, update, and delete job applications
- **Status Tracking**: Track applications through Applied, Interview, Offer, and Rejected stages
- **Search & Filter**: Find applications by company, position, or status
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Statistics**: Response rates, success rates, and status distribution

## Project Structure

```
job_Application/
├── app/
│   ├── controllers/          # Application controllers
│   │   ├── ApplicationController.php
│   │   ├── AuthController.php
│   │   └── DashboardController.php
│   ├── core/                 # Core framework classes
│   │   ├── Controller.php    # Base controller class
│   │   ├── Database.php      # Database connection (Singleton)
│   │   ├── Model.php         # Base model class
│   │   └── Router.php        # URL routing
│   ├── models/               # Data models
│   │   ├── JobApplication.php
│   │   └── User.php
│   └── views/                # View templates
│       ├── layouts/          # Layout templates
│       │   ├── auth.php
│       │   └── main.php
│       ├── partials/         # Reusable view components
│       │   ├── flash.php
│       │   ├── header.php
│       │   └── stats.php
│       ├── auth/             # Authentication views
│       │   ├── login.php
│       │   └── register.php
│       ├── applications/     # Application views
│       │   ├── form.php
│       │   └── index.php
│       └── dashboard/
│           └── index.php
├── config/
│   └── config.php            # Application configuration
├── database/
│   └── schema.sql            # Database schema and seed data
├── public/                   # Web root (publicly accessible)
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   ├── js/
│   │   └── app.js            # Main JavaScript
│   ├── images/               # Image assets
│   ├── .htaccess             # URL rewriting rules
│   └── index.php             # Application entry point
├── .htaccess                 # Root redirect to public
└── README.md                 # This file
```

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB 10.2+)
- Apache with mod_rewrite enabled
- XAMPP, WAMP, MAMP, or similar local development environment

## Installation

### 1. Clone or Download

Place the `job_Application` folder in your web server's document root:
- XAMPP: `C:\xampp\htdocs\job_Application`
- WAMP: `C:\wamp64\www\job_Application`
- MAMP: `/Applications/MAMP/htdocs/job_Application`

### 2. Create Database

Open phpMyAdmin or MySQL command line and run the schema:

```bash
# Using command line
mysql -u root -p < database/schema.sql

# Or copy the contents of database/schema.sql into phpMyAdmin
```

This will:
- Create the `job_application_tracker` database
- Create `users` and `job_applications` tables
- Insert a demo user with sample applications

### 3. Configure Database Connection

Edit `config/config.php` if your database credentials differ:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'job_application_tracker');
define('DB_USER', 'root');
define('DB_PASS', ''); // Add your password if set
```

### 4. Enable URL Rewriting

Ensure Apache's `mod_rewrite` is enabled:

**XAMPP (Windows):**
1. Open `C:\xampp\apache\conf\httpd.conf`
2. Find `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Remove the `#` to uncomment
4. Restart Apache

### 5. Access the Application

Open your browser and navigate to:
```
http://localhost/job_Application
```

## Demo Credentials

Use these credentials to test the application:

- **Email**: demo@example.com
- **Password**: demo123

Or create a new account to start fresh.

## Usage Guide

### Dashboard

The dashboard provides an overview of your job applications:
- **Statistics Cards**: Total applications, pending, interviews, offers, rejected, and this week's count
- **Response Rate**: Percentage of applications that received a response
- **Success Rate**: Percentage of positive responses (interviews + offers)
- **Status Distribution**: Visual breakdown of application statuses
- **Recent Applications**: Quick view of your latest applications

### Managing Applications

**Add New Application:**
1. Click "New Application" button
2. Fill in required fields (Company, Position)
3. Add optional details (salary, location, notes, etc.)
4. Click "Add Application"

**Edit Application:**
1. Click the menu icon (three dots) on any application
2. Select "Edit"
3. Update the information
4. Click "Update Application"

**Delete Application:**
1. Click the menu icon on any application
2. Select "Delete"
3. Confirm the deletion

**Search & Filter:**
- Use the search bar to find applications by company or position
- Filter by status (Applied, Interview, Offer, Rejected)
- Sort by date, company, or position

## Security Features

- **Password Hashing**: Uses bcrypt with cost factor 12
- **CSRF Protection**: All forms include CSRF tokens
- **SQL Injection Prevention**: Prepared statements throughout
- **XSS Prevention**: Output escaping with htmlspecialchars
- **Session Security**: Secure session configuration
- **Input Validation**: Server-side validation for all inputs

## Testing Strategy

### Unit Tests (Model Layer)

Test the model classes for:
- User registration and authentication
- Application CRUD operations
- Statistics calculations
- Input validation

### Integration Tests (Controller Layer)

Test the controller classes for:
- Route handling
- Authentication flow
- Form processing
- Error handling

### End-to-End Tests

Test complete user flows:
1. User registration
2. User login
3. Create new application
4. Edit application status
5. Search and filter applications
6. Delete application
7. User logout

### Manual Testing Checklist

- [ ] Registration with valid data
- [ ] Registration validation (email format, password strength)
- [ ] Login with correct credentials
- [ ] Login with incorrect credentials
- [ ] Create application with all fields
- [ ] Create application with required fields only
- [ ] Edit application
- [ ] Change application status
- [ ] Delete application
- [ ] Search applications
- [ ] Filter by status
- [ ] Sort applications
- [ ] Logout
- [ ] Access protected pages while logged out
- [ ] Responsive design on mobile

## Customization

### Changing Colors

Edit the CSS custom properties in `public/css/style.css`:

```css
:root {
    --primary: #030213;
    --background: #ffffff;
    /* ... other variables */
}
```

### Adding New Status Types

1. Update `JobApplication.php` model:
   - Add new status to `VALID_STATUSES` array

2. Update database schema:
   - Modify the ENUM for `status` column

3. Add badge styling in `style.css`:
   - Create `.badge-newstatus` class

### Adding New Fields

1. Add column to database schema
2. Update `JobApplication.php` model
3. Update form views (`form.php`)
4. Update display views (`index.php`)

## Troubleshooting

### "Page Not Found" Error

1. Ensure `.htaccess` files are present
2. Verify mod_rewrite is enabled
3. Check AllowOverride is set to All in Apache config

### Database Connection Error

1. Verify MySQL/MariaDB is running
2. Check database credentials in `config/config.php`
3. Ensure database exists

### Styles Not Loading

1. Check the `APP_URL` in `config/config.php`
2. Verify file permissions
3. Clear browser cache

## License

This project is for educational purposes. Feel free to use and modify.

## Credits

- Design: Based on Figma Job Application App design
- Icons: Lucide Icons (inline SVG)
- Framework: Custom PHP MVC implementation
