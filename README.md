# Contact Form System

A full-stack contact form application with admin dashboard, built with PHP, MySQL, and modern web technologies.

## 🚀 Features

- **Public Contact Form** with client-side and server-side validation
- **Admin Dashboard** to view and manage submissions
- **Secure Authentication** system for admin access
- **Responsive Design** works on all devices
- **Real-time Form Validation** with user feedback

## 🛠 Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Security**: Prepared statements, input validation

## 📋 Prerequisites

- PHP 7.4+
- MySQL 5.7+
- Apache/Nginx web server

## ⚡ Installation

1. **Import Database**
   ```sql
   CREATE DATABASE contact_system;
   USE contact_system;
   -- Run the SQL schema from database_setup.sql
   ```

2. **Configure Database**
   ```php
   // Update includes/config.php with your credentials
   $host = 'localhost';
   $username = 'your_username';
   $password = 'your_password';
   $dbname = 'contact_system';
   ```

3. **Set File Permissions**
   ```bash
   chmod 755 includes/
   ```

4. **Access Application**
   - Main Site: `http://localhost/project2-contact-system/`
   - Admin Login: `http://localhost/project2-contact-system/login.php`

## 🔐 Default Admin Credentials

- **Username**: `admin`
- **Password**: `admin123`

*Change these credentials in production*

## 📁 Project Structure

```
project2-contact-system/
├── index.php              # Public contact form
├── admin.php              # Admin dashboard
├── login.php              # Admin login
├── logout.php             # Logout handler
├── includes/
│   ├── config.php         # Database configuration
│   ├── header.php         # Shared header
│   └── footer.php         # Shared footer
├── css/
│   └── style.css          # Stylesheets
└── js/
    └── script.js          # Client-side validation
```

## 🎯 Usage

1. **Public Users**: Submit messages through the contact form
2. **Administrators**: 
   - Login at `/login.php`
   - View all submissions in admin panel
   - Mark messages as read/unread
   - Delete submissions

## 🔧 Configuration

- Modify form fields in `index.php`
- Adjust styling in `css/style.css`
- Update admin credentials in database
- Configure email notifications (optional)

## 📞 Support

For issues or questions, check the code comments or review the validation logic in the form handlers.

---

**Built as Project #2 in Full-Stack Development Learning Path**