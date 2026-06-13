# Pheran - Kashmiri Autumn Boutique Storefront

A dynamic PHP + MySQL e-commerce demo project converted from a static storefront template, running locally on XAMPP.

## 🚀 Launch Project
Click the link below to open the application in your browser (Ensure Apache & MySQL are running in XAMPP first):

👉 **[Open Pheran Storefront](http://localhost/Pheran/index.php)**

---

## 📁 Project Structure
The codebase is divided into Frontend (views and styling) and Backend (logic, configuration, and database scripts):

```text
Pheran/
│
├── css/                              # FRONTEND: Styling Assets
│   └── style.css                     # Unified autumn boutique stylesheet (~230 lines)
│
├── backend/                          # BACKEND: Setup, Config, & Process Handlers
│   ├── database.sql                  # Re-runnable SQL schema & product seed script
│   ├── db.php                        # MySQLi connection helper & session start
│   ├── add_to_cart.php               # Handler adding products to session cart
│   ├── update_quantity.php           # Unified quantity updater (+, -, remove)
│   └── place_order.php               # Transactional order processor & stock updater
│
├── index.php                         # FRONTEND: View - Catalog & Hero Drop
├── cart.php                          # FRONTEND: View - Shopping Cart list & totals
├── checkout.php                      # FRONTEND: View - Billing Form (COD Only)
├── order_success.php                 # FRONTEND: View - Receipt confirmation page
├── order_history.php                 # FRONTEND: View - Dashboard showing past orders
└── view_order.php                    # FRONTEND: View - Single order details (using JOINs)
```

---

## 🛠️ How to Setup & Present

### Prerequisites
1. Open **XAMPP Control Panel**.
2. Click **Start** for **Apache** and **MySQL**.

### Database Configuration (Pre-setup completed)
The database has already been configured on your system. If you ever need to reset the data during your college presentation, run the SQL script using PHPMyAdmin or run this command:
```bash
d:\xampp\mysql\bin\mysql.exe -u root -e "source d:/xampp/htdocs/Pheran/backend/database.sql"
```

### Presentation Key Features to Highlight
1. **Dynamic Catalog (`index.php`)**: Catalog fetched from MySQL. Products with low stock ($\le 3$) display a badge showing "Only X left!" and items with $0$ stock show a disabled "Out of Stock" button.
2. **Session Cart (`cart.php`)**: Built entirely using PHP `$_SESSION` arrays without duplicate items. Includes quantity controls that prevent adding more than the available database stock.
3. **Transactional checkout (`backend/place_order.php`)**: Prevents checkout if stock becomes unavailable, inserts orders and line items atomically, decrements inventory stock, and empties the session cart.
4. **Relational Invoicing (`view_order.php`)**: Demonstrates standard database relationship modeling with an inner `JOIN` query connecting `orders`, `order_items`, and `products`.
