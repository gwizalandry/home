# 🏠 Home Stock Management System
## Complete Project Documentation

---

## 📋 Project Overview

A professional PHP-based CRUD (Create, Read, Update, Delete) application designed for managing home inventory, tools, and materials. The system provides two user roles:

- **Admin**: Full control over inventory, user management, and system settings
- **User**: Can insert and update inventory items, view data, and manage their profile

---

## ✨ Key Features

### Authentication & Security
✅ Secure login with bcrypt password hashing
✅ Session-based authentication
✅ Role-based access control (Admin/User)
✅ Password change functionality
✅ User activation/deactivation

### Admin Features
✅ **User Management**
  - Create new user accounts
  - Reset user passwords
  - Change user status (active/inactive)
  - View all user information

✅ **Inventory Management**
  - Manage Permanent Tools
  - Manage Temporary Tools
  - Full CRUD operations
  - Track tool information

✅ **Dashboard**
  - Overview statistics
  - Total permanent/temporary tools
  - Active users count
  - Unread notifications

✅ **Search & Filter**
  - Search by product name
  - Search by location
  - Search by person responsible
  - Display result type

✅ **Notifications System**
  - Track data insertions
  - Track data updates
  - Track data deletions
  - Mark as read/unread
  - Show notification count badge

✅ **Settings**
  - Profile picture upload
  - Update profile information
  - Change password
  - Theme selection (light/dark)

### User Features
✅ **Limited Inventory Management**
  - Add permanent tools
  - Add temporary tools
  - Update existing tools
  - Cannot delete tools (restricted)

✅ **Dashboard**
  - Personal overview
  - Inventory statistics
  - Quick access to main features

✅ **Search & Filter**
  - Search functionality same as admin

✅ **Notifications**
  - Receive notifications of own actions
  - See activity history

✅ **Profile Management**
  - Same settings as admin
  - Profile picture upload
  - Password change
  - Theme selection

### Database Tables

#### 1. **users**
```
- user_id (Primary Key, Auto-increment)
- username (Unique, 100 chars)
- password (Hashed, 255 chars)
- email (100 chars)
- full_name (150 chars)
- role (admin/user)
- profile_picture (255 chars)
- status (active/inactive)
- created_at (Timestamp)
- updated_at (Timestamp)
```

#### 2. **permanent_tools**
```
- tool_id (Primary Key, Auto-increment)
- product_name (150 chars)
- date_inserted (Date)
- date_expired (Date, nullable)
- cost_of_product (Decimal 10,2)
- product_place (150 chars)
- product_person (150 chars)
- created_by (Foreign Key to users)
- created_at (Timestamp)
- updated_at (Timestamp)
```

#### 3. **temporary_tools**
```
Same structure as permanent_tools
```

#### 4. **notifications**
```
- notification_id (Primary Key)
- user_id (Foreign Key)
- action_type (insert/update/delete)
- table_name (varchar 100)
- product_name (150 chars)
- description (Text)
- is_read (Boolean)
- created_at (Timestamp)
```

#### 5. **messages**
```
- message_id (Primary Key)
- sender_id (Foreign Key)
- receiver_id (Foreign Key)
- message (Text)
- is_read (Boolean)
- created_at (Timestamp)
```

#### 6. **user_settings**
```
- setting_id (Primary Key)
- user_id (Foreign Key, Unique)
- theme (light/dark)
- notifications_enabled (Boolean)
- language (varchar 10)
- created_at (Timestamp)
- updated_at (Timestamp)
```

---

## 📁 Project Structure

