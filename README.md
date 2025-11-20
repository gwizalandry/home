# Home Stock Management System

A comprehensive PHP CRUD application for managing home inventory tools and materials.

## Features

### Admin Dashboard
- User Management (Create, Edit, Delete Users)
- Tool Management (Permanent & Temporary)
- Search functionality across all products
- Notifications system (tracks all data changes)
- User Settings (Profile, Password, Theme)
- Messages system
- Comprehensive dashboard with statistics

### User Dashboard
- Add/Update tools to inventory
- Search for specific products
- View notifications of system activities
- Manage profile and settings
- Messaging with admin

### Security Features
- Secure login with password hashing (bcrypt)
- Session management
- Role-based access control (Admin/User)
- Password reset functionality

### Database
- Permanent Tools Table
- Temporary Tools Table
- User Management
- Notification System
- Messaging System
- User Settings

## Installation Steps

1. **Create Database:**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the SQL file from `/database/schema.sql`

2. **Configure Database:**
   - Edit `config/db_config.php` if needed
   - Default credentials: root / (empty password)

3. **Access the Application:**
   - Navigate to http://localhost/home
   - Use demo login:
     - Username: `admin`
     - Password: `admin123`
     - Role: Administrator

## Project Structure

```
home/
├── index.php                 # Login page
├── logout.php               # Logout handler
├── config/
│   └── db_config.php       # Database configuration
├── database/
│   └── schema.sql          # Database schema
├── includes/
│   ├── auth.php            # Authentication functions
│   └── functions.php       # CRUD operations
├── admin/
│   ├── dashboard.php       # Admin dashboard
│   ├── tools.php           # Manage tools
│   ├── users.php           # User management
│   ├── search.php          # Search products
│   ├── notifications.php   # View notifications
│   ├── messages.php        # Messaging (upcoming)
│   └── settings.php        # Admin settings
├── user/
│   ├── dashboard.php       # User dashboard
│   ├── tools.php           # Manage tools
│   ├── search.php          # Search products
│   ├── notifications.php   # View notifications
│   ├── messages.php        # Messaging (upcoming)
│   └── settings.php        # User settings
└── assets/
    ├── css/
    │   └── style.css       # Main stylesheet
    ├── js/
    │   └── main.js         # JavaScript functions
    └── images/             # User profile pictures
```

## Database Tables

### users
- user_id (Primary Key)
- username
- password
- email
- full_name
- role (admin/user)
- profile_picture
- status (active/inactive)
- created_at

### permanent_tools
- tool_id (Primary Key)
- product_name
- date_inserted
- date_expired
- cost_of_product
- product_place
- product_person
- created_by (Foreign Key)

### temporary_tools
Similar to permanent_tools

### notifications
- notification_id (Primary Key)
- user_id
- action_type (insert/update/delete)
- table_name
- product_name
- description
- is_read
- created_at

### messages
- message_id (Primary Key)
- sender_id
- receiver_id
- message
- is_read
- created_at

### user_settings
- setting_id (Primary Key)
- user_id
- theme (light/dark)
- notifications_enabled
- language

## Color Scheme
- Primary: Green (#27ae60)
- Secondary: Wheat (#f5f5dc)
- Accent: White (#ffffff)
- Success: Green (#27ae60)
- Danger: Red (#e74c3c)
- Warning: Orange (#f39c12)
- Info: Blue (#3498db)

## Future Enhancements
- Real-time messaging system
- Advanced analytics and charts
- Export to PDF/Excel
- Backup and restore functionality
- User activity logs
- Advanced search filters
