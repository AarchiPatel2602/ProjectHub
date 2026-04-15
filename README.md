# 💻 ProjectHub

**ProjectHub** is a PHP-based collaborative project management platform that allows users to create, manage, and collaborate on projects in real-time. It provides features like file editing, project sharing, collaboration requests, and an integrated code editor — making it a lightweight version of a development collaboration system.

---

## 🚀 Features

### 👤 User System

* User Registration & Login
* Secure Authentication System
* User Dashboard

---

### 📁 Project Management

* Create New Projects
* Rename / Delete Projects
* Open & Manage Project Files
* Set Main File for Projects

---

### 🤝 Collaboration System

* Send Collaboration Requests
* Accept / Reject Requests
* View Collaboration History
* Leave Shared Projects

---

### 📝 File Management

* Create Files
* Edit Files (Live Editor)
* Rename / Delete Files
* Save Files Dynamically (AJAX)
* Download Project as ZIP

---

### ⚡ Advanced Functionalities

* Real-time File Operations (AJAX-based)
* Built-in Code Editor
* File Explorer System
* Project-based File Storage

---

### 📧 Additional Features

* Email functionality using PHPMailer
* Notification-based collaboration system

---

## 🧰 Tech Stack

* **Frontend:** HTML, CSS, JavaScript
* **Backend:** PHP
* **Database:** MySQL
* **Libraries:** PHPMailer
* **Server:** WAMP / XAMPP

---

## 📁 Project Structure

```id="ph1"
ProjectHub/
│
├── assets/                  # CSS, JS, UI files
├── database/                # SQL file
├── projects/                # User project files (ignored in Git)
│
├── index.php                # Landing page
├── dashboard.php            # User dashboard
├── project.php              # Project view
├── editor.php               # File editor
│
├── create_project.php
├── delete_project.php
├── rename_project.php
│
├── create_file_ajax.php
├── save_file_ajax.php
├── delete_file_ajax.php
│
├── collab_requests.php
├── send_collab.php
├── accept_collab.php
├── reject_collab.php
│
├── login.php
├── register.php
├── logout.php
│
├── functions.php
├── config.php (ignored)
│
└── README.md
```

---

## ⚙️ Setup Instructions (Run Locally)

1. Install **WAMP / XAMPP**

2. Place project folder inside:

   ```
   /www (WAMP) OR /htdocs (XAMPP)
   ```

3. Start Apache & MySQL

4. Import database:

   * Open phpMyAdmin
   * Create database (e.g., `projecthub`)
   * Import:

     * `projecthub.sql`

5. Configure database:

   * Create your own `config.php`
   * Add credentials:

     ```php
     mysqli_connect("localhost", "root", "", "projecthub");
     ```

6. Run project:

   ```
   http://localhost/Projecthub/
   ```

---

## 🔐 Security Notes

* Sensitive files (`config.php`, `.env`) are excluded
* Do not upload real credentials
* Uploaded/project files are ignored via `.gitignore`

---

## 📸 Screenshots

<img width="1919" height="924" alt="image" src="https://github.com/user-attachments/assets/2c758d08-1eda-4d53-ae05-e6cbc3f421d5" />

* Dashboard
* Project Editor
* Collaboration Requests
* File Explorer

---

## 📌 Future Enhancements

* Real-time collaboration (WebSockets)
* Version control system (like Git)
* Syntax highlighting in editor
* Role-based permissions
* Cloud deployment

---

## 👨‍💻 Authors

* Ayush Vyas
* Aarchi Patel

---

## ⭐ Support

If you like this project, give it a ⭐ on GitHub!

---
