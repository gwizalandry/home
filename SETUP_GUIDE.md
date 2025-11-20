# Home Stock Management System - Setup Guide

## Quick Setup Instructions

### Step 1: Create the Database

1. Open **phpMyAdmin** in your browser:
   ```
   http://localhost/phpmyadmin
   ```

2. Click on the **SQL** tab in the top menu

3. Copy and paste the entire content from `database/schema.sql` file

4. Click **Go** to execute the SQL

   **Result:** You should see a success message. The database `home_stock_db` will be created with all tables.

### Step 2: Verify Installation

1. Go to your browser and navigate to:
   ```
   http://localhost/home
   ```

2. You should see the login page

3. Try logging in with:
   - **Username:** admin
   - **Password:** admin123
   - **Role:** Administrator

### Step 3: First Time Setup

#### As Administrator:
1. Go to **Users** section
2. Click **"+ Create New User"**
3. Add user accounts for team members
4. Set passwords and roles
5. Users can later change their passwords in Settings

#### As User:
1. Go to **Manage Tools**
2. Add permanent or temporary tools
3. Fill in all required fields:
   - Product Name
   - Date Inserted
   - Date Expired (optional)
   - Cost of Product
   - Product Location
   - Person Responsible

## Key Features to Explore

### Admin Features
- **Dashboard:** Overview of all tools and users
- **Manage Tools:** Add, view, and delete permanent/temporary tools
- **Users:** Create, manage, and reset user passwords
- **Search:** Find any product in the system
- **Notifications:** Track all data insertions, updates, and deletions
- **Settings:** Change profile picture, password, and theme

### User Features
- **Dashboard:** Quick overview of tool inventory
- **Manage Tools:** Add and update tools (Note: Users cannot delete)
- **Search:** Find specific tools
- **Notifications:** Receive updates on system activities
- **Settings:** Update profile and password

## Troubleshooting

### Issue: Connection Failed Error
**Solution:** 
- Check if MySQL is running
- Verify database credentials in `config/db_config.php`
- Ensure database name is `home_stock_db`

### Issue: Login Not Working
**Solution:**
- Verify you ran the SQL schema
- Use exact credentials: admin / admin123
- Clear browser cache and try again

### Issue: Can't Upload Profile Picture
**Solution:**
- Ensure `/assets/images/` folder has write permissions
- Use JPG or PNG format images
- Image should be under 5MB

### Issue: Notifications Not Showing
**Solution:**
- Notifications are created when you add/update/delete tools
- Check the database table `notifications` has data
- Refresh the page to see latest notifications

## Password Reset

### For Admin:
1. Go to **Settings** (⚙️)
2. Enter current password, new password, and confirm
3. Click **Change Password**

### For Users (By Admin):
1. Go to **Users** section
2. Find the user in the table
3. Click **Reset Pass** button
4. Enter new password
5. User will need to log in with new password

## Default Colors
- **Primary Color:** Green (#27ae60)
- **Secondary Color:** Wheat (#f5f5dc)
- **Accent Color:** White (#ffffff)

Theme can be changed in Settings to Dark mode (experimental).

## File Locations
- **Database Schema:** `/database/schema.sql`
- **Configuration:** `/config/db_config.php`
- **Admin Pages:** `/admin/`
- **User Pages:** `/user/`
- **Styles:** `/assets/css/style.css`
- **Scripts:** `/assets/js/main.js`
- **User Images:** `/assets/images/`

## Support
For issues or questions, check:
1. Browser console (F12) for errors
2. Database connection in `config/db_config.php`
3. File permissions for `/assets/images/` folder

## Next Steps
1. Create user accounts
2. Add some sample tools
3. Test search functionality
4. Explore notifications
5. Test password change feature
6. Customize settings as needed

---

**Happy Stock Management!** 📦