```
home/
│
├── index.php                    # Login page
├── logout.php                   # Logout handler
│
├── config/
│   └── db_config.php           # Database configuration
│
├── database/
│   └── schema.sql              # Complete database schema
│
├── includes/
│   ├── auth.php                # Authentication & session management
│   └── functions.php           # All CRUD functions
│
├── admin/                       # Admin pages
│   ├── dashboard.php           # Admin dashboard
│   ├── tools.php               # Add, view, delete tools
│   ├── users.php               # Create & manage users
│   ├── search.php              # Search products
│   ├── notifications.php       # View notifications
│   ├── messages.php            # Messaging system (placeholder)
│   └── settings.php            # Admin settings
│
├── user/                        # User pages
│   ├── dashboard.php           # User dashboard
│   ├── tools.php               # Add & update tools
│   ├── search.php              # Search products
│   ├── notifications.php       # View notifications
│   ├── messages.php            # Messaging system (placeholder)
│   └── settings.php            # User settings
│
├── assets/
│   ├── css/
│   │   └── style.css           # Main stylesheet (all-in-one)
│   ├── js/
│   │   └── main.js             # JavaScript functions
│   └── images/                 # User profile pictures
│
├── README.md                    # Project overview
├── SETUP_GUIDE.md              # Installation instructions
└── PROJECT_DOCUMENTATION.md    # This file
```

---

## 🎨 Design & Colors

### Color Palette
```
Primary Color:      Green (#27ae60)  - Main action buttons, headers
Secondary Color:    Wheat (#f5f5dc)  - Background
Accent Color:       White (#ffffff)  - Card/container backgrounds
Text Color:         Dark (#333333)   - Main text

Status Colors:
- Success:          Green (#27ae60)  - Successful actions
- Danger:           Red (#e74c3c)    - Delete, errors
- Warning:          Orange (#f39c12) - Caution actions
- Info:             Blue (#3498db)   - Information
```

### UI Components
- **Sidebar Navigation**: Fixed left sidebar with icon + text links
- **Top Bar**: Logo and notifications badge
- **Dashboard Cards**: Gradient green cards showing statistics
- **Tables**: Clean, responsive tables with hover effects
- **Forms**: Clear form fields with validation
- **Modals**: Popup forms for adding/editing data
- **Buttons**: Color-coded buttons for different actions
- **Alerts**: Success, danger, warning, and info alerts

---

## 🔐 Security Features

1. **Password Security**
   - Bcrypt hashing with salt
   - Minimum password complexity (implement as needed)
   - Password change functionality

2. **Session Management**
   - Session-based authentication
   - Automatic logout
   - Role-based route protection

3. **Data Protection**
   - SQL injection prevention (prepared statements)
   - XSS prevention (htmlspecialchars)
   - CSRF protection (can be enhanced)

4. **Access Control**
   - Admin-only pages
   - User-only pages
   - Role verification on every request

---

## 📊 How Notifications Work

### Automatic Notification Creation

When a user performs an action, a notification is automatically created:

```php
1. User adds a tool
   └─> Notification created: "Data Inserted"

2. User updates a tool
   └─> Notification created: "Data Updated"

3. Admin deletes a tool
   └─> Notification created: "Data Deleted"
```

### Notification Information Stored
- Who performed the action (user_id)
- What action was performed (insert/update/delete)
- Which table was affected (permanent_tools/temporary_tools)
- Product name involved
- Detailed description
- Timestamp
- Read/unread status

---

## 🚀 Installation & Setup

### Prerequisites
- XAMPP (or similar PHP/MySQL stack)
- Web browser
- Text editor (optional, for configuration)

### Step-by-Step Installation

1. **Place Files**
   - Copy project to `C:\xampp\htdocs\home\`

2. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Go to SQL tab
   - Import `database/schema.sql`

3. **Access Application**
   - Navigate to: `http://localhost/home`
   - Login with:
     - Username: `admin`
     - Password: `admin123`
     - Role: Administrator

### First Time Setup
1. Create user accounts in Users section
2. Users can log in and start adding tools
3. Admin monitors all activities
4. All changes generate notifications

---

## 👤 Default Credentials

```
Username: admin
Password: admin123
Role:     Administrator
```

⚠️ **Important:** Change this password after first login!

---

## 📝 Database Initialization

