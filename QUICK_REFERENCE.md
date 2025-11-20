# 🚀 Quick Reference Guide
## Home Stock Management System

---

## 🔑 Login Credentials

```
Admin Account:
  Username: admin
  Password: admin123
  Role:     Administrator
```

---

## 📂 Where to Find Things

| Feature | Location | Access |
|---------|----------|--------|
| Add Tools | `/admin/tools.php` or `/user/tools.php` | Both |
| Manage Users | `/admin/users.php` | Admin Only |
| Search Products | `/admin/search.php` or `/user/search.php` | Both |
| View Notifications | `/admin/notifications.php` or `/user/notifications.php` | Both |
| Settings | `/admin/settings.php` or `/user/settings.php` | Both |
| Messages | `/admin/messages.php` or `/user/messages.php` | Both (Coming Soon) |
| Logout | `/logout.php` | Both |

---

## ⚙️ Configuration Files

```
Database Config:     /config/db_config.php
Styles:             /assets/css/style.css
JavaScript:         /assets/js/main.js
Database Schema:    /database/schema.sql
```

---

## 📊 Database Tables

| Table | Purpose | Key Fields |
|-------|---------|-----------|
| users | User accounts & auth | username, password, role, status |
| permanent_tools | Long-term inventory | product_name, date_inserted, cost |
| temporary_tools | Short-term inventory | product_name, date_inserted, date_expired |
| notifications | Activity tracking | action_type, product_name, is_read |
| messages | User communication | sender_id, receiver_id, message |
| user_settings | User preferences | theme, notifications_enabled |

---

## 🎯 Common Tasks

### Create a New User (Admin)
1. Go to **Users** → Click **"+ Create New User"**
2. Fill in: Username, Password, Email, Full Name
3. Click **Create User**

### Add a Tool
1. Go to **Manage Tools**
2. Click **"+ Add Permanent Tool"** or **"+ Add Temporary Tool"**
3. Fill all fields:
   - Product Name
   - Date Inserted
   - Date Expired (optional)
   - Cost
   - Location
   - Person Responsible
4. Click **Add Tool**

### Search for a Product
1. Go to **Search Product**
2. Enter search term (name, location, or person)
3. Click **Search**
4. View results in table

### Change Password
1. Go to **Settings** ⚙️
2. Scroll to **"Change Password"**
3. Enter current & new password
4. Click **Change Password**

### Update Profile Picture
1. Go to **Settings** ⚙️
2. Click **"Choose Image"**
3. Select JPG/PNG file
4. Click **Upload Picture**

### Reset User Password (Admin)
1. Go to **Users**
2. Find user in list
3. Click **"Reset Pass"** button
4. Enter new password
5. Click **Reset Password**

### Deactivate User (Admin)
1. Go to **Users**
2. Find user in list
3. Click **"Toggle Status"** button
4. Select "Inactive"
5. Click **Update Status**

---

## 🔔 Notifications

**Automatically Created When:**
- ✅ User adds a tool → "Data Inserted"
- ✏️ User updates a tool → "Data Updated"
- 🗑️ Admin deletes a tool → "Data Deleted"

**View Notifications:**
- Click 🔔 icon in top right
- Or go to **Notifications** menu
- NEW badge = Unread notification

---

## 📋 Tool Fields Explained

| Field | Description | Required? |
|-------|-------------|-----------|
| Product Name | Name of the tool/item | ✅ Yes |
| Date Inserted | When tool was added | ✅ Yes |
| Date Expired | When tool expires/ages | ❌ Optional |
| Cost | Price of the tool | ✅ Yes |
| Location | Where tool is stored | ✅ Yes |
| Person Responsible | Who manages this tool | ✅ Yes |

---

## 🎨 Color Meanings

| Color | Meaning | Examples |
|-------|---------|----------|
| 🟢 Green | Primary action / Success | Buttons, Headers |
| 🔴 Red | Delete / Danger | Delete buttons |
| 🟠 Orange | Warning / Update | Edit buttons |
| 🔵 Blue | Information | Info messages |
| ⚪ Wheat | Background | Page background |

---

## 🔐 Security Tips

1. **Change Admin Password Immediately**
   - Go to Settings → Change Password
   - Use strong password (mix of letters, numbers, symbols)

2. **Create Separate User Accounts**
   - Don't share one user account
   - Each person gets their own account

3. **Don't Share Passwords**
   - Use password reset if you forget

4. **Regular Backups**
   - Export database monthly
   - Keep backup copies safe

---

## ✅ System Requirements

- **Server**: PHP 5.6+
- **Database**: MySQL 5.0+
- **Browser**: Chrome, Firefox, Safari, Edge (latest versions)
- **Disk Space**: ~10MB
- **File Permissions**: Write access to `/assets/images/`

---

## 🐛 Quick Troubleshooting

| Problem | Solution |
|---------|----------|
| Can't login | Check username, password, and role selection |
| Page won't load | Ensure MySQL is running |
| No profile picture | Check file format (JPG/PNG) |
| Notifications missing | Perform add/update/delete action first |
| Slow performance | Clear browser cache |

---

## 📞 Support Contacts

- **Database Issues**: Check `config/db_config.php`
- **File Upload Issues**: Check folder permissions
- **Display Issues**: Clear browser cache (Ctrl+Shift+Del)

---

## 🔗 Important URLs

```
Login:          http://localhost/home
Admin Panel:    http://localhost/home/admin/dashboard.php
User Panel:     http://localhost/home/user/dashboard.php
PHPMyAdmin:     http://localhost/phpmyadmin
```

---

## 📅 Recommended Workflow

**First Day:**
1. ✅ Change admin password
2. ✅ Create user accounts
3. ✅ Test login for users
4. ✅ Add sample tools

**Ongoing:**
- ✅ Users add/update tools daily
- ✅ Check notifications weekly
- ✅ Review user list monthly
- ✅ Backup database monthly

---

## 📚 More Information

- **Full Setup**: See `SETUP_GUIDE.md`
- **Detailed Info**: See `PROJECT_DOCUMENTATION.md`
- **Project Overview**: See `README.md`

---

## 💾 Quick Database Backup

### Via PHPMyAdmin:
1. Go to `http://localhost/phpmyadmin`
2. Select `home_stock_db`
3. Click **Export**
4. Click **Go**
5. Save the .sql file

### Via Command Line:
```bash
mysqldump -u root -p home_stock_db > backup.sql
```

---

## 🎓 Learning Tips

- Explore each feature systematically
- Test both admin and user roles
- Try search with different keywords
- Check notifications after each action
- Test on different screen sizes

---

**Version:** 1.0  
**Last Updated:** November 2025  
**Status:** ✅ Ready to Use

For questions or issues, refer to the main documentation files.
