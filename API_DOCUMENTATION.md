# 🏆 Mwea LFC Foundation API Documentation

## 📋 Overview

**Base URL**: `https://mwealegendfc.com/api/`  
**Version**: 1.0.0  
**Format**: JSON  
**Authentication**: None required for public endpoints  

## 🔧 API Status

### Check API Health
```http
GET /api/
```

**Response Example:**
```json
{
  "status": "success",
  "message": "Mwea LFC Foundation API v1.0.0",
  "data": {
    "name": "Mwea LFC Foundation API",
    "version": "1.0.0",
    "database_status": {
      "status": "success",
      "message": "Database connection successful"
    },
    "endpoints": { ... }
  },
  "timestamp": "2025-01-13 12:00:00"
}
```

---

## ⚽ Matches API

### Get All Matches
```http
GET /api/matches.php
```

**Query Parameters:**
- `status` (optional): `scheduled`, `live`, `finished`, `postponed`, `cancelled`
- `limit` (optional): Number of matches (default: 10)
- `upcoming` (optional): `true` for future matches only
- `recent` (optional): `true` for past matches only

**Example Request:**
```http
GET /api/matches.php?status=scheduled&limit=5
```

**Response:**
```json
{
  "status": "success",
  "message": "Matches retrieved successfully",
  "data": [
    {
      "id": 1,
      "home_team": "Mwea Legends FC",
      "away_team": "Kisumu Lakeside FC",
      "home_team_logo": null,
      "away_team_logo": null,
      "match_date": "2025-08-17 15:00:00",
      "venue": "Gathigiriri Prisons Grounds, Kirinyaga",
      "league": "Premier League",
      "matchday": 28,
      "status": "scheduled",
      "home_score": null,
      "away_score": null,
      "attendance": null,
      "match_description": "Join us for our upcoming battle...",
      "created_at": "2025-01-13 10:00:00",
      "updated_at": "2025-01-13 10:00:00"
    }
  ],
  "timestamp": "2025-01-13 12:00:00"
}
```

### Get Next Match
```http
GET /api/matches.php?next=1
```

**Response:**
```json
{
  "status": "success",
  "message": "Next match retrieved successfully",
  "data": {
    "id": 1,
    "home_team": "Mwea Legends FC",
    "away_team": "Kisumu Lakeside FC",
    "match_date": "2025-08-17 15:00:00",
    "venue": "Gathigiriri Prisons Grounds, Kirinyaga",
    "league": "Premier League",
    "status": "scheduled"
  }
}
```

### Get Single Match
```http
GET /api/matches.php?id=1
```

### Create Match (Admin)
```http
POST /api/matches.php
Content-Type: application/json

{
  "home_team": "Mwea Legends FC",
  "away_team": "Opponents FC",
  "match_date": "2025-09-15 15:00:00",
  "venue": "Stadium Name",
  "league": "Premier League",
  "matchday": 29,
  "match_description": "Important match description"
}
```

### Update Match (Admin)
```http
PUT /api/matches.php?id=1
Content-Type: application/json

{
  "status": "finished",
  "home_score": 2,
  "away_score": 1,
  "attendance": 500
}
```

---

## 📰 News API

### Get All News
```http
GET /api/news.php
```

**Query Parameters:**
- `category` (optional): `match_report`, `transfer`, `general`, `community`, `announcement`
- `featured` (optional): `true` for featured articles only
- `limit` (optional): Number of articles (default: 10)
- `offset` (optional): Pagination offset (default: 0)

**Example Request:**
```http
GET /api/news.php?category=match_report&limit=5
```

**Response:**
```json
{
  "status": "success",
  "message": "News retrieved successfully",
  "data": [
    {
      "id": 1,
      "title": "Victory Against Rivals",
      "slug": "victory-against-rivals",
      "content": "Full match report...",
      "excerpt": "Mwea Legends secured a crucial victory...",
      "featured_image": "api/uploads/news/image.jpg",
      "category": "match_report",
      "author": "Sports Writer",
      "status": "published",
      "featured": true,
      "views": 150,
      "published_at": "2025-01-13 09:00:00",
      "created_at": "2025-01-13 08:00:00",
      "updated_at": "2025-01-13 09:00:00"
    }
  ]
}
```

### Get Latest News
```http
GET /api/news.php?latest=1&limit=5
```

### Get Single Article
```http
GET /api/news.php?id=1
GET /api/news.php?slug=victory-against-rivals
```

### Create Article (Admin)
```http
POST /api/news.php
Content-Type: application/json

{
  "title": "New Signing Announcement",
  "content": "We are pleased to announce...",
  "excerpt": "Brief summary of the news",
  "category": "transfer",
  "author": "Club Media",
  "status": "published",
  "featured": true
}
```

### Upload Featured Image
```http
POST /api/news.php?upload=1
Content-Type: multipart/form-data

image: [file upload]
```

---

## 👥 Leadership API

### Get All Leadership (Grouped)
```http
GET /api/leadership.php
```

**Response:**
```json
{
  "status": "success",
  "message": "Leadership retrieved successfully",
  "data": {
    "club_leadership": [
      {
        "id": 1,
        "name": "Gudson Muchina",
        "position": "Club Patron",
        "category": "club_leadership",
        "bio": null,
        "photo_url": null,
        "email": null,
        "phone": null,
        "initials": "GM",
        "order_priority": 1,
        "status": "active",
        "created_at": "2025-01-13 10:00:00",
        "updated_at": "2025-01-13 10:00:00"
      }
    ],
    "executive_committee": [...],
    "community_leadership": [...]
  }
}
```

