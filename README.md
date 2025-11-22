# E-Commerce Mini System

A simplified e-commerce system built with Laravel 10, JWT Authentication, and Filament Admin Panel.

## Features

### Backend (API)
- JWT Authentication (Register, Login, Logout, Get Current User)
- Products Management (CRUD operations)
- Orders Management with stock validation
- Cart functionality
- Automatic stock management

### Frontend (Admin Dashboard)
- Filament Admin Panel with beautiful UI
- Dashboard with statistics (Total Products, Total Orders, Total Revenue)
- Products Management (Create, Read, Update, Delete)
- Orders Management (View orders list and details with order items)
- User Authentication (Login/Register)

## Requirements

- PHP >= 8.1
- MySQL >= 5.7
- Composer
- Laravel 10

## Installation & Setup

### 1. Clone the repository

```bash
git clone <repository-url>
cd ecommerce
```

### 2. Install dependencies

```bash
composer install
```

### 3. Install JWT Package

```bash
php artisan jwt:secret
```

This will generate a JWT secret key and add it to your `.env` file.

### 4. Install Filament Admin Panel

Filament is already included in the dependencies. The admin panel will be available at `/admin` after setup.

### 5. Configure Environment

Create a `.env` file from `.env.example` (if it doesn't exist):

```bash
cp .env.example .env
```

Update the following variables in `.env`:

```env
APP_NAME="E-Commerce"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=commerce
DB_USERNAME=root
DB_PASSWORD=your_password

JWT_SECRET=your_jwt_secret_key
JWT_TTL=60
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Create Database

Create a MySQL database named `commerce`:

```sql
CREATE DATABASE commerce;
```

### 8. Run Migrations

```bash
php artisan migrate
```

### 9. Create Admin User

Create an admin user to access the Filament dashboard:

```bash
php artisan make:filament-user
```

Follow the prompts to create your admin user.

### 10. Start the Server

```bash
php artisan serve
```

- **API:** `http://localhost:8000/api`
- **Admin Dashboard:** `http://localhost:8000/admin`

## API Documentation

Base URL: `http://localhost:8000/api`

### Authentication Endpoints

#### 1. Register

**POST** `/api/auth/register`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
        "token_type": "bearer"
    }
}
```

#### 2. Login

**POST** `/api/auth/login`

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
        "token_type": "bearer"
    }
}
```

#### 3. Logout

**POST** `/api/auth/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "message": "Logout successful"
}
```

#### 4. Get Current User

