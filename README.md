# 🛍️ Lao Shop - ລະບົບ E-Commerce ຄົບວົງຈອນ

ລະບົບຮ້ານຄ້າອອນລາຍ Full-featured ຮອງຮັບ Multi-vendor, ພາສາລາວ, ໃຊ້ຟອນ **Noto Sans Lao Looped** ແລະ ໄອຄອນຈາກ **Font Awesome**.

---

## 📋 ຄຸນສົມບັດຫຼັກ

### 👥 ບົດບາດຜູ້ໃຊ້ (User Roles)
- **Admin** — ຄວບຄຸມທັງລະບົບ, ຈັດການສິດ, ອະນຸມັດຮ້ານ, ເບິ່ງລາຍງານ
- **Vendor (ຜູ້ຂາຍ)** — ຈັດການສິນຄ້າ ແລະ ອໍເດີຂອງຕົນເອງ
- **Customer (ລູກຄ້າ)** — ຊື້ສິນຄ້າ, ຕິດຕາມອໍເດີ, ຂຽນ Review

### 🎯 ຟັງຊັນຫຼັກ
- ✅ ສະໝັກ/Login (ຮອງຮັບ Google, Facebook ໂດຍຕັ້ງ OAuth ໃນ config)
- ✅ Product Catalog + ຄົ້ນຫາ + ກັ່ນຕອງ (ໝວດ, ລາຄາ, ຮຽງ)
- ✅ ຕູ້ສິນຄ້າ (Cart) + Checkout
- ✅ Payment Gateway (COD, ໂອນ, BCEL One, Credit Card - stub)
- ✅ Shipping (ມາດຕະຖານ / ດ່ວນ)
- ✅ Order Tracking (ຕິດຕາມສະຖານະ real-time)
- ✅ Review ແລະ Rating
- ✅ Admin Dashboard + Analytics (Chart.js)
- ✅ **ຈັດການສິດ (Roles & Permissions)** — Admin ສາມາດກຳນົດວ່າ User ໃດເຫັນເມນູໃດ
- ✅ Responsive Design — ໃຊ້ໄດ້ທັງໂທລະສັບ ແລະ ຄອມ

### 🔒 Security
- CSRF Token ໃນທຸກ Form
- Password Hashing (bcrypt via `password_hash()`)
- Prepared Statements (ປ້ອງກັນ SQL Injection)
- Session Security (HttpOnly, SameSite)
- XSS Protection (ໃຊ້ `htmlspecialchars` ໃນທຸກ output)
- Security Headers ໃນ `.htaccess`
- File Upload Validation (ຈຳກັດປະເພດ ແລະ ຂະໜາດ)

### ⚡ Performance
- GZIP Compression
- Browser Caching
- CDN Font Awesome & Google Fonts
- Query Indexes ໃນ Database

---

## 🚀 ວິທີຕິດຕັ້ງ

### 1. ຄວາມຕ້ອງການ
- PHP 8.0 ຂຶ້ນໄປ
- MySQL 5.7+ ຫຼື MariaDB 10.3+
- Web Server (Apache / Nginx)
- Extension: `pdo_mysql`, `mbstring`, `fileinfo`

### 2. ຕິດຕັ້ງ
```bash
# 1. ແຕກ zip ໄປໃສ່ folder ຂອງ web server (ຕົວຢ່າງ XAMPP htdocs)
# 2. ສ້າງຖານຂໍ້ມູນ ແລະ import
mysql -u root -p < database.sql
```

### 3. ຕັ້ງຄ່າ
ແກ້ໄຂ `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_lao');
define('DB_USER', 'root');
define('DB_PASS', 'ລະຫັດ_MySQL_ຂອງທ່ານ');
```

(ທາງເລືອກ) Social Login — ແກ້ໄຂ `config/config.php`:
```php
define('GOOGLE_CLIENT_ID', 'your-google-client-id');
define('GOOGLE_CLIENT_SECRET', 'your-secret');
```

### 4. ໃຊ້ງານ
ເປີດເບົາເຊີໄປທີ່:
```
http://localhost/ecommerce/
```

---

## 🔑 ບັນຊີເລີ່ມຕົ້ນ (Demo Accounts)

| Role     | Email               | Password  |
|----------|---------------------|-----------|
| Admin    | admin@shop.la       | admin123  |
| Vendor   | vendor@shop.la      | admin123  |
| Customer | customer@shop.la    | admin123  |

---

## 📁 ໂຄງສ້າງໂປຣເຈກ

