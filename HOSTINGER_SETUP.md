# Mwea LFC Foundation - Hostinger Deployment Guide for mwealegendfc.com

## 🚀 Complete Setup Instructions for Hostinger

### Prerequisites
- ✅ Hostinger hosting account with PHP 7.4+ and MySQL
- ✅ Domain name: `mwealegendfc.com` configured
- ✅ Database credentials: `u365861277_mwea_username` / `Mwealfc@2025`
- ✅ FTP/File Manager access

### Step 1: Database Setup

1. **Create MySQL Database** via Hostinger Control Panel:
   - Go to "Databases" → "MySQL Databases"
   - Create database: `mwea_lfc_db` (Hostinger will add prefix: `u365861277_mwea_lfc_db`)
   - Create database user: `mwea_username` (becomes: `u365861277_mwea_username`)
   - Password: `Mwealfc@2025`
   - Assign user to database with "All Privileges"

2. **Import Database Schema**:
   - Open phpMyAdmin from Hostinger control panel
   - Select your database: `u365861277_mwea_lfc_db`
   - Go to "Import" tab
   - Upload `api/database_schema_hostinger.sql` (NOT the original file)
   - Execute the import

### Step 2: File Upload

1. **Upload Files** (ZIP Method - Recommended):
   - Create ZIP: `mwea_lfc_website.zip` (already created for you)
   - Login to Hostinger File Manager
   - Navigate to `mwealegendfc.com` → `public_html` folder
   - Upload ZIP file and extract to root
   - Ensure `api/` folder is uploaded with all subfolders
   - Set proper permissions (755 for folders, 644 for files)

2. **Configure Uploads Folder**:
   ```bash
   chmod 755 api/uploads/
   chmod 755 api/uploads/gallery/
   chmod 755 api/uploads/news/
   chmod 755 api/uploads/teams/
   ```

### Step 3: Database Configuration

Database configuration already updated in `api/config/database.php`:

```php
private $host = "localhost";                    // Hostinger DB host  
private $db_name = "u365861277_mwea_lfc_db";    // Your database with prefix
private $username = "u365861277_mwea_username"; // Your username with prefix
private $password = "Mwealfc@2025";             // Your password
```

✅ **Configuration is ready - no changes needed!**

### Step 4: Test API Setup

1. **Test Database Connection**:
   - Visit: `https://mwealegendfc.com/api/`
   - Should show API info with database status

2. **Test Main Website**:
   - Visit: `https://mwealegendfc.com/` (main homepage)
   - Visit: `https://mwealegendfc.com/gallery.html` (gallery page)
   - Visit: `https://mwealegendfc.com/test_api.html` (API tester)

3. **Test API Endpoints**:
   ```bash
   # Get next match
   GET https://mwealegendfc.com/api/matches.php?next=1
   
   # Get latest news
   GET https://mwealegendfc.com/api/news.php?latest=1
   
   # Get leadership
   GET https://mwealegendfc.com/api/leadership.php?category=club_leadership
   
   # Get gallery
   GET https://mwealegendfc.com/api/gallery.php
   ```

### Step 5: Frontend Integration

Update your JavaScript in `script.js` to use the API:

```javascript
// API Configuration for mwealegendfc.com
const API_BASE_URL = 'https://mwealegendfc.com/api';

// Example: Fetch next match
async function loadNextMatch() {
    try {
        const response = await fetch(`${API_BASE_URL}/matches.php?next=1`);
        const data = await response.json();
        
        if (data.status === 'success' && data.data) {
            // Update match information in your HTML
            updateMatchDisplay(data.data);
        }
    } catch (error) {
        console.error('Error loading match:', error);
    }
}

// Example: Submit contact form
async function submitContactForm(formData) {
    try {
        const response = await fetch(`${API_BASE_URL}/contact.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
            alert('Message sent successfully!');
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        console.error('Error submitting form:', error);
    }
}
```

### Step 6: API Endpoints Reference

#### Matches API
- `GET /api/matches.php` - All matches
- `GET /api/matches.php?next=1` - Next match
- `GET /api/matches.php?recent=1` - Recent matches
- `POST /api/matches.php` - Create match (admin)

#### News API
- `GET /api/news.php` - All news
- `GET /api/news.php?latest=1&limit=5` - Latest 5 articles
- `GET /api/news.php?category=match_report` - By category
- `POST /api/news.php` - Create article (admin)

#### Gallery API
- `GET /api/gallery.php` - All images
- `GET /api/gallery.php?category=match` - By category
- `GET /api/gallery.php?featured=1` - Featured images
- `POST /api/gallery.php` - Upload images

#### Leadership API
- `GET /api/leadership.php` - All members grouped by category
- `GET /api/leadership.php?category=club_leadership` - Specific category

#### Contact API
- `POST /api/contact.php` - Submit contact form
- `GET /api/contact.php` - Get messages (admin)

### Step 7: Security Configuration

1. **Environment Variables** (create `api/.env`):
   ```env
   DB_HOST=localhost
   DB_NAME=u365861277_mwea_lfc_db
   DB_USER=u365861277_mwea_username
   DB_PASS=Mwealfc@2025
   ADMIN_EMAIL=admin@mwealegendfc.com
   ```

2. **File Permissions**:
   ```bash
   chmod 600 api/config/database.php
   chmod 600 api/.env
   chmod 755 api/uploads/
   ```

### Step 8: Testing Checklist for mwealegendfc.com

- [ ] Main website loads: `https://mwealegendfc.com/`
- [ ] Gallery page works: `https://mwealegendfc.com/gallery.html`
- [ ] API tester loads: `https://mwealegendfc.com/test_api.html`
- [ ] Database connection successful: `https://mwealegendfc.com/api/`
- [ ] API endpoints respond correctly
- [ ] Leadership data displays: `https://mwealegendfc.com/api/leadership.php`
- [ ] Contact form submissions save to database
- [ ] File uploads work (test gallery upload)
- [ ] CORS headers allow frontend requests
- [ ] Error handling works properly

