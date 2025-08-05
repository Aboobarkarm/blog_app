# 📘 Software Requirements Specification (SRS)
---



## 2. Overall Description

### 2.1 Product Perspective
Writewise is a standalone CRUD web application. No external integration beyond frontend assets and JS scripts.

### 2.2 User Classes
- **Visitor**: Can view posts
- **Registered User**: Can create, edit, and delete their posts
- **Admin** (future): May be added for moderation

### 2.3 Operating Environment
- Server: Apache/Nginx with PHP 7.4+
- Database: MySQL 5.7+
- Client: Any modern browser (Chrome, Firefox, Safari, Edge)

---

## 3. Functional Requirements

### 3.1 Authentication
- Users can register with name, email, and password
- Secure login with sessions
- Passwords hashed with `password_hash()`
- Logout to destroy session

### 3.2 Blog Management (CRUD)
- **Create**: Title, body, optional image upload
- **Read**: Public viewing of blog posts
- **Update**: Authenticated user can update own posts
- **Delete**: JavaScript confirmation before post deletion

### 3.3 Dashboard
- Displays user’s personal posts
- Buttons for Create, Edit, Delete
- Flash messages shown after actions
- Flash messages fade after 3–5 seconds (via JS)

---

## 4. Non-Functional Requirements

### 4.1 Performance
- Page load < 2 seconds on average connection
- Minimal use of JavaScript for performance

### 4.2 Security
- Prepared statements with PDO
- Server-side validation of forms
- Image file validation (type, size)
- Session-based access control

### 4.3 Maintainability
- Flat file structure (no MVC)
- Clearly named functions and files
- PHP separated from presentation via includes

---

## 5. UI & UX Design Summary

- Mobile-first responsive layout
- Black background theme (`#000000`)
- Light text colors and high contrast
- Sky blue (`#00bfff`) CTA buttons and links
- Flash messages (success/error)
- Confirmation prompt before deletions

---

## 6. Database Schema Overview

### Users Table
| Column     | Type         | Description            |
|------------|--------------|------------------------|
| id         | INT, PK      | Auto-increment ID      |
| name       | VARCHAR(100) | Full name              |
| email      | VARCHAR(255) | Unique email           |
| password   | VARCHAR(255) | Hashed password        |
| created_at | TIMESTAMP    | Default current time   |

### Posts Table
| Column     | Type         | Description            |
|------------|--------------|------------------------|
| id         | INT, PK      | Auto-increment ID      |
| user_id    | INT, FK      | Linked to `users.id`   |
| title      | VARCHAR(255) | Blog post title        |
| body       | TEXT         | Blog post content      |
| image      | VARCHAR(255) | Optional image path    |
| created_at | TIMESTAMP    | Time of creation       |

---

## 7. External Interfaces

### 7.1 Frontend
- HTML/CSS (with optional Bootstrap)
- Vanilla JS for:
  - `confirm()` on delete
  - Auto-hide flash messages

### 7.2 Backend
- PHP using PDO
- No frameworks used
- Flat structure with includes

---

## 8. Future Considerations

- Add rich text editor (e.g., TinyMCE)
- Admin dashboard for content moderation
- REST API for external integration

---

## 9. Appendix

### Example JS Snippet for Delete
```html
<a href="delete_post.php?id=5" onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>

writewise/
│
├── public/               # Publicly accessible files
│   ├── index.php         # Homepage
│   ├── post.php          # Full post page
│   ├── login.php         # Login form
│   ├── register.php      # Register form
│   ├── dashboard.php     # User dashboard
│   ├── create.php        # Create post form
│   ├── edit.php          # Edit post form
│   ├── delete.php        # Delete post logic
│   └── assets/
│       ├── style.css     # Custom CSS
│       └── script.js     # JavaScript (flash fade, confirm delete)
│
├── includes/             # Reusable PHP includes
│   ├── header.php
│   ├── footer.php
│   ├── nav.php
│   └── flash.php
│
├── config/               
│   └── db.php            # PDO connection
│
├── uploads/              # Uploaded images
│
└── README.md             # Project documentation

