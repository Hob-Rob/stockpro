# 📦 StockPro – Change Log / Development History

## 🔹 Project Overview

StockPro is an inventory and sales management system built using PHP, MySQL, HTML, CSS, and JavaScript. The system has been fully refactored and upgraded from its original version into a modern, feature-rich application.

---

# 🚀 Major Improvements

## 1. 🔄 Full System Refactor

* Rebuilt the entire `index.php` structure
* Introduced clean routing using `?page=`
* Separated logic into functions for better readability
* Improved maintainability and scalability

---

## 2. 🎨 UI Modernisation

* Integrated Bootstrap for responsive design
* Replaced raw HTML with styled components:

  * Cards
  * Navbar
  * Buttons
* Improved layout consistency across pages
* Fixed image stretching using `object-fit: contain`

---

## 3. 🔐 Authentication System Improvements

* Implemented session-based login system
* Added login/logout functionality
* Fixed session persistence issues
* Added role-based access (`admin` vs `user`)

---

## 4. 🧑‍💼 Admin Panel

* Created admin-only dashboard
* Added product management:

  * Add product
  * Edit product
  * Delete product
* Restricted access based on user role

---

## 5. 📦 Product System Enhancements

* Display products in a responsive grid layout
* Added product images with proper scaling
* Improved product card design
* Fixed rendering bugs and crashes

---

## 6. 🛒 Cart & Checkout System

* Implemented session-based cart system
* Added quantity handling
* Created checkout functionality:

  * Calculates total price
  * Reduces stock levels
  * Stores order in database
* Fixed POST/GET routing issues during checkout

---

## 7. 🧾 Order System (Major Upgrade)

### Before:

* Orders only stored total value

### After:

* Introduced `order_items` table
* Orders now store:

  * Product ID
  * Quantity
  * Price at purchase time

---

## 8. 📄 Order History

* Created order history page
* Added:

  * Order ID
  * Total
  * Date
* Implemented user-specific filtering
* Added admin view (see all orders)
* Fixed SQL query issues and variable scope bugs

---

## 9. 🔎 Order Details Page

* Added clickable order IDs
* Created detailed order view
* Displays:

  * Order info
  * Full item breakdown
* Implemented access control:

  * Users can only view their own orders
  * Admin can view all orders

---

## 10. 📊 Analytics Dashboard

* Added dashboard with:

  * Total revenue
  * Total orders
  * Low stock alerts
* Integrated Chart.js for sales graphs
* Fixed chart rendering issues across pages

---

## 11. 🏆 Advanced Analytics

* Added top-performing products
* Fixed calculation logic:

  * Corrected from quantity → revenue-based
* Implemented:

  * Revenue per product
  * Aggregated sales data

---

# 🐛 Bug Fixes

## 🔧 Backend Fixes

* Fixed MySQL connection errors
* Fixed “Access denied for user” issues
* Fixed undefined variables (`$products`, `$dates`, `$totals`, `$o`)
* Fixed SQL syntax errors caused by null variables
* Fixed incorrect query string handling

---

## 🔧 Frontend Fixes

* Fixed broken table layouts in order history
* Fixed image stretching issues
* Fixed missing UI elements (checkout button, login button)

---

## 🔧 Logic Fixes

* Fixed checkout redirect bug (POST losing page state)
* Fixed session issues causing forced login redirects
* Fixed incorrect role-based rendering
* Fixed analytics showing incorrect values (£0.00)

---

## 🔧 Structural Fixes

* Fixed PHP `endif` mismatch errors
* Fixed loop placement issues (`$o` undefined)
* Fixed improper mixing of HTML table rows

---

# 🔐 Security Improvements

* Added session validation checks
* Implemented role-based access control (RBAC)
* Prevented unauthorized order access
* Introduced prepared statements for safer queries

---

# 💡 Key Features Now Implemented

* User authentication system
* Admin management panel
* Product inventory system
* Shopping cart + checkout
* Order tracking system
* Order item breakdown
* Sales analytics dashboard
* Role-based access control
* Responsive modern UI

---

# 🚀 Future Improvements (Optional)

* Product search & filtering
* Category-based analytics
* PDF invoice export
* Docker deployment (DevOps)
* API integration
* Notifications system

---

# 🧠 Summary

The StockPro project has evolved from a basic inventory system into a fully functional:

👉 Inventory + E-commerce + Analytics platform

This includes real-world features such as:

* Structured database design
* Role-based access
* Data visualisation
* Transaction tracking

---

# ✅ Status: COMPLETE (CORE SYSTEM)

The application is now stable, functional, and suitable for:

* Academic submission
* Portfolio demonstration
* Further extension
