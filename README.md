# 📦 StockPro

## 🧾 Overview

StockPro is a full-stack inventory and sales management system built with PHP and MySQL.
It allows users to browse products, place orders, and view purchase history, while administrators can manage inventory and access advanced analytics.

---

## 🚀 Features

### 🔐 Authentication & Roles

* User login/logout system
* Role-based access control (Admin & User)
* Secure session handling

---

### 📦 Product Management

* View products in a responsive grid
* Add, edit, and delete products (Admin only)
* Product images with proper scaling

---

### 🛒 Cart & Checkout

* Add products to cart
* Session-based cart system
* Checkout functionality:

  * Calculates totals
  * Reduces stock
  * Creates orders

---

### 🧾 Orders System

* Order history page
* Order details page
* Stores full order breakdown using `order_items`
* Admin can view all orders, users see only their own

---

### 📊 Analytics Dashboard

* Daily sales tracking
* Sales chart (Chart.js)
* Total revenue and order count
* Top-performing products

---

### 🔎 Search & Filter

* Search products by name
* Filter by category
* Combined filtering support

---

### 📄 Invoice System

* Generate PDF invoices using FPDF
* Professional invoice layout
* Secure access (users can only view their own invoices)

---

## 🛠️ Tech Stack

* **Backend:** PHP
* **Database:** MySQL
* **Frontend:** HTML, CSS, Bootstrap
* **Charts:** Chart.js
* **PDF Generation:** FPDF

---

## 📂 Project Structure

```
StockPro/
│── index.php
│── login.php
│── logout.php
│── admin.php
│── edit_product.php
│── invoice.php
│── fpdf/
│── uploads/
```

---

## ⚙️ Installation

### 1. Clone the repository

```bash
<<<<<<< HEAD
git clone https://github.com/yourusername/stockpro.git
=======
git clone https://github.com/Hob-Rob/stockpro.git
>>>>>>> a0a2ad6 (Major refactor: modular structure, admin panel, stock fixes, image upload, analytics improvements)
cd stockpro
```

---

### 2. Set up database

* Create a MySQL database named:

```text
stockpro
```

* Import your tables:

  * users
  * products
  * orders
  * order_items

---

### 3. Configure database connection

Update credentials in your PHP files:

```php
$conn = new mysqli("127.0.0.1", "root", "root", "stockpro");
```

---

### 4. Run the project

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000
```

---

## 🔐 Default Roles

| Role  | Access                                        |
| ----- | --------------------------------------------- |
| Admin | Full access (products, analytics, all orders) |
| User  | Browse, cart, own orders                      |

---

## 📊 Database Structure (Simplified)

### users

* id
* email
* password
* role

### products

* id
* name
* category
* price
* stock
* image

### orders

* id
* user_id
* total
* created_at

### order_items

* id
* order_id
* product_id
* quantity
* price

---

## 🐛 Known Issues

* No pagination on product list
* Basic styling (can be enhanced further)
* No API layer (monolithic PHP structure)

---

## 🚀 Future Improvements

* Product pagination
* Advanced analytics (category breakdown)
* Docker deployment
* API integration
* Notifications system
* Dark mode

---

## 💼 Author

Developed as part of a full-stack learning project.

---

## 📜 License

This project is for educational purposes