### Troubleshooting

**Common Issues:**

1. **Database Connection Failed**:
   - Check database credentials in `config/database.php`
   - Verify database exists and user has privileges
   - Check Hostinger database host (might not be localhost)

2. **CORS Errors**:
   - Ensure `.htaccess` file is uploaded
   - Check if mod_headers is enabled on Hostinger

3. **File Upload Issues**:
   - Check folder permissions (755 for uploads folder)
   - Verify upload_max_filesize in `.htaccess`

4. **500 Internal Server Error**:
   - Check PHP error logs in Hostinger control panel
   - Verify PHP version compatibility (7.4+)

### Hostinger-Specific Notes

1. **Database Host**: May be different from localhost. Check Hostinger docs.
2. **File Permissions**: Use File Manager in control panel to set permissions
3. **PHP Configuration**: Some settings may need to be configured via .htaccess
4. **SSL**: Enable SSL certificate for https:// API calls

### API Usage Examples

```javascript
// Complete integration example for mwealegendfc.com
const API_BASE_URL = 'https://mwealegendfc.com/api';

// Load and display next match
async function displayNextMatch() {
    const response = await fetch(`${API_BASE_URL}/matches.php?next=1`);
    const data = await response.json();
    
    if (data.status === 'success' && data.data) {
        const match = data.data;
        document.getElementById('home-team').textContent = match.home_team;
        document.getElementById('away-team').textContent = match.away_team;
        document.getElementById('match-date').textContent = new Date(match.match_date).toLocaleDateString();
        document.getElementById('venue').textContent = match.venue;
    }
}

// Load latest news
async function displayLatestNews() {
    const response = await fetch(`${API_BASE_URL}/news.php?latest=1&limit=3`);
    const data = await response.json();
    
    if (data.status === 'success') {
        const newsContainer = document.getElementById('news-container');
        newsContainer.innerHTML = ''; // Clear existing
        data.data.forEach(article => {
            const newsItem = document.createElement('div');
            newsItem.className = 'news-item';
            newsItem.innerHTML = `
                <h3>${article.title}</h3>
                <p>${article.excerpt || article.content.substring(0, 150)}...</p>
                <small>${new Date(article.published_at).toLocaleDateString()}</small>
            `;
            newsContainer.appendChild(newsItem);
        });
    }
}

// Load leadership data
async function displayLeadership() {
    const response = await fetch(`${API_BASE_URL}/leadership.php?category=club_leadership`);
    const data = await response.json();
    
    if (data.status === 'success') {
        console.log('Leadership loaded:', data.data);
        // Update your leadership display here
    }
}

// Submit contact form
document.getElementById('contact-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        subject: document.getElementById('subject').value,
        message: document.getElementById('message').value
    };
    
    const response = await fetch(`${API_BASE_URL}/contact.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    });
    
    const result = await response.json();
    alert(result.message);
    
    if (result.status === 'success') {
        document.getElementById('contact-form').reset();
    }
});

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    displayNextMatch();
    displayLatestNews();
    displayLeadership();
});
```

### Support

For issues specific to this API:
1. Check the API status at `https://mwealegendfc.com/api/` 
2. Use the API tester at `https://mwealegendfc.com/test_api.html`
3. Review error logs in Hostinger control panel
4. Test individual endpoints using browser or Postman

### Quick Reference URLs
- **Main Website**: `https://mwealegendfc.com/`
- **Gallery**: `https://mwealegendfc.com/gallery.html`
- **API Status**: `https://mwealegendfc.com/api/`
- **API Tester**: `https://mwealegendfc.com/test_api.html`
- **Database**: `u365861277_mwea_lfc_db`
- **Username**: `u365861277_mwea_username`
- **Password**: `Mwealfc@2025`

The API is designed to work seamlessly with Hostinger's shared hosting environment and includes all necessary configurations for optimal performance.
