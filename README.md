# Laravel Multi-Vendor Checkout System

## System Requirements
To run this project, ensure your system meets the following requirements:
- **PHP**: Version 8.0 or higher
- **Composer**: Latest version
- **Database**: MySQL 5.7 or higher
- **Web Server**: Apache/Nginx
- **Node.js**: Version 14 or higher (for frontend assets)
- **Laravel**: Version 10.x
- **Razorpay API Key**: Required for payment integration

---

## Setup Instructions

### 1. Clone the Repository
```bash
git clone https://github.com/your-repo/multi-vendor-checkout.git
cd multi-vendor-checkout
```

### 2. Install Dependencies
Install PHP dependencies using Composer:
```bash
composer install
```

Install JavaScript dependencies using npm:
```bash
npm install
```

### 3. Configure Environment
Copy the `.env.example` file to `.env`:
```bash
cp .env.example .env
```

Update the `.env` file with your database credentials and Razorpay API keys:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multi_vendor
DB_USERNAME=root
DB_PASSWORD=your_password

RAZORPAY_KEY=your_razorpay_key
RAZORPAY_SECRET=your_razorpay_secret
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Run Migrations and Seeders
Run database migrations:
```bash
php artisan migrate
```

Seed the database with initial data:
```bash
php artisan db:seed
```

### 6. Build Frontend Assets
Compile the frontend assets:
```bash
npm run dev
```

### 7. Start the Development Server
```bash
php artisan serve
```

The application will be available at [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## User Roles and Credentials

### 1. Admin
- **Email**: admin@example.com
- **Password**: password

### 2. Vendor
- **Email**: vendor@example.com
- **Password**: password

### 3. Customer
- **Email**: customer@example.com
- **Password**: password

---

## Application URLs

### Public Pages
- **Homepage**: [http://127.0.0.1:8000](http://127.0.0.1:8000)
- **Products**: [http://127.0.0.1:8000/products](http://127.0.0.1:8000/products)
- **Cart**: [http://127.0.0.1:8000/cart](http://127.0.0.1:8000/cart)

### Customer Pages
- **Checkout**: [http://127.0.0.1:8000/cart/checkout](http://127.0.0.1:8000/cart/checkout)
- **Order History**: [http://127.0.0.1:8000/order](http://127.0.0.1:8000/order)

### Vendor Pages
- **Vendor Dashboard**: [http://127.0.0.1:8000/vendor/products](http://127.0.0.1:8000/vendor/products)
- **Add Product**: [http://127.0.0.1:8000/vendor/products/create](http://127.0.0.1:8000/vendor/products/create)

### Admin Pages
- **Admin Dashboard**: [http://127.0.0.1:8000/admin/orders](http://127.0.0.1:8000/admin/orders)
- **Manage Orders**: [http://127.0.0.1:8000/admin/orders/{order_id}](http://127.0.0.1:8000/admin/orders/{order_id})

---

## Features

### 1. Multi-Vendor Support
Vendors can manage their products, and customers can purchase products from multiple vendors.

### 2. Razorpay Payment Integration
Secure payment processing using Razorpay.

### 3. Role-Based Access Control
Different dashboards and permissions for Admin, Vendor, and Customer roles.

### 4. Inventory Management
Automatic stock updates after successful payments.

### 5. Order Management
Customers can view their order history, and admins can manage all orders.

---

## Troubleshooting

### Common Issues
1. **Database Connection Error**:
   - Ensure your `.env` file has the correct database credentials.
   - Verify that the MySQL server is running.

2. **Razorpay Payment Issues**:
   - Ensure your Razorpay API keys are correct.
   - Check the Razorpay dashboard for any errors.

3. **Frontend Not Loading**:
   - Run `npm run dev` to compile the frontend assets.

---

## License
This project is licensed under the MIT License.
