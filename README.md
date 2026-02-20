# JCBelle Bakery - Complete Integrated System

## 🎀 Beautiful Light Pink Theme with PHP & MySQL + User Authentication

## 📋 Requirements
- XAMPP (Apache + MySQL + PHP)
- Web Browser

## 🚀 Installation Steps

### 1. Setup XAMPP
1. Download and install XAMPP from https://www.apachefriends.org/
2. Start **Apache** and **MySQL** from XAMPP Control Panel

### 2. Create Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click "New" to create a new database
3. Name it: `jcbelle_bakery`
4. Click "Create"
5. Go to the "SQL" tab
6. Copy and paste the contents from `database.sql`
7. Click "Go" to execute

### 3. Install Files
1. Copy all files to: `C:\xampp\htdocs\jcbelle`
   - **landing.php** (Landing Page with Login/Signup)
   - **client-dashboard.php** (Client Dashboard)
   - **admin.php** (Admin Dashboard)
   - **auth.php** (Authentication API)
   - **api-upload.php** (Product API with Image Upload)
   - **config.php** (Database Config)
   - **database.sql** (Database Schema)
   - **jc1.jpg, jc2.jpeg, jc3.jpg, jc4.jpeg** (Images)

2. **IMPORTANT**: Create uploads folder structure:
   ```
   C:\xampp\htdocs\jcbelle\
   ├── uploads/
   │   └── products/
   ```
   - Create folder: `uploads`
   - Inside `uploads`, create folder: `products`
   - Make sure the folder has write permissions

### 4. Configure Database (if needed)
If your MySQL has a password, edit `config.php`:
```php
define('DB_USER', 'root');
define('DB_PASS', 'your_password_here'); // Add your password
```

### 5. Access the Website
- **Landing Page**: http://localhost/jcbelle/landing.php
- **Admin Dashboard**: http://localhost/jcbelle/admin.php
- **Client Dashboard**: http://localhost/jcbelle/client-dashboard.php (requires login)

## ✨ Complete System Features

### 🏠 Landing Page (landing.php)
- 🎨 Beautiful light pink theme
- 🔐 **Login & Signup System**
- 👤 User authentication with sessions
- 📦 Displays all active products from database
- 🖼️ Hero section with bakery images
- ⚡ Real-time product updates from admin

### 👨‍💼 Admin Dashboard (admin.php)
- ✨ **CREATE**: Add new products with form
- 📸 **IMAGE UPLOAD**: Upload actual product images (JPG, PNG, GIF, WEBP)
- 📖 **READ**: View all active products
- ✏️ **UPDATE**: Edit existing products (can update image)
- 🗑️ **DELETE**: Archive products (soft delete)
- 📦 **ARCHIVE**: View and restore deleted products
- 🎨 Light pink theme with beautiful background images
- 💫 Smooth animations and transitions
- 🔄 **When admin adds/updates/deletes products, clients see changes instantly!**
- 🖼️ **Images are stored locally** in `uploads/products/` folder

### 👥 Client Dashboard (client-dashboard.php)
- 🔒 **Protected** - Only accessible after login
- 👋 Personalized welcome message
- 📦 **See ALL products added by admin in real-time**
- 🛍️ Beautiful product display cards
- 💳 Product prices, quantities, and descriptions
- 🎨 Elegant light pink design

### 🔐 Authentication System (auth.php)
- ✅ User registration (signup)
- 🔑 Secure login with password hashing
- 🚪 Logout functionality
- 🛡️ Session management
- ⚠️ Email validation (no duplicate accounts)
- 🔐 Password verification

## 🎯 How It Works

### For Clients (Customers):
1. **Sign Up**: Create account on landing page
2. **Login**: Access your account
3. **View Dashboard**: See all products added by admin
4. **Browse Products**: View details, prices, quantities
5. **Real-time Updates**: Automatically see new products when admin adds them

### For Admin:
1. **Go to Admin Dashboard**: http://localhost/jcbelle/admin.php
2. **CREATE Tab**: Add new products
3. **Product appears on**:
   - Landing page (public)
   - Client dashboard (for logged-in users)
4. **UPDATE Tab**: Edit products → Changes reflect everywhere
5. **DELETE Tab**: Archive products → Removed from client view
6. **RESTORE**: Bring back archived products

## 🗄️ Database Tables

### Users Table
- **id**: Unique user ID
- **name**: User's full name
- **email**: Email address (unique)
- **password**: Hashed password
- **created_at**: Registration timestamp

### Products Table
- **id**: Unique product ID
- **name**: Product name
- **price**: Product price (PHP)
- **quantity**: Stock quantity
- **picture**: Image URL
- **description**: Product description
- **archived**: 0 (active) or 1 (deleted)
- **created_at**: Creation timestamp
- **updated_at**: Last update timestamp

## 🔄 Product Flow

```
ADMIN ADDS PRODUCT
        ↓
Saved to Database
        ↓
    ┌───────┴───────┐
    ↓               ↓
Landing Page   Client Dashboard
(Everyone)     (Logged-in users)
```

## 🎨 Color Scheme
- Light Pink: #FFE5E5
- Medium Pink: #FFB6C1
- Dark Pink: #FF91A4
- Accent Pink: #FF6B9D / #c2185b

## 🔧 Troubleshooting

### Images Not Showing / Upload Failed
- **Make sure `uploads/products/` folder exists**
- Check folder has write permissions
- Supported formats: JPG, JPEG, PNG, GIF, WEBP
- Maximum file size depends on PHP settings (default 2MB)

### Cannot Login/Signup
- Check database connection
- Verify `users` table exists
- Check browser console for errors

### Products Not Showing in Client Dashboard
- Make sure user is logged in
- Check products are not archived
- Verify database connection
- Check image paths in database

### Database Connection Error
- Make sure MySQL is running in XAMPP
- Check database name is `jcbelle_bakery`
- Verify credentials in `config.php`

## 🎉 Usage Flow

### 1. **Admin Workflow**
```
1. Open admin.php
2. Go to CREATE tab
3. Fill in product details:
   - Product Name
   - Price (in Peso ₱)
   - Quantity
   - Click "Choose File" and select product image
   - Description
4. Click "Create Product"
5. Image is uploaded to uploads/products/
6. Product is now visible to everyone!
```

### 2. **Client Workflow**
```
1. Open landing.php
2. Click "Sign Up" → Create account
3. Click "Login" → Enter credentials
4. Redirected to landing page (logged in)
5. Click "My Dashboard" → See all products
6. Browse products added by admin
```

### 3. **Product Sync**
```
Admin adds product → Instantly visible on:
- landing.php (public view)
- client-dashboard.php (logged-in users)

Admin updates product → Changes reflect everywhere
Admin deletes product → Moved to archive (not visible to clients)
Admin restores product → Back in client view
```

## 🌟 Key Features

✅ **Complete user authentication system**
✅ **Separate admin and client interfaces**
✅ **Real-time product synchronization**
✅ **Secure password hashing**
✅ **Session management**
✅ **Archive system (soft delete)**
✅ **Beautiful responsive design**
✅ **Light pink theme throughout**
✅ **Image preview in admin**
✅ **Success notifications**

## 💝 Made with Love
JCBelle Bakery - Where every bite is a sweet memory!

**Admin adds it, Clients see it! That's the magic!** ✨