### Get Leadership by Category
```http
GET /api/leadership.php?category=club_leadership
GET /api/leadership.php?category=executive_committee
GET /api/leadership.php?category=community_leadership
```

### Get Single Member
```http
GET /api/leadership.php?id=1
```

### Create Leadership Member (Admin)
```http
POST /api/leadership.php
Content-Type: application/json

{
  "name": "John Doe",
  "position": "Assistant Coach",
  "category": "club_leadership",
  "bio": "Experienced coach with 10 years...",
  "email": "john@mwealegends.com",
  "phone": "+254700123456",
  "order_priority": 5
}
```

### Upload Member Photo
```http
POST /api/leadership.php?upload=1
Content-Type: multipart/form-data

photo: [file upload]
```

---

## 📸 Gallery API

### Get All Images
```http
GET /api/gallery.php
```

**Query Parameters:**
- `category` (optional): `match`, `training`, `community`, `events`, `facilities`
- `featured` (optional): `true` for featured images only
- `limit` (optional): Number of images (default: 20)
- `offset` (optional): Pagination offset (default: 0)

**Response:**
```json
{
  "status": "success",
  "message": "Gallery images retrieved successfully",
  "data": [
    {
      "id": 1,
      "title": "Victory Celebration",
      "description": "Team celebrating after the win",
      "image_url": "api/uploads/gallery/image.jpg",
      "category": "match",
      "event_date": "2025-01-12",
      "photographer": "Club Photographer",
      "featured": true,
      "status": "active",
      "created_at": "2025-01-13 10:00:00",
      "updated_at": "2025-01-13 10:00:00"
    }
  ]
}
```

### Get Images by Category
```http
GET /api/gallery.php?category=match
GET /api/gallery.php?category=training&limit=10
```

### Upload Images
```http
POST /api/gallery.php
Content-Type: multipart/form-data

images: [file upload(s)]
title: "Match Photos"
description: "Photos from today's match"
category: "match"
event_date: "2025-01-13"
photographer: "John Smith"
```

---

## 📧 Contact API

### Submit Contact Form
```http
POST /api/contact.php
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "subject": "Inquiry about membership",
  "message": "I would like to know more about..."
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Thank you for your message. We will get back to you soon!",
  "data": {
    "id": 1
  },
  "timestamp": "2025-01-13 12:00:00"
}
```

### Get Contact Messages (Admin)
```http
GET /api/contact.php
```

**Query Parameters:**
- `status` (optional): `new`, `read`, `replied`, `archived`
- `limit` (optional): Number of messages (default: 50)
- `offset` (optional): Pagination offset (default: 0)

### Update Message Status (Admin)
```http
PUT /api/contact.php?id=1
Content-Type: application/json

{
  "status": "read"
}
```

---

## 🚫 Error Responses

### Standard Error Format
```json
{
  "status": "error",
  "message": "Error description",
  "details": "Additional error details (optional)",
  "timestamp": "2025-01-13 12:00:00"
}
```

### Common Error Codes
- **400 Bad Request**: Invalid request data
- **401 Unauthorized**: Authentication required
- **404 Not Found**: Resource not found
- **422 Validation Error**: Form validation failed
- **429 Too Many Requests**: Rate limit exceeded
- **500 Internal Server Error**: Server error

### Rate Limiting
- **Contact Form**: 3 submissions per 5 minutes per IP
- **Other Endpoints**: No rate limiting (public read access)

---

## 📊 Response Codes

| Code | Status | Description |
|------|--------|-------------|
| 200 | Success | Request successful |
| 201 | Created | Resource created successfully |
| 400 | Bad Request | Invalid request parameters |
| 401 | Unauthorized | Authentication required |
| 404 | Not Found | Resource not found |
| 422 | Validation Error | Form validation failed |
| 429 | Too Many Requests | Rate limit exceeded |
| 500 | Server Error | Internal server error |

---

## 🔐 Security Features

- **SQL Injection Protection**: All queries use prepared statements
- **XSS Prevention**: Input sanitization and output encoding
- **File Upload Security**: Type validation and size limits
- **Rate Limiting**: Contact form submission limits
- **CORS Headers**: Configured for frontend integration
- **Input Validation**: Server-side validation for all inputs

---

## 🛠️ Development Tools

### API Testing Page
```http
GET /test_api.html
```
Interactive testing interface for all endpoints.

### Postman Collection
Import the following endpoints into Postman for testing:

**Base URL**: `https://mwealegendfc.com/api`

**Test Endpoints**:
- `GET /` - API Status
- `GET /matches.php?next=1` - Next Match
- `GET /news.php?latest=1&limit=3` - Latest News
- `GET /leadership.php?category=club_leadership` - Leadership
- `GET /gallery.php?category=match&limit=5` - Gallery
- `POST /contact.php` - Contact Form

---

## 📞 Support

For API support:
- **Test Page**: `https://mwealegendfc.com/test_api.html`
- **API Status**: `https://mwealegendfc.com/api/`
- **Documentation**: This document

### Troubleshooting
1. Check API status endpoint first
2. Verify database connection
3. Check browser console for errors
4. Use test page for debugging
5. Review error logs in Hostinger panel

---

*Last Updated: January 13, 2025*

