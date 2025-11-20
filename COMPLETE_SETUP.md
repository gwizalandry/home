# 🚀 Complete Setup Guide - Step by Step
## Home Stock Management System

---

## ⚠️ BEFORE YOU START

**YOU MUST HAVE XAMPP RUNNING!**

### Step 0: Start XAMPP

1. Go to: `C:\xampp\xampp-control.exe`
2. Click **Start** next to **MySQL**
   - Wait for it to turn GREEN
3. Click **Start** next to **Apache**
   - Wait for it to turn GREEN

Once both are GREEN, continue to Step 1.

---

## 📋 SETUP METHOD 1: Automatic Setup (Easiest)

### For Windows Users:

1. **Find the setup file:**
   - Go to: `C:\xampp\htdocs\home\`
   - Find: `setup.bat`

2. **Run the setup:**
   - Double-click `setup.bat`
   - Follow the on-screen instructions
   - Wait for completion message

3. **Done!**
   - Your database is created
   - Your tables are ready
   - Go to Step "Access Your Application" below

---

## 📊 SETUP METHOD 2: Manual Setup via PhpMyAdmin (Recommended for First-Time)

### Step 1: Open PhpMyAdmin

1. Open your web browser
2. Go to: **`http://localhost/phpmyadmin`**
3. You should see PhpMyAdmin interface

### Step 2: Create Database

1. Click on the **SQL** tab at the top
2. You should see a large text box
3. **Copy-paste the entire content** from:
   - File: `C:\xampp\htdocs\home\database\schema.sql`
   
   OR use the database creation script below:

### Step 3: Execute SQL

1. After pasting the SQL, click the **Go** button
2. Wait for the page to load
3. You should see:
   ```
   ✓ Database created
   ✓ 6 tables created
   ✓ Default admin user created
   ```

### Step 4: Verify Setup

1. Go to PhpMyAdmin
2. Look at the left sidebar
3. You should see a database called: **`home_stock_db`**
4. Click on it
5. You should see 6 tables:
   - `users`
   - `permanent_tools`
   - `temporary_tools`
   - `notifications`
   - `messages`
   - `user_settings`

If all tables are there → **Your database is ready!** ✓

---

## 📊 SETUP METHOD 3: Using Command Line (Advanced)

### Windows Command Prompt:

```bash
# Navigate to your project
cd C:\xampp\htdocs\home

# Connect to MySQL and run schema
"C:\xampp\mysql\bin\mysql.exe" -u root < database/schema.sql
```

---

## 💻 DATABASE STRUCTURE

### What gets created:

```sql
-- Database Name
home_stock_db

-- Tables (6 total)
1. users                  - User accounts
2. permanent_tools        - Long-term inventory
3. temporary_tools        - Short-term inventory
4. notifications          - Activity tracking
5. messages               - Messaging system
6. user_settings          - User preferences

-- Default Admin User
Username: admin
Password: admin123
```

---

## 🌐 ACCESS YOUR APPLICATION

### After database is created:

1. **Open your browser**
2. **Go to:**
   ```
   http://localhost/home
   ```

3. **You should see a GREEN login page**

4. **Login with:**
   ```
   Username: admin
   Password: admin123
   Role:     Administrator
   ```

5. **Click Login**

6. **You should see the Admin Dashboard** ✓

---

## ✅ VERIFICATION CHECKLIST

After setup, verify everything works:

- [ ] Can access `http://localhost/home`
- [ ] Login page loads with color scheme
- [ ] Can login with admin/admin123
- [ ] Can see Admin Dashboard
- [ ] Can see sidebar navigation
- [ ] No error messages
- [ ] Can click on "Users" menu
- [ ] Can click on "Tools" menu
- [ ] Can click on other pages

If all checked, your system is **READY TO USE!** ✓

---

## 🔧 TROUBLESHOOTING

### Problem 1: "Cannot connect to database"

**Solution:**
1. Make sure MySQL is running in XAMPP
2. Check that `config/db_config.php` has correct settings:
   ```php
   DB_HOST = 'localhost'
   DB_USER = 'root'
   DB_PASS = ''  (empty)
   DB_NAME = 'home_stock_db'
   ```