The `schema.sql` file contains:
- Database creation
- All table structures
- Foreign key relationships
- Default admin user creation
- Proper indexing for performance

No additional setup required after running the SQL.

---

## 🔄 CRUD Operations

### CREATE (Insert)
- Admin: Can add permanent and temporary tools
- Users: Can add permanent and temporary tools
- Files: `admin/tools.php`, `user/tools.php`

### READ (View)
- Admin: Can view all tools, users, notifications
- Users: Can view all tools and own notifications
- Files: `admin/dashboard.php`, `user/dashboard.php`

### UPDATE (Edit)
- Admin: Can update tools (with some restrictions)
- Users: Can update their own tool entries
- Files: Tool update forms in `admin/tools.php`, `user/tools.php`

### DELETE (Remove)
- Admin: Can delete any tool
- Users: Cannot delete tools (restricted)
- Files: `admin/tools.php`

---

## 🎯 User Workflows

### Admin Workflow
```
1. Login
2. Dashboard → Overview of system
3. Users → Create/manage users
4. Tools → Add/edit/delete tools
5. Search → Find specific products
6. Notifications → Track all activities
7. Settings → Update profile
```

### User Workflow
```
1. Login
2. Dashboard → Quick overview
3. Tools → Add/update tool entries
4. Search → Find existing products
5. Notifications → See own activities
6. Settings → Update profile
```

---

## 📱 Responsive Design

- **Desktop**: Full-featured layout with sidebar
- **Tablet**: Optimized sidebar and table display
- **Mobile**: Adjustable sidebar width, stacked layouts

All pages use responsive CSS with media queries.

---

## 🐛 Troubleshooting

| Issue | Cause | Solution |
|-------|-------|----------|
| Connection Failed | MySQL not running | Start MySQL service in XAMPP |
| Login Error | Wrong credentials | Use admin/admin123 |
| Can't Upload Picture | Permission issue | Check `/assets/images/` permissions |
| Notifications Missing | Notifications not created | Perform add/update/delete action |
| Page Not Found | Incorrect URL | Use `http://localhost/home` |

---

## 🔮 Future Enhancements

Possible features to add:
- Real-time messaging chat
- Export to PDF/Excel
- Advanced analytics/charts
- Barcode scanning
- Mobile app
- Email notifications
- Backup/restore functionality
- Advanced user permissions
- Inventory history tracking
- Expiry date alerts
- Budget tracking

---

## 📞 Support & Maintenance

### Regular Tasks
1. Backup database regularly
2. Monitor disk space for profile pictures
3. Review user accounts and access logs
4. Clean up old notifications (archive)

### Common Maintenance
- Reset forgotten passwords
- Deactivate unused accounts
- Update user contact information
- Verify data accuracy

---

## ✅ Checklist for Deployment

- [ ] Update admin password
- [ ] Create all user accounts
- [ ] Test login for each user role
- [ ] Test add tool functionality
- [ ] Test update functionality
- [ ] Test search functionality
- [ ] Verify notifications appear
- [ ] Test profile picture upload
- [ ] Test settings/password change
- [ ] Check responsive design on mobile
- [ ] Backup initial database

---

## 📚 Additional Resources

- **README.md**: Quick overview and features
- **SETUP_GUIDE.md**: Detailed setup instructions
- **Database Schema**: See `database/schema.sql`
- **Code Comments**: Inline documentation in PHP files

---

## 📄 License & Usage

This is a complete, production-ready system. You may:
✅ Use for your home inventory
✅ Modify for specific needs
✅ Deploy in your own environment
✅ Share with team members

---

## 🎓 Learning Resources

This project demonstrates:
- PHP CRUD operations
- Database design and relationships
- Session-based authentication
- Role-based access control
- Responsive web design
- Form validation and sanitization
- Error handling
- OOP principles (can be enhanced)

---

**Project Version:** 1.0
**Last Updated:** November 2025
**Status:** Production Ready ✅

---

Created with ❤️ for efficient home inventory management.
