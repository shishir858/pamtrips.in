# Pam Trip Admin Panel

Professional admin panel for Pam Trip travel website.

## Folder Structure

```
admin/
├── assets/              # Static assets
│   ├── css/            # Stylesheets
│   ├── js/             # JavaScript files
│   └── images/         # Image files
├── config/             # Configuration files
│   └── config.php      # Database and system configuration
├── includes/           # Reusable components
│   ├── header.php      # Common header
│   ├── sidebar.php     # Navigation sidebar
│   └── footer.php      # Common footer
├── index.php           # Entry point (auto-redirects)
├── login.php           # Login page
├── dashboard.php       # Main dashboard
├── logout.php          # Logout handler
├── database_schema.sql # Database structure
└── .htaccess          # Apache configuration
```

## Setup Instructions

1. **Database Setup**
   - Import `database_schema.sql` into your MySQL database
   - Update database credentials in `config/config.php`

2. **Default Login Credentials**
   - Username: `admin`
   - Password: `admin123`
   - **Important:** Change password after first login!

3. **Access Admin Panel**
   - URL: `http://localhost/pam-trip/admin/`
   - This will automatically redirect to login page if not logged in
   - After login, redirects to dashboard

## Features

- ✅ Secure authentication system
- ✅ Session-based login
- ✅ Professional folder structure
- ✅ Reusable components (header, sidebar, footer)
- ✅ Modern responsive design
- ✅ Organized CSS and JavaScript

## File Access

- **Entry Point:** `index.php` - Automatically handles routing
- **Login:** `login.php` - User authentication
- **Dashboard:** `dashboard.php` - Main admin dashboard
- **Config:** `config/config.php` - Database and system settings