**GET** `/api/auth/me`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        }
    }
}
```

### Products Endpoints

All product endpoints require authentication.

**Headers:**
```
Authorization: Bearer {token}
```

#### 1. Get All Products

**GET** `/api/products`

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Product Name",
            "description": "Product Description",
            "price": "99.99",
            "stock": 10,
            "out_of_stock": false,
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

#### 2. Create Product

**POST** `/api/products`

**Request Body:**
```json
{
    "name": "Product Name",
    "description": "Product Description",
    "price": 99.99,
    "stock": 10
}
```

**Response:**
```json
{
    "success": true,
    "message": "Product created successfully",
    "data": {
        "id": 1,
        "name": "Product Name",
        "description": "Product Description",
        "price": "99.99",
        "stock": 10,
        "out_of_stock": false,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### 3. Update Product

**PUT** `/api/products/{id}`

**Request Body:**
```json
{
    "name": "Updated Product Name",
    "price": 149.99,
    "stock": 5
}
```

**Response:**
```json
{
    "success": true,
    "message": "Product updated successfully",
    "data": {
        "id": 1,
        "name": "Updated Product Name",
        "description": "Product Description",
        "price": "149.99",
        "stock": 5,
        "out_of_stock": false,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

#### 4. Delete Product

**DELETE** `/api/products/{id}`

**Response:**
```json
{
    "success": true,
    "message": "Product deleted successfully"
}
```

### Cart Endpoints

All cart endpoints require authentication.

**Headers:**
```
Authorization: Bearer {token}
```

#### 1. Get Cart

**GET** `/api/cart`

**Response:**
```json
{
    "success": true,
    "data": {
        "items": [
            {
                "id": 1,
                "product_id": 1,
                "product_name": "Product Name",
                "product_price": "99.99",
                "quantity": 2,
                "subtotal": "199.98"
            }
        ],
        "total": "199.98"
    }
}
```

#### 2. Add Product to Cart

**POST** `/api/cart`

**Request Body:**
```json
{
    "product_id": 1,
    "quantity": 2
}
```

**Response:**
```json
{
    "success": true,
    "message": "Product added to cart",
    "data": {
        "id": 1,
        "user_id": 1,
        "product_id": 1,
        "quantity": 2
    }
}
```

#### 3. Update Cart Item

**PUT** `/api/cart/{id}`

**Request Body:**
```json
{
    "quantity": 3
}
```

**Response:**
```json
{
    "success": true,
    "message": "Cart item updated",
    "data": {
        "id": 1,
        "user_id": 1,
        "product_id": 1,
        "quantity": 3
    }
}
```

#### 4. Remove Item from Cart

**DELETE** `/api/cart/{id}`

**Response:**
```json
{
    "success": true,
    "message": "Item removed from cart"
}
```

### Orders Endpoints

All order endpoints require authentication.

**Headers:**
```
Authorization: Bearer {token}
```

#### 1. Create Order

**POST** `/api/orders`

**Request Body:**
```json
{
    "address": "123 Main Street, City, Country",
    "phone": "+1234567890"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Order created successfully",
    "data": {
        "order_number": "ORD-ABC123XYZ",
        "total": "299.97",
        "items_summary": [
            {
                "product_id": 1,
                "product_name": "Product Name",
                "quantity": 2,
                "price": "99.99",
                "subtotal": "199.98"
            },
            {
                "product_id": 2,
                "product_name": "Another Product",
                "quantity": 1,
                "price": "99.99",
                "subtotal": "99.99"
            }
        ],
        "address": "123 Main Street, City, Country",
        "phone": "+1234567890",
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

**Note:** This endpoint:
- Uses products from the user's cart
- Validates stock availability
- Decreases stock after order creation
- Clears the cart after successful order

## Business Rules

### Products

- If `stock = 0`, the product is considered `out_of_stock`
- The `out_of_stock` attribute is automatically calculated

### Orders

- Orders can only be created if the user has items in their cart
- Stock is validated before order creation
- If insufficient stock, the order is rejected with an error message
- Stock is automatically decreased after successful order creation
- Cart is cleared after successful order creation
- Each order gets a unique order number (format: `ORD-{random_string}`)

## Database Schema

### Tables

1. **users** - User accounts
   - id
   - name
   - email
   - password
   - email_verified_at
   - remember_token
   - timestamps

2. **products** - Product catalog
   - id
   - name
   - description
   - price
   - stock
   - timestamps

3. **carts** - Shopping cart items
   - id
   - user_id (foreign key)
   - product_id (foreign key)
   - quantity
   - timestamps
   - unique(user_id, product_id)

4. **orders** - Customer orders
   - id
   - order_number (unique)
   - user_id (foreign key)
   - address
   - phone
   - total
   - timestamps

5. **order_items** - Order line items
   - id
   - order_id (foreign key)
   - product_id (foreign key)
   - quantity
   - price
   - subtotal
   - timestamps

## Database Diagram

```
┌─────────────┐
│    users    │
├─────────────┤
│ id (PK)     │
│ name        │
│ email       │
│ password    │
└──────┬──────┘
       │
       │ 1
       │
       │ N
┌──────┴──────┐      ┌─────────────┐
│   carts     │      │  products   │
├─────────────┤      ├─────────────┤
│ id (PK)     │      │ id (PK)     │
│ user_id (FK)├──────┤ name        │
│ product_id  │ N    │ description │
│ (FK)        │      │ price       │
│ quantity    │      │ stock       │
└─────────────┘      └──────┬──────┘
                            │
                            │ 1
                            │
                            │ N
┌─────────────┐      ┌──────┴──────┐
│   orders    │      │ order_items │
├─────────────┤      ├─────────────┤
│ id (PK)     │      │ id (PK)     │
│ order_number│      │ order_id    │
│ user_id (FK)│      │ (FK)        │
│ address     │      │ product_id  │
│ phone       │      │ (FK)        │
│ total       │      │ quantity    │
└──────┬──────┘      │ price       │
       │             │ subtotal    │
       │ 1           └─────────────┘
       │
       │ N
       │
┌──────┴──────┐
│ order_items │
│ (see above) │
└─────────────┘
```

## Filament Admin Dashboard

The admin dashboard is built with Filament and provides a beautiful, modern interface for managing your e-commerce system.

### Access the Dashboard

1. Navigate to `http://localhost:8000/admin`
2. Login with your admin credentials (created using `php artisan make:filament-user`)

### Dashboard Features

#### Home Dashboard
- **Statistics Overview:**
  - Total Products count
  - Total Orders count
  - Total Revenue from all orders

#### Products Management
- View all products in a table
- Create new products
- Edit existing products
- Delete products
- See stock status (Out of Stock badge for products with 0 stock)
- Search and filter products

#### Orders Management
- View all orders in a table
- View order details including:
  - Order number
  - Customer information
  - Shipping address and phone
  - Order total
  - Complete list of order items with:
    - Product name
    - Quantity
    - Price per item
    - Subtotal
- Edit orders
- Delete orders

### Creating an Admin User

To create an admin user for the Filament dashboard:

```bash
php artisan make:filament-user
```

Follow the prompts to enter:
- Name
- Email
- Password

## Testing the API

You can use tools like Postman, Insomnia, or cURL to test the API endpoints.

### Example: Register and Login

```bash
# Register
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123"
  }'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Example: Create Product (with token)

```bash
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "Laptop",
    "description": "High-performance laptop",
    "price": 999.99,
    "stock": 10
  }'
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