3. Restart MySQL
4. Try again

### Problem 2: "Database not found"

**Solution:**
1. Database wasn't created
2. Go back to "SETUP METHOD 2"
3. Make sure you pasted the ENTIRE `schema.sql` file
4. Click Go and wait for completion

### Problem 3: "Page not found" (404)

**Solution:**
1. Make sure Apache is running (green in XAMPP)
2. Check the URL is: `http://localhost/home`
3. Not: `http://localhost:8080/home` or `http://127.0.0.1/home`

### Problem 4: "Login failed"

**Solution:**
1. Check credentials:
   - Username: **admin** (not admin123)
   - Password: **admin123** (not admin)
   - Role: **Administrator** (must select this)
2. Clear browser cache (Ctrl+Shift+Delete)
3. Try again

### Problem 5: "Upload picture doesn't work"

**Solution:**
1. Create folder: `C:\xampp\htdocs\home\assets\images\`
2. Right-click folder → Properties
3. Security tab → Edit → Add "Users" → Give Full Control
4. Click Apply → OK

### Problem 6: Blank page

**Solution:**
1. Check if PHP errors exist
2. Make sure files are in correct location:
   - `C:\xampp\htdocs\home\index.php` ✓
   - `C:\xampp\htdocs\home\admin\` ✓
   - `C:\xampp\htdocs\home\user\` ✓
3. Restart Apache

---

## 📁 WHAT GETS CREATED

### Database Tables:

#### 1. users
```
Columns: user_id, username, password, email, full_name, role, 
         profile_picture, status, created_at, updated_at
```

#### 2. permanent_tools
```
Columns: tool_id, product_name, date_inserted, date_expired,
         cost_of_product, product_place, product_person, created_by
```

#### 3. temporary_tools
```
(Same structure as permanent_tools)
```

#### 4. notifications
```
Columns: notification_id, user_id, action_type, table_name,
         product_name, description, is_read, created_at
```

#### 5. messages
```
Columns: message_id, sender_id, receiver_id, message, is_read, created_at
```

#### 6. user_settings
```
Columns: setting_id, user_id, theme, notifications_enabled, language
```

---

## 🔐 DEFAULT ADMIN ACCOUNT

```
Username: admin
Password: admin123
Role:     Administrator
Email:    admin@homestockdb.com
```

⚠️ **IMPORTANT:**
Change this password immediately after first login!

---

## 🚀 QUICK START AFTER SETUP

### Day 1: Initial Setup
1. ✅ Login as admin
2. ✅ Change admin password
3. ✅ Create user accounts
4. ✅ Add some sample tools

### Day 2: Basic Usage
1. ✅ Login as user
2. ✅ Add a tool
3. ✅ Update a tool
4. ✅ Test search

### Day 3: Full Usage
1. ✅ Use all admin features
2. ✅ Monitor notifications
3. ✅ Upload profile picture
4. ✅ Change settings

---

## 📞 SUPPORT RESOURCES

### For Setup Issues:
- Read: `SETUP_GUIDE.md`
- Read: `QUICK_REFERENCE.md`

### For Usage Issues:
- Read: `QUICK_REFERENCE.md` (Common Tasks section)
- Read: `PROJECT_DOCUMENTATION.md`

### For Database Issues:
- Read: `PROJECT_DOCUMENTATION.md` (Database section)
- Check: `database/schema.sql`

---

## ✨ YOU'RE ALL SET!

After completing setup:

1. ✅ Database created
2. ✅ Tables configured
3. ✅ Admin account ready
4. ✅ Application running
5. ✅ Ready to use!

**Next Step:** Go to `http://localhost/home` and login!

---

## 📝 SETUP VERIFICATION SCRIPT

If you want to verify the database is set up correctly, visit:

```
http://localhost/home/verify_setup.php
```

This will show:
- ✓ Database connection status
- ✓ All tables existence
- ✓ Admin user verification
- ✓ Sample data counts

---

**Setup Guide Version**: 1.0
**Date**: November 2025
**Status**: Complete ✅

For additional help, check the documentation index at: `DOCUMENTATION_INDEX.md`
