# Hostel-Management-System/HostelHub
# 🏨 Hostel Management System

A full-stack Hostel Management System built to streamline hostel operations such as room allocation, student management, complaints handling, and administration tasks.

---

## 📌 Features

### 👨‍🎓 Student Module

* Student registration & login
* Room booking & allocation
* View hostel details
* Raise complaints/issues

### 🧑‍💼 Admin Module

* Dashboard with analytics
* Manage students (Add/Edit/Delete)
* Room management
* Complaint management system
* AI-based smart complaint prioritization

### 🤖 AI Features

* Smart complaint categorization
* Priority-based issue resolution suggestions
* Automated responses for common issues

---

## 🛠️ Tech Stack

### Frontend:

* HTML5
* CSS3 (Dark Mode UI)
* JavaScript

### Backend:

* Core PHP (No frameworks)

### Database:

* MySQL

---

## 📂 Project Structure

```
/hostel-management-system
│
├── /admin           # Admin dashboard & controls
├── /student         # Student panel
├── /assets          # CSS, JS, Images
├── /includes        # Database & config files
├── /ai              # AI-based complaint logic
├── index.php        # Entry point
└── README.md        # Project documentation
```

---

## ⚙️ Installation Guide

1. **Clone the repository**

```bash
git clone https://github.com/your-username/hostel-management-system.git
```

2. **Move to project directory**

```bash
cd hostel-management-system
```

3. **Setup Database**

* Create a MySQL database
* Import the provided `.sql` file

4. **Configure Database Connection**

* Open `/includes/config.php`
* Update DB credentials:

```php
$host = "localhost";
$user = "root";
$password = "";
$db = "hostel_db";
```

5. **Run on Local Server**

* Use XAMPP / WAMP / MAMP
* Place project in `htdocs`
* Open in browser:

```
http://localhost/hostel-management-system
```

---

## 🔐 Default Login Credentials

### Admin:

* Email: [admin@example.com](mailto:admin@example.com)
* Password: admin123

### Student:

* Register a new account

---

## 📸 Screenshots 
<img width="1903" height="916" alt="Screenshot 2026-04-26 153903" src="https://github.com/user-attachments/assets/f6fe0daf-5315-4424-8c0d-c802b45ffe6f" />


<img width="1895" height="905" alt="Screenshot 2026-04-26 153949" src="https://github.com/user-attachments/assets/e3dc316a-07b1-467f-98c2-a8b9bb2b2f59" />
#After a user login we provide the functionality

<img width="1912" height="905" alt="Screenshot 2026-04-26 154346" src="https://github.com/user-attachments/assets/435246d6-892f-4960-9094-d4862474801c" />



## 🚀 Future Enhancements

* Mobile app integration
* Payment gateway for hostel fees
* Biometric attendance system
* Advanced AI chatbot for student queries

---

## 🤝 Contributing

Contributions are welcome!

1. Fork the repo
2. Create a new branch
3. Commit changes
4. Push and create a PR

---

## 🙌 Acknowledgements

* Open-source community
* Academic project guidance

---

## 📧 Contact

For queries or collaboration:

* Email: [your-email@example.com](mailto:your-email@example.com)

---

⭐ If you like this project, give it a star on GitHub!
