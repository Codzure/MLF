# 🚀 Step-by-Step Hostinger Deployment Guide

## ✅ Prerequisites Check
- [x] Database credentials configured (`mwea_username` / `Mwealfc@2025`)
- [ ] Hostinger hosting account active
- [ ] Domain name configured

## 📋 Step-by-Step Deployment Process

### Step 1: Create MySQL Database on Hostinger

1. **Login to Hostinger Control Panel** (hpanel.hostinger.com)

2. **Navigate to Databases**:
   - Go to "Website" section
   - Click "Databases" → "MySQL Databases"

3. **Create New Database**:
   ```
   Database Name: mwea_lfc_db
   Username: mwea_username  
   Password: Mwealfc@2025
   ```
   
   **Note**: Hostinger may add a prefix to your database name (like `u123456789_mwea_lfc_db`)

4. **Note the Database Host**:
   - Usually `localhost` but could be different
   - Check the database connection details in Hostinger panel

### Step 2: Upload Files to Hostinger

**Option A: Using File Manager (Recommended)**

1. **Access File Manager**:
   - In Hostinger control panel → "Files" → "File Manager"
   - Navigate to `public_html` folder

2. **Upload Project Files**:
   - Create a ZIP file of your entire project folder
   - Upload ZIP file to `public_html`
   - Extract the ZIP file
   - Your structure should look like:
   ```
   public_html/
   ├── index.html
   ├── script.js
   ├── styles.css
   ├── images/
   ├── api/
   │   ├── config/
   │   ├── controllers/
   │   ├── utils/
   │   ├── uploads/
   │   ├── matches.php
   │   ├── news.php
   │   └── ...
   └── gallery.html
   ```

**Option B: Using FTP**

1. **Get FTP Credentials** from Hostinger control panel
2. **Use FTP Client** (FileZilla, WinSCP, etc.)
3. **Upload all files** to the `public_html` directory

### Step 3: Set File Permissions

**In Hostinger File Manager**:

1. **Navigate to your API folder**
2. **Set Permissions** (Right-click → Permissions):
   ```
   Folders: 755 (rwxr-xr-x)
   - api/ → 755
   - api/uploads/ → 755  
   - api/uploads/gallery/ → 755
   - api/uploads/news/ → 755
   - api/uploads/teams/ → 755
   
   Files: 644 (rw-r--r--)
   - All .php files → 644
   - .htaccess → 644
   ```

### Step 4: Import Database Schema

1. **Access phpMyAdmin**:
   - In Hostinger control panel → "Databases" → "phpMyAdmin"

2. **Select Your Database**:
   - Click on your database name (e.g., `u123456789_mwea_lfc_db`)

3. **Import SQL File**:
   - Click "Import" tab
   - Choose file: Upload `api/database_schema.sql`
   - Click "Go" to execute

4. **Verify Tables Created**:
   - Check that all tables are created:
     - teams, players, leadership, matches, news, gallery, sponsors, contact_messages, league_standings, settings

### Step 5: Update Database Configuration

**Edit `api/config/database.php`** if needed:

```php
private $host = "localhost"; // Check if this is correct for your Hostinger
private $db_name = "u123456789_mwea_lfc_db"; // Use actual database name with prefix
private $username = "u123456789_mwea_username"; // Use actual username with prefix  
private $password = "Mwealfc@2025";
```

**Note**: Hostinger often adds a prefix to usernames and database names. Check your actual credentials in the database section.

### Step 6: Test Your API

1. **Test API Status**:
   - Visit: `https://yourdomain.com/api/`
   - Should show API information and database connection status

2. **Test Individual Endpoints**:
   ```
   https://yourdomain.com/api/matches.php?next=1
   https://yourdomain.com/api/news.php?latest=1
   https://yourdomain.com/api/leadership.php
   https://yourdomain.com/api/gallery.php
   ```

3. **Expected Response Format**:
   ```json
   {
     "status": "success",
     "message": "Data retrieved successfully",
     "data": [...],
     "timestamp": "2025-01-13 12:00:00"
   }
   ```

### Step 7: Enable SSL (HTTPS)

1. **In Hostinger Control Panel**:
   - Go to "Security" → "SSL/TLS"
   - Enable SSL certificate for your domain

2. **Force HTTPS** (add to main .htaccess in public_html):
   ```apache
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

### Step 8: Test Frontend Integration

**Update your `script.js`** to use the live API:

```javascript
// Replace any localhost URLs with your domain
const API_BASE_URL = 'https://yourdomain.com/api';

// Test API connection
async function testAPI() {
    try {
        const response = await fetch(`${API_BASE_URL}/matches.php?next=1`);
        const data = await response.json();
        console.log('API Test:', data);
    } catch (error) {
        console.error('API Error:', error);
    }
}

// Call test function
testAPI();
```

## 🔧 Troubleshooting Common Issues

### Database Connection Issues

**Problem**: "Connection error" or database not found

**Solutions**:
1. **Check database credentials** in Hostinger panel
2. **Update database configuration** with correct prefix
3. **Verify database host** (might not be localhost)

```php
// Example with Hostinger prefix
private $host = "localhost"; 
private $db_name = "u123456789_mwea_lfc_db";
private $username = "u123456789_mwea_username";
```

### File Permission Issues

**Problem**: Upload errors or access denied

**Solutions**:
1. **Set correct permissions**:
   ```
   chmod 755 api/uploads/
   chmod 755 api/uploads/gallery/
   chmod 644 api/*.php
   ```

### CORS Issues

**Problem**: "Access blocked by CORS policy"

**Solutions**:
1. **Ensure .htaccess is uploaded** to api/ folder
2. **Check if mod_headers is enabled** (usually is on Hostinger)
3. **Test with curl** to verify headers

### 500 Internal Server Error

**Problem**: Server error when accessing API

**Solutions**:
1. **Check error logs** in Hostinger control panel (Error Logs section)
2. **Verify PHP version** (should be 7.4+ for this API)
3. **Check file paths** and includes in PHP files

## 📞 Testing Your Live API

### Browser Tests
```
https://yourdomain.com/api/
https://yourdomain.com/api/matches.php
https://yourdomain.com/api/leadership.php?category=club_leadership
```

### JavaScript Console Test
```javascript
// Test in browser console
fetch('https://yourdomain.com/api/matches.php?next=1')
  .then(response => response.json())
  .then(data => console.log(data));
```

### Contact Form Test
```javascript
// Test contact form submission
fetch('https://yourdomain.com/api/contact.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'Test User',
    email: 'test@example.com',
    message: 'Test message'
  })
})
.then(response => response.json())
.then(data => console.log(data));
```

## ✅ Post-Deployment Checklist

- [ ] Database created and schema imported
- [ ] All files uploaded with correct permissions
- [ ] API endpoints responding correctly
- [ ] Database connection successful
- [ ] SSL certificate enabled
- [ ] Contact form working
- [ ] Image upload functionality tested
- [ ] Error logs showing no critical errors

## 🎯 Next Steps After Deployment

1. **Integrate with Frontend**: Update your HTML/JS to use live API
2. **Add Admin Panel**: Create admin interface for content management
3. **Monitor Performance**: Check API response times and database queries
4. **Backup Strategy**: Set up regular database backups
5. **Security Updates**: Keep PHP and dependencies updated

Your API should now be fully functional on Hostinger! 🎉
