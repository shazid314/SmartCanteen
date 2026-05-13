# Smart Canteen - MongoDB Database Setup

## Quick Start

### 1. Make sure MongoDB is running
```bash
# Check MongoDB service status
Get-Service -Name MongoDB

# If not running, start it
net start MongoDB
```

### 2. Run the database initialization script
```bash
php setup/init_database.php
```

This will create all required collections with proper indexes.

## Database Structure

### Collections

#### 1. **students**
```javascript
{
  _id: ObjectId,
  studentId: "S001",
  name: "John Doe",
  password: "hashed_password",
  createdAt: ISODate()
}
```

#### 2. **staffs**
```javascript
{
  _id: ObjectId,
  staffId: "ST001",
  name: "Jane Smith",
  password: "hashed_password",
  createdAt: ISODate()
}
```

#### 3. **menu_items**
```javascript
{
  _id: ObjectId,
  name: "Chicken Biryani",
  description: "Aromatic rice with tender chicken",
  price: 80.00,
  category: "Main Course",
  imageUrl: "/images/menu/biryani.jpg",
  available: true,
  createdAt: ISODate()
}
```

#### 4. **orders**
```javascript
{
  _id: ObjectId,
  orderNumber: "ORD20260114ABC123",
  studentId: ObjectId("ref->students"),
  items: [
    {
      menuItemId: ObjectId("ref->menu_items"),
      quantity: 2,
      unitPrice: 80.00
    }
  ],
  status: "Preparing",           // Placed|Preparing|Ready|Picked|Cancelled
  tokenNumber: 42,
  pickupTimeEstimate: ISODate(),
  placedAt: ISODate(),
  paidAt: ISODate(),
  cancelledAt: null,
  totalPrice: 160.00,
  paymentStatus: "Paid",         // Unpaid|Paid|Refunded
  feedbackGiven: false
}
```

#### 5. **payments**
```javascript
{
  _id: ObjectId,
  orderId: ObjectId("ref->orders"),
  studentId: ObjectId("ref->students"),
  amount: 160.00,
  method: "bKash",               // Card|bKash|Nagad|Cash
  status: "Success",             // Success|Failed|Pending
  transactionId: "TXN123456",
  timestamp: ISODate()
}
```

#### 6. **feedbacks**
```javascript
{
  _id: ObjectId,
  orderId: ObjectId("ref->orders"),
  studentId: ObjectId("ref->students"),
  rating: 5,                     // 1-5
  comment: "Delicious!",
  timestamp: ISODate(),
  menuItemId: ObjectId("ref->menu_items")
}
```

#### 7. **promotions**
```javascript
{
  _id: ObjectId,
  title: "Weekend Special",
  description: "20% off on all beverages",
  discountPercent: 20,
  validFrom: ISODate(),
  validTo: ISODate(),
  active: true
}
```

#### 8. **analytics_cache**
```javascript
{
  _id: ObjectId,
  type: "sales",                 // sales|peak_hours|popular_items
  data: { /* computed analytics */ },
  computedAt: ISODate()
}
```

## Configuration

Edit `config/database.php` to change connection settings:

```php
define('MONGODB_HOST', 'localhost');
define('MONGODB_PORT', 27017);
define('MONGODB_DATABASE', 'smart_canteen');
```

## Admin Credentials (Hardcoded)

```
Username: admin
Password: admin
```

⚠️ **Change this in production!**

## Helper Functions

### Authentication
```php
registerStudent($studentId, $name, $password);
registerStaff($staffId, $name, $password);
loginStudent($studentId, $password);
loginStaff($staffId, $password);
loginAdmin($username, $password);
```

### Menu Operations
```php
getMenuItems($filters);
getMenuItem($menuItemId);
addMenuItem($itemData);
updateMenuAvailability($menuItemId, $available);
```

### Order Operations
```php
createOrder($studentId, $items);
updateOrderStatus($orderNumber, $newStatus);
updatePaymentStatus($orderNumber, $paymentStatus);
getStudentOrders($studentId, $limit);
getAllOrders($filters);
autoCancelUnpaidOrders($minutesOld);
```

### Payment Operations
```php
recordPayment($orderId, $studentId, $amount, $method, $transactionId);
```

### Feedback Operations
```php
submitFeedback($orderId, $studentId, $menuItemId, $rating, $comment);
getMenuItemFeedback($menuItemId);
```

### Promotion Operations
```php
getActivePromotions();
```

## Order Status Flow

```
Placed → Preparing → Ready → Picked
   ↓
Cancelled
```

## Payment Status Flow

```
Unpaid → Paid
   ↓
Refunded
```

## Auto-Cancel Feature

Unpaid orders older than 30 minutes can be automatically cancelled:

```php
$cancelledCount = autoCancelUnpaidOrders(30);
```

## Troubleshooting

**Connection failed?**
- Ensure MongoDB service is running
- Check connection settings in `config/database.php`

**Extension not found?**
- Install: `pecl install mongodb`
- Enable in php.ini: `extension=mongodb`
