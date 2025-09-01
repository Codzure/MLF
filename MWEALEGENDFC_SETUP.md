# 🏆 Mwea LFC Foundation API Setup for mwealegendfc.com

## 🚀 Your Specific Domain Configuration

**Domain**: `mwealegendfc.com`
**API Base URL**: `https://mwealegendfc.com/api/`

## ✅ Current Status
- [x] Database configuration updated with Hostinger prefix
- [x] Database credentials: `u365861277_mwea_username` / `Mwealfc@2025`
- [x] SQL schema prepared for import
- [ ] Database created in Hostinger
- [ ] Files uploaded to domain
- [ ] API tested and working

## 📋 Step-by-Step Setup for mwealegendfc.com

### Step 1: Upload Files to Your Domain

1. **Access Hostinger File Manager**:
   - Login to Hostinger Control Panel
   - Go to "Files" → "File Manager"
   - Navigate to `public_html` for `mwealegendfc.com`

2. **Upload Project Files**:
   - Create ZIP of entire project folder
   - Upload to `public_html`
   - Extract files
   - Your structure should be:
   ```
   public_html/
   ├── index.html
   ├── script.js
   ├── styles.css
   ├── images/
   ├── api/
   │   ├── config/
   │   ├── controllers/
   │   ├── *.php files
   │   └── uploads/
   └── gallery.html
   ```

### Step 2: Create Database

1. **In Hostinger Control Panel**:
   - Go to "Databases" → "MySQL Databases"
   - **Create Database**: `mwea_lfc_db` (becomes `u365861277_mwea_lfc_db`)
   - **Create User**: `mwea_username` (becomes `u365861277_mwea_username`)
   - **Password**: `Mwealfc@2025`
   - **Assign user to database** with "All Privileges"

### Step 3: Import Database Schema

1. **Access phpMyAdmin**:
   - From Hostinger → "Databases" → "phpMyAdmin"
2. **Select Database**: `u365861277_mwea_lfc_db`
3. **Import**: Upload `api/database_schema_hostinger.sql`

### Step 4: Test Your API

**API Status Test**:
```
https://mwealegendfc.com/api/
```

**Expected Response**:
```json
{
  "status": "success",
  "message": "Mwea LFC Foundation API v1.0.0",
  "database_status": {
    "status": "success",
    "message": "Database connection successful"
  }
}
```

## 🧪 Test Your Live API Endpoints

### Match Endpoints
```
📍 Next Match:
https://mwealegendfc.com/api/matches.php?next=1

📍 All Matches:
https://mwealegendfc.com/api/matches.php

📍 Recent Matches:
https://mwealegendfc.com/api/matches.php?recent=1
```

### News Endpoints
```
📰 Latest News:
https://mwealegendfc.com/api/news.php?latest=1&limit=5

📰 All News:
https://mwealegendfc.com/api/news.php

📰 News by Category:
https://mwealegendfc.com/api/news.php?category=general
```

### Leadership Endpoints
```
👥 All Leadership:
https://mwealegendfc.com/api/leadership.php

👥 Club Leadership:
https://mwealegendfc.com/api/leadership.php?category=club_leadership

👥 Executive Committee:
https://mwealegendfc.com/api/leadership.php?category=executive_committee
```

### Gallery Endpoints
```
📸 All Gallery:
https://mwealegendfc.com/api/gallery.php

📸 Match Photos:
https://mwealegendfc.com/api/gallery.php?category=match

📸 Featured Images:
https://mwealegendfc.com/api/gallery.php?featured=1
```

## 🔧 Frontend Integration for mwealegendfc.com

Update your `script.js` to use your live API:

