## 📚 Cycora

**Cycora** is a PHP/MySQL study productivity application designed to help students organize their academic workload and maintain consistent study habits.

The application combines **task management, subject organization, focused study sessions, study history, and a rewards system** into one platform.

### Features

* 🔐 **User Authentication** — Secure registration and login functionality
* 📝 **Task Management** — Create and manage study-related tasks
* 📚 **Subject Management** — Organize tasks according to subjects
* ⏱️ **Focus Timer** — Dedicated timer for focused study sessions
* 📊 **Study History** — Keep track of previous study activity
* 🏆 **Rewards System** — Encourages productivity through rewards
* 🗄️ **MySQL Database** — Persistent storage for users, subjects, tasks, sessions, and other application data

Tech Stack

* **PHP** — Backend and server-side logic
* **MySQL** — Database management
* **HTML** — Application structure
* **CSS** — Styling and responsive interface
* **JavaScript** — Client-side interactions and timer functionality

### Database Setup

The project includes an SQL database dump for setting up the application's database.

> **Important:** The SQL dump is named for the database `cycora`, while the current PHP configuration uses `s24105516_cycora`.

Before running the application, make sure the database name in `database.php` matches the name of the database you imported.

For example:

```
$database = "s24105516_cycora";
```

If you import the SQL dump as `cycora`, either rename the database or update the configuration in `database.php` accordingly.

### Project Structure

```
Cycora/
├── assets/
├── css/
├── js/
├── includes/
├── database/
├── pages/
├── database.php
├── index.php
└── ...
```

### Purpose

Cycora was developed as a study productivity solution that brings common academic productivity tools into a single application. It demonstrates practical experience with **PHP backend development, MySQL database integration, authentication, CRUD operations, session management, and interactive frontend functionality**.