```
ecommerce/
├── config/           # ຕັ້ງຄ່າ Database ແລະ App
├── includes/         # ຟັງຊັນ, Header, Sidebar, Auth
├── assets/           # CSS, JS, ຮູບອັບໂຫຼດ
├── admin/            # ໜ້າ Admin Panel (10+ ໜ້າ)
├── vendor_panel/     # ໜ້າ Vendor Panel
├── customer/         # ໜ້າຂອງລູກຄ້າ
├── public/           # ໜ້າສາທາລະນະ (Home, Product, Cart, Checkout)
├── auth/             # Login, Register, Logout, Social
├── api/              # API endpoint (cart)
├── database.sql      # SQL schema + seed data
├── .htaccess         # Security & performance
└── index.php         # Entry point
```

---

## 🎨 Technology Stack

| Layer     | Technology                              | ເຫດຜົນ                                    |
|-----------|-----------------------------------------|-------------------------------------------|
| Frontend  | HTML5, CSS3, Vanilla JS                 | ໂຫຼດໄວ, ບໍ່ຕ້ອງ build                     |
| Font      | Noto Sans Lao Looped (Google Fonts)     | ຮອງຮັບພາສາລາວດີສຸດ                       |
| Icons     | Font Awesome 6                          | ໄອຄອນຄົບຖ້ວນ                              |
| Charts    | Chart.js                                | ກຣາຟງ່າຍ, ຟຣີ                             |
| Backend   | PHP 8+ (native, ບໍ່ໃຊ້ framework)       | Deploy ໄດ້ທຸກ hosting                     |
| Database  | MySQL 5.7+                              | ຄົນລາວຄຸ້ນເຄີຍ, hosting ຮອງຮັບທົ່ວໄປ    |
| Security  | PDO + Prepared Statements, CSRF, bcrypt | ປ້ອງກັນ SQLi, CSRF, ຮັກສາລະຫັດປອດໄພ    |

**ເປັນຫຍັງເລືອກ Stack ນີ້?**
- ✅ **Scalable**: PHP + MySQL ຮັນໃນ shared hosting ຈົນຮອດ Kubernetes ໄດ້
- ✅ **ປອດໄພ**: ໃຊ້ PDO Prepared Statements + CSRF token
- ✅ **ງ່າຍໃນການ Deploy**: Shared hosting ທົ່ວໆ ໄປຮັນໄດ້ເລີຍ

**ຖ້າຕ້ອງການຂະຫຍາຍໃນອະນາຄົດ**:
- Frontend: ຍ້າຍ ໄປ React / Vue + REST API
- Backend: ຍ້າຍ ໄປ Laravel (framework PHP ທີ່ດີສຸດ) ຫຼື Node.js
- Cache: ເພີ່ມ Redis / Memcached
- CDN: ໃຊ້ Cloudflare
- Search: ໃຊ້ Elasticsearch / MeiliSearch

---

## 🛡️ ຄຳແນະນຳດ້ານຄວາມປອດໄພເພີ່ມເຕີມ

1. **ໃຊ້ HTTPS ຕະຫຼອດ** (Let's Encrypt ຟຣີ)
2. **ຫ້າມ commit `config/database.php` ເຂົ້າ Git** — ໃສ່ `.env` ແທນ
3. **Backup ຖານຂໍ້ມູນອັດຕະໂນມັດ** (mysqldump + cron)
4. **ຕິດຕັ້ງ Firewall / Fail2ban** ໃນ server
5. **Rate Limiting**: ຈຳກັດ login attempts (5 ຄັ້ງ / 15 ນາທີ)
6. **ອັບເດດ PHP ແລະ MySQL ຕະຫຼອດ**
7. **ໃນ Production**: `display_errors = Off` ໃນ php.ini
8. **Payment Integration**: ຢ່າເກັບເລກບັດເຄຣດິດ ໃນ database — ໃຊ້ Stripe / BCEL Gateway ໂດຍກົງ

---

## 📞 ການພັດທະນາຕໍ່

ຟັງຊັນທີ່ສາມາດເພີ່ມໄດ້:
- 🔔 ແຈ້ງເຕືອນ (Email / SMS ຜ່ານ Twilio)
- 💬 Chat ລະຫວ່າງລູກຄ້າ - ຮ້ານ
- 🎁 ລະບົບ Coupon / Voucher
- ⭐ Wishlist
- 🌐 Multi-language (ລາວ / ອັງກິດ / ໄທ)
- 📦 Multi-currency
- 🚚 API ຂອງບໍລິສັດຂົນສົ່ງ (ANOUSITH, Kerry Express)

---

## 📝 License

MIT License — ໃຊ້ຟຣີສຳລັບໂປຣເຈກສ່ວນຕົວ ແລະ ການຄ້າ

**Made with ❤️ for Lao developers**