```javascript
// API Configuration
const API_BASE_URL = 'https://mwealegendfc.com/api';

// Load next match
async function loadNextMatch() {
    try {
        const response = await fetch(`${API_BASE_URL}/matches.php?next=1`);
        const data = await response.json();
        
        if (data.status === 'success' && data.data) {
            // Update match display
            document.getElementById('home-team').textContent = data.data.home_team;
            document.getElementById('away-team').textContent = data.data.away_team;
            document.getElementById('match-date').textContent = new Date(data.data.match_date).toLocaleDateString();
            document.getElementById('venue').textContent = data.data.venue;
        }
    } catch (error) {
        console.error('Error loading match:', error);
    }
}

// Load latest news
async function loadLatestNews() {
    try {
        const response = await fetch(`${API_BASE_URL}/news.php?latest=1&limit=3`);
        const data = await response.json();
        
        if (data.status === 'success') {
            const newsContainer = document.getElementById('news-container');
            newsContainer.innerHTML = ''; // Clear existing
            
            data.data.forEach(article => {
                const newsElement = document.createElement('div');
                newsElement.className = 'news-item';
                newsElement.innerHTML = `
                    <h3>${article.title}</h3>
                    <p>${article.excerpt || article.content.substring(0, 150)}...</p>
                    <small>${new Date(article.published_at).toLocaleDateString()}</small>
                `;
                newsContainer.appendChild(newsElement);
            });
        }
    } catch (error) {
        console.error('Error loading news:', error);
    }
}

// Load leadership
async function loadLeadership() {
    try {
        const response = await fetch(`${API_BASE_URL}/leadership.php?category=club_leadership`);
        const data = await response.json();
        
        if (data.status === 'success') {
            // Update leadership display
            console.log('Leadership data:', data.data);
        }
    } catch (error) {
        console.error('Error loading leadership:', error);
    }
}

// Submit contact form
async function submitContactForm(event) {
    event.preventDefault();
    
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        subject: document.getElementById('subject').value,
        message: document.getElementById('message').value
    };
    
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
            alert('Thank you! Your message has been sent successfully.');
            document.getElementById('contact-form').reset();
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        alert('Error submitting form. Please try again.');
        console.error('Contact form error:', error);
    }
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadNextMatch();
    loadLatestNews();
    loadLeadership();
    
    // Attach contact form handler
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', submitContactForm);
    }
});
```

## 🧪 API Tester for Your Domain

Upload the test file and visit:
```
https://mwealegendfc.com/test_api.html
```

Update the API URL in the tester to:
```
https://mwealegendfc.com/api
```

## 📱 Quick Browser Tests

Open browser console on `https://mwealegendfc.com` and run:

```javascript
// Test API connection
fetch('https://mwealegendfc.com/api/')
  .then(response => response.json())
  .then(data => console.log('API Status:', data));

// Test next match
fetch('https://mwealegendfc.com/api/matches.php?next=1')
  .then(response => response.json())
  .then(data => console.log('Next Match:', data));

// Test leadership
fetch('https://mwealegendfc.com/api/leadership.php?category=club_leadership')
  .then(response => response.json())
  .then(data => console.log('Leadership:', data));

// Test contact form
fetch('https://mwealegendfc.com/api/contact.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'Test User',
    email: 'test@example.com',
    message: 'API test message'
  })
})
.then(response => response.json())
.then(data => console.log('Contact Test:', data));
```

## ✅ Final Checklist for mwealegendfc.com

- [ ] Files uploaded to `public_html` on Hostinger
- [ ] Database `u365861277_mwea_lfc_db` created
- [ ] Database user `u365861277_mwea_username` created and assigned
- [ ] SQL schema imported successfully
- [ ] API responds at `https://mwealegendfc.com/api/`
- [ ] Test endpoints working correctly
- [ ] Frontend JavaScript updated with live API URLs
- [ ] Contact form submissions saving to database
- [ ] SSL certificate enabled for https://

## 🎯 Success Indicators

**When everything is working, you'll see**:

1. **API Status**: ✅ Database connected successfully
2. **Match Data**: Real match information from database
3. **Leadership**: Your club leadership displayed dynamically
4. **Contact Form**: Messages saved to `contact_messages` table
5. **News**: Dynamic news articles (when you add them)
6. **Gallery**: Photo management system ready

Your domain `mwealegendfc.com` is ready to become a fully dynamic football club website! 🏆⚽
