# 📌 Business Listing & Rating System

## 🚀 Project Overview

This project is a **Business Listing & Rating System** developed using **Core PHP, MySQL, jQuery, AJAX, and Bootstrap**.
It allows users to manage businesses and submit ratings with real-time updates.

---

## 🛠️ Tech Stack

* **Frontend:** HTML, Bootstrap 5, jQuery
* **Backend:** Core PHP
* **Database:** MySQL
* **Plugin:** jQuery Raty (Star Rating)
* **AJAX:** For real-time updates (no page refresh)

---

## ✨ Features

### 1. Business Listing

* Displays list of businesses in table format
* Columns:

  * ID
  * Business Name
  * Address
  * Phone
  * Email
  * Average Rating (⭐)
  * Actions (Edit/Delete)

---

### 2. CRUD Operations

#### ➜ Add Business

* Uses Bootstrap Modal
* Data submitted via AJAX
* Saves to database
* Table updates instantly (no refresh)

#### ➜ Update Business

* Pre-filled modal form
* AJAX update
* Dynamic UI update

#### ➜ Delete Business

* Confirmation dialog
* AJAX delete
* Row removed instantly

---

### 3. Rating System

#### ⭐ Display

* Average rating shown using **Raty plugin (read-only stars)**

#### ⭐ On Click

* Clicking stars opens rating modal

#### ⭐ Rating Modal Fields

* Name (Required)
* Email / Phone (At least one required)
* Rating (0–5, half stars allowed)

---

### 4. Rating Logic

#### Rule 1:

If **Email OR Phone already exists** for a business:

* Existing rating is **updated**

#### Rule 2:

If **new user**:

* New rating is **inserted**

---

### 5. Real-Time Update (Important)

* Average rating recalculated after submission
* UI updates instantly using AJAX
* No page refresh

---

## 🧠 How It Works

1. User clicks on rating stars
2. Rating modal opens
3. User submits rating
4. System:

   * Checks existing user
   * Inserts or updates rating
5. Average rating calculated using SQL `AVG()`
6. Table refreshes dynamically

---

## 🗂️ Project Structure

```
project/
│
├── index.php
├── db.php
│
├── ajax/
│   ├── add_business.php
│   ├── update_business.php
│   ├── delete_business.php
│   ├── fetch_business.php
│   ├── submit_rating.php
│
├── assets/
│   ├── js/
│       ├── main.js
```

---

## ⚙️ Setup Instructions

### 1. Clone / Download Project

```
git clone <your-repo-link>
```

---

### 2. Move to Server

Place project inside:

```
xampp/htdocs/
```

---

### 3. Create Database

* Open phpMyAdmin
* Create database:

```
business_rating_system
```

---

### 4. Import SQL

Run:

```sql
CREATE TABLE businesses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    business_id INT,
    name VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    rating DECIMAL(2,1),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
);
```

---

### 5. Configure Database

Update `db.php`:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "business_rating_system";
```

---

### 6. Run Project

Open browser:

```
http://localhost/your-project-folder/
```

---

## ✅ Validation

* Business name required
* Email format validated
* Phone must be 10 digits
* Rating required
* Email OR Phone mandatory for rating

---

## 🎯 Key Highlights

* No page refresh (AJAX-based)
* Clean UI using Bootstrap
* Real-time rating updates
* Optimized SQL queries
* Modular code structure

---

## 🧑‍💻 Author

**Om Prakash Sona**

---

## 📌 Conclusion

This project demonstrates:

* CRUD operations using Core PHP
* AJAX-based real-time updates
* Dynamic UI handling
* Database design and logic implementation

---

⭐ Thank you!
