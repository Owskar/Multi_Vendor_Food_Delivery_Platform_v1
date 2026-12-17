# 🍔 Multi-Vendor Food Delivery System

A comprehensive web-based platform that enables customers to order food from multiple restaurants, restaurant owners to manage their menus and orders, and admins to oversee platform operations efficiently. Built with MVC architecture for optimal scalability and maintainability.

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange.svg)

---

## 📋 Table of Contents

- [Features](#-features)
- [Technologies Used](#-technologies-used)
- [System Architecture](#-system-architecture)
- [Screenshots](#-screenshots)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [Future Enhancements](#-future-enhancements)
- [Contributing](#-contributing)
- [License](#-license)
- [Contact](#-contact)

---

## ✨ Features

### 👥 Customer Panel
- Browse menus from multiple restaurants
- Add items to cart with real-time updates
- Multiple payment options:
  - Cash on Delivery
  - Credit/Debit Card
  - UPI
  - Net Banking
- Order confirmation with email notifications
- Order history and tracking
- Responsive and intuitive user interface

### 🏪 Restaurant Owner Dashboard
- Complete menu management:
  - Add new menu items
  - Update existing items
  - Delete items
- View incoming orders with full details
- Track order status (Pending/Completed)
- Sales analytics and reporting
- Fully responsive design

### 👨‍💼 Admin Dashboard
- Comprehensive platform overview:
  - Total users
  - Total restaurants
  - Total orders
  - Revenue tracking
- User management (Add, Edit, Delete)
- Restaurant management (Add, Edit, Delete)
- Centralized control panel
- Platform-wide analytics

---

## 🛠 Technologies Used

| Technology | Purpose |
|------------|---------|
| **HTML5** | Structure and markup |
| **CSS3** | Styling and animations |
| **Bootstrap 5** | Responsive design framework |
| **JavaScript** | Client-side interactivity |
| **PHP 7.4+** | Server-side logic (MVC architecture) |
| **MySQL** | Database management |
| **Composer** | Dependency management |
| **PHPMailer** | Email notifications |




## 📸 Screenshots

### Landing Page
![Landing Page 1](https://github.com/user-attachments/assets/154fa421-cc61-4afa-a7b9-59ce8c41850b)
*Modern and attractive landing page showcasing available restaurants*

![Landing Page 2](https://github.com/user-attachments/assets/f6f6b6b6-f60e-49e8-a9cf-6021d89555ca)
*Featured dishes and restaurant highlights*

### Authentication

#### Login Page
![Login Page](https://github.com/user-attachments/assets/3b685a2a-ba82-472f-93a6-ce5e6871dde4)
*Secure login interface for all user types*

#### Sign Up Page
![Sign Up Page](https://github.com/user-attachments/assets/519dc5ba-5cd3-4892-bc8e-bccfe317e34e)
*Easy registration process*

### Customer Panel

#### Menu Browsing
![Customer Panel](https://github.com/user-attachments/assets/9df49837-4dcf-494b-9640-6dabd0806eee)
*Browse and select items from restaurant menus*

#### Order History
![Customer Orders](https://github.com/user-attachments/assets/b0609040-ce57-4310-9eb9-466dc6e05401)
*Track all past and current orders*

#### Shopping Cart
![Customer Cart](https://github.com/user-attachments/assets/e38dd94b-988b-47f1-afd6-07daa8e33854)
*Review items before checkout*

### Restaurant Owner Dashboard
![Restaurant Dashboard](https://github.com/user-attachments/assets/ea0ec17b-8972-437a-8b44-1d18cd10815a)
*Manage menu items and view incoming orders*

### Admin Dashboard
![Admin Dashboard](https://github.com/user-attachments/assets/d3150b7a-3ba1-4013-ba4f-fbd482437363)
*Complete platform management and analytics*

---

## 💻 Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server (XAMPP, WAMP, or LAMP recommended)
- Composer (for dependency management)

### Step-by-Step Installation

1. **Clone the repository**
```bash
   git clone https://github.com/yourusername/food-delivery-system.git
   cd food-delivery-system
```

2. **Install dependencies**
```bash
   composer install
```

3. **Create database**
```sql
   CREATE DATABASE food_delivery;
```

4. **Import database schema**
```bash
   mysql -u root -p food_delivery < database/schema.sql
```

5. **Configure environment**
   - Copy `config/config.example.php` to `config/config.php`
   - Update database credentials (see [Configuration](#-configuration))

6. **Start local server**
   - If using XAMPP:
     - Place project in `htdocs` folder
     - Start Apache and MySQL services
     - Navigate to `http://localhost/food-delivery-system/public/`

---

## ⚙ Configuration

**Database:** edit the connection settings at the top of `app/config/config.php`:

```php
$host = "localhost";
$user = "root";
$pass = "";               // your MySQL password
$db   = "food_delivery";
$base_url = "http://localhost/Food_Delivery/";
```

**Email (password reset and order confirmations):** copy the example file and add a Gmail address with an [app password](https://myaccount.google.com/apppasswords):

```bash
cp app/config/mail.example.php app/config/mail.php
```

```php
return [
    'username' => 'your-address@gmail.com',
    'password' => 'your-16-character-app-password',
];
```

`app/config/mail.php` is ignored by git. You can also set `MAIL_USERNAME` and `MAIL_PASSWORD` as environment variables instead.

---

## 🚀 Usage

### Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@fooddelivery.com | admin123 |
| Restaurant Owner | owner@restaurant.com | owner123 |
| Customer | customer@example.com | customer123 |

**⚠️ Important:** Change default passwords after first login!

### Accessing Different Panels

- **Customer Panel:** Register as a new customer or use demo credentials
- **Restaurant Dashboard:** Login with restaurant owner credentials
- **Admin Panel:** Login with admin credentials

---

## 🔮 Future Enhancements

- [ ] Integration with multiple payment gateways (Razorpay, Stripe, PayPal)
- [ ] Real-time order tracking with GPS
- [ ] Push notifications for order updates
- [ ] Delivery partner module
- [ ] Rating and review system
- [ ] Advanced analytics and reporting
- [ ] Mobile application (React Native/Flutter)
- [ ] Multi-language support
- [ ] Loyalty and rewards program
- [ ] Restaurant delivery assessment module

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
```
MIT License

Copyright (c) 2025 Your Name

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 📧 Contact

**Your Name**
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com
- LinkedIn: [Your Profile](https://linkedin.com/in/yourprofile)

**Project Link:** [https://github.com/yourusername/food-delivery-system](https://github.com/yourusername/food-delivery-system)

---

## 🙏 Acknowledgments

- Bootstrap team for the amazing CSS framework
- PHPMailer contributors
- All open-source contributors who made this project possible

---

<div align="center">
  Made with ❤️ by Your Name
  
  ⭐ Star this repository if you find it helpful!
</div>