<?php
/**
 * Database Helper Functions
 * Common database operations for Smart Canteen System
 */

require_once __DIR__ . '/../config/database.php';

// ==================== USER AUTHENTICATION ====================

/**
 * Register a new student
 * @param string $studentId
 * @param string $name
 * @param string $password
 * @return array ['success' => bool, 'message' => string, 'studentId' => string]
 */
function registerStudent($studentId, $name, $password) {
    try {
        $collection = getStudentsCollection();
        
        // Check if student ID already exists
        $existing = $collection->findOne(['studentId' => $studentId]);
        if ($existing) {
            return [
                'success' => false,
                'message' => 'Student ID already exists'
            ];
        }
        
        // Prepare student document
        $student = [
            'studentId' => $studentId,
            'name' => $name,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'createdAt' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $result = $collection->insertOne($student);
        
        return [
            'success' => true,
            'message' => 'Student registered successfully',
            'studentId' => $studentId,
            'id' => (string)$result->getInsertedId()
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Registration failed: ' . $e->getMessage()
        ];
    }
}

/**
 * Register a new staff member
 * @param string $staffId
 * @param string $name
 * @param string $password
 * @return array ['success' => bool, 'message' => string, 'staffId' => string]
 */
function registerStaff($staffId, $name, $password) {
    try {
        $collection = getStaffsCollection();
        
        // Check if staff ID already exists
        $existing = $collection->findOne(['staffId' => $staffId]);
        if ($existing) {
            return [
                'success' => false,
                'message' => 'Staff ID already exists'
            ];
        }
        
        // Prepare staff document
        $staff = [
            'staffId' => $staffId,
            'name' => $name,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'createdAt' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $result = $collection->insertOne($staff);
        
        return [
            'success' => true,
            'message' => 'Staff registered successfully',
            'staffId' => $staffId,
            'id' => (string)$result->getInsertedId()
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Registration failed: ' . $e->getMessage()
        ];
    }
}

/**
 * Authenticate Student Login
 * @param string $studentId
 * @param string $password
 * @return array ['success' => bool, 'message' => string, 'data' => array|null]
 */
function loginStudent($studentId, $password) {
    try {
        $collection = getStudentsCollection();
        
        $student = $collection->findOne(['studentId' => $studentId]);
        
        if (!$student) {
            return [
                'success' => false,
                'message' => 'Student ID not found'
            ];
        }
        
        if (password_verify($password, $student['password'])) {
            return [
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'id' => (string)$student['_id'],
                    'studentId' => $student['studentId'],
                    'name' => $student['name'],
                    'userType' => 'student'
                ]
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Invalid password'
            ];
        }
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Login failed: ' . $e->getMessage()
        ];
    }
}

/**
 * Authenticate Staff Login
 * @param string $staffId
 * @param string $password
 * @return array ['success' => bool, 'message' => string, 'data' => array|null]
 */
function loginStaff($staffId, $password) {
    try {
        $collection = getStaffsCollection();
        
        $staff = $collection->findOne(['staffId' => $staffId]);
        
        if (!$staff) {
            return [
                'success' => false,
                'message' => 'Staff ID not found'
            ];
        }
        
        if (password_verify($password, $staff['password'])) {
            return [
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'id' => (string)$staff['_id'],
                    'staffId' => $staff['staffId'],
                    'name' => $staff['name'],
                    'userType' => 'staff'
                ]
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Invalid password'
            ];
        }
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Login failed: ' . $e->getMessage()
        ];
    }
}

/**
 * Authenticate Admin Login
 * @param string $username
 * @param string $password
 * @return array ['success' => bool, 'message' => string, 'data' => array|null]
 */
function loginAdmin($username, $password) {
    if (verifyAdmin($username, $password)) {
        return [
            'success' => true,
            'message' => 'Admin login successful',
            'data' => [
                'id' => 'admin',
                'name' => 'Administrator',
                'username' => $username,
                'userType' => 'admin'
            ]
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Invalid admin credentials'
        ];
    }
}

// ==================== MENU OPERATIONS ====================

/**
 * Get all menu items (with optional filters)
 * @param array $filters ['available' => true, 'category' => 'Main Course']
 * @return array
 */
function getMenuItems($filters = []) {
    try {
        $collection = getMenuItemsCollection();
        
        $query = [];
        if (isset($filters['available'])) {
            $query['available'] = $filters['available'];
        }
        if (isset($filters['category'])) {
            $query['category'] = $filters['category'];
        }
        
        $items = $collection->find($query, ['sort' => ['category' => 1, 'name' => 1]]);
        
        return iterator_to_array($items);
        
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get menu item by ID
 * @param string $menuItemId MongoDB ObjectId
 * @return array|null
 */
function getMenuItem($menuItemId) {
    try {
        $collection = getMenuItemsCollection();
        return $collection->findOne(['_id' => new MongoDB\BSON\ObjectId($menuItemId)]);
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Add menu item
 * @param array $itemData ['name', 'description', 'price', 'category', 'imageUrl', 'available']
 * @return array ['success' => bool, 'message' => string, 'id' => string]
 */
function addMenuItem($itemData) {
    try {
        $collection = getMenuItemsCollection();
        
        $menuItem = [
            'name' => $itemData['name'],
            'description' => $itemData['description'] ?? '',
            'price' => (float)$itemData['price'],
            'category' => $itemData['category'],
            'imageUrl' => $itemData['imageUrl'] ?? '',
            'available' => $itemData['available'] ?? true,
            'createdAt' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $result = $collection->insertOne($menuItem);
        
        return [
            'success' => true,
            'message' => 'Menu item added successfully',
            'id' => (string)$result->getInsertedId()
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Failed to add menu item: ' . $e->getMessage()
        ];
    }
}

/**
 * Update menu item availability
 * @param string $menuItemId MongoDB ObjectId
 * @param bool $available
 * @return array ['success' => bool, 'message' => string]
 */
function updateMenuAvailability($menuItemId, $available) {
    try {
        $collection = getMenuItemsCollection();
        
        $result = $collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($menuItemId)],
            ['$set' => ['available' => $available]]
        );
        
        if ($result->getModifiedCount() > 0) {
            return [
                'success' => true,
                'message' => 'Menu availability updated'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Menu item not found'
            ];
        }
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Update failed: ' . $e->getMessage()
        ];
    }
}

// ==================== ORDER OPERATIONS ====================

/**
 * Create a new order
 * @param string $studentId MongoDB ObjectId
 * @param array $items Array of ['menuItemId' => string, 'quantity' => int]
 * @return array ['success' => bool, 'message' => string, 'orderNumber' => string, 'tokenNumber' => int]
 */
function createOrder($studentId, $items) {
    try {
        $collection = getOrdersCollection();
        
        // Generate order number
        $orderNumber = 'ORD' . date('Ymd') . strtoupper(substr(uniqid(), -6));
        
        // Calculate total and build items array
        $totalPrice = 0;
        $orderItems = [];
        
        foreach ($items as $item) {
            $menuItem = getMenuItem($item['menuItemId']);
            if ($menuItem) {
                $quantity = (int)$item['quantity'];
                $unitPrice = (float)$menuItem['price'];
                $totalPrice += $unitPrice * $quantity;
                
                $orderItems[] = [
                    'menuItemId' => new MongoDB\BSON\ObjectId($item['menuItemId']),
                    'quantity' => $quantity,
                    'unitPrice' => $unitPrice
                ];
            }
        }
        
        // Estimate pickup time (15 minutes from now)
        $pickupTime = new MongoDB\BSON\UTCDateTime((time() + 900) * 1000);
        
        // Generate token number
        $tokenNumber = rand(1, 999);
        
        // Create order document
        $order = [
            'orderNumber' => $orderNumber,
            'studentId' => new MongoDB\BSON\ObjectId($studentId),
            'items' => $orderItems,
            'status' => 'Placed',
            'tokenNumber' => $tokenNumber,
            'pickupTimeEstimate' => $pickupTime,
            'placedAt' => new MongoDB\BSON\UTCDateTime(),
            'paidAt' => null,
            'cancelledAt' => null,
            'totalPrice' => $totalPrice,
            'paymentStatus' => 'Unpaid',
            'feedbackGiven' => false
        ];
        
        $result = $collection->insertOne($order);
        
        return [
            'success' => true,
            'message' => 'Order created successfully',
            'orderNumber' => $orderNumber,
            'tokenNumber' => $tokenNumber,
            'pickupTime' => date('h:i A', $pickupTime->toDateTime()->getTimestamp()),
            'totalPrice' => $totalPrice
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Order creation failed: ' . $e->getMessage()
        ];
    }
}

/**
 * Update order status
 * @param string $orderNumber
 * @param string $newStatus (Placed|Preparing|Ready|Picked|Cancelled)
 * @return array ['success' => bool, 'message' => string]
 */
function updateOrderStatus($orderNumber, $newStatus) {
    try {
        $collection = getOrdersCollection();
        
        $updateData = ['status' => $newStatus];
        
        if ($newStatus === 'Cancelled') {
            $updateData['cancelledAt'] = new MongoDB\BSON\UTCDateTime();
        }
        
        $result = $collection->updateOne(
            ['orderNumber' => $orderNumber],
            ['$set' => $updateData]
        );
        
        if ($result->getModifiedCount() > 0) {
            return [
                'success' => true,
                'message' => 'Order status updated to ' . $newStatus
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Order not found'
            ];
        }
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Status update failed: ' . $e->getMessage()
        ];
    }
}

/**
 * Update order payment status
 * @param string $orderNumber
 * @param string $paymentStatus (Unpaid|Paid|Refunded)
 * @return array ['success' => bool, 'message' => string]
 */
function updatePaymentStatus($orderNumber, $paymentStatus) {
    try {
        $collection = getOrdersCollection();
        
        $updateData = ['paymentStatus' => $paymentStatus];
        
        if ($paymentStatus === 'Paid') {
            $updateData['paidAt'] = new MongoDB\BSON\UTCDateTime();
        }
        
        $result = $collection->updateOne(
            ['orderNumber' => $orderNumber],
            ['$set' => $updateData]
        );
        
        if ($result->getModifiedCount() > 0) {
            return [
                'success' => true,
                'message' => 'Payment status updated'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Order not found'
            ];
        }
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Payment update failed: ' . $e->getMessage()
        ];
    }
}

/**
 * Get orders by student ID
 * @param string $studentId MongoDB ObjectId
 * @param int $limit
 * @return array
 */
function getStudentOrders($studentId, $limit = 10) {
    try {
        $collection = getOrdersCollection();
        $orders = $collection->find(
            ['studentId' => new MongoDB\BSON\ObjectId($studentId)],
            [
                'sort' => ['placedAt' => -1],
                'limit' => $limit
            ]
        );
        
        return iterator_to_array($orders);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get all orders (for staff dashboard)
 * @param array $filters ['status' => 'Preparing', 'paymentStatus' => 'Paid']
 * @return array
 */
function getAllOrders($filters = []) {
    try {
        $collection = getOrdersCollection();
        
        $query = [];
        if (isset($filters['status'])) {
            $query['status'] = $filters['status'];
        }
        if (isset($filters['paymentStatus'])) {
            $query['paymentStatus'] = $filters['paymentStatus'];
        }
        
        $orders = $collection->find(
            $query,
            ['sort' => ['placedAt' => -1]]
        );
        
        return iterator_to_array($orders);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Auto-cancel unpaid orders older than specified minutes
 * @param int $minutesOld
 * @return int Number of orders cancelled
 */
function autoCancelUnpaidOrders($minutesOld = 30) {
    try {
        $collection = getOrdersCollection();
        
        $cutoffTime = new MongoDB\BSON\UTCDateTime((time() - ($minutesOld * 60)) * 1000);
        
        $result = $collection->updateMany(
            [
                'paymentStatus' => 'Unpaid',
                'status' => ['$ne' => 'Cancelled'],
                'placedAt' => ['$lt' => $cutoffTime]
            ],
            [
                '$set' => [
                    'status' => 'Cancelled',
                    'cancelledAt' => new MongoDB\BSON\UTCDateTime()
                ]
            ]
        );
        
        return $result->getModifiedCount();
        
    } catch (Exception $e) {
        return 0;
    }
}

// ==================== PAYMENT OPERATIONS ====================

/**
 * Record a payment
 * @param string $orderId MongoDB ObjectId
 * @param string $studentId MongoDB ObjectId
 * @param float $amount
 * @param string $method (Card|bKash|Nagad|Cash)
 * @param string $transactionId
 * @return array ['success' => bool, 'message' => string]
 */
function recordPayment($orderId, $studentId, $amount, $method, $transactionId = null) {
    try {
        $collection = getPaymentsCollection();
        
        $payment = [
            'orderId' => new MongoDB\BSON\ObjectId($orderId),
            'studentId' => new MongoDB\BSON\ObjectId($studentId),
            'amount' => (float)$amount,
            'method' => $method,
            'status' => 'Success',
            'transactionId' => $transactionId,
            'timestamp' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $result = $collection->insertOne($payment);
        
        return [
            'success' => true,
            'message' => 'Payment recorded successfully',
            'id' => (string)$result->getInsertedId()
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Payment recording failed: ' . $e->getMessage()
        ];
    }
}

// ==================== FEEDBACK OPERATIONS ====================

/**
 * Submit feedback for an order
 * @param string $orderId MongoDB ObjectId
 * @param string $studentId MongoDB ObjectId
 * @param string $menuItemId MongoDB ObjectId
 * @param int $rating (1-5)
 * @param string $comment
 * @return array ['success' => bool, 'message' => string]
 */
function submitFeedback($orderId, $studentId, $menuItemId, $rating, $comment = '') {
    try {
        $collection = getFeedbacksCollection();
        
        $feedback = [
            'orderId' => new MongoDB\BSON\ObjectId($orderId),
            'studentId' => new MongoDB\BSON\ObjectId($studentId),
            'menuItemId' => new MongoDB\BSON\ObjectId($menuItemId),
            'rating' => (int)$rating,
            'comment' => $comment,
            'timestamp' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $result = $collection->insertOne($feedback);
        
        // Update order to mark feedback as given
        $ordersCollection = getOrdersCollection();
        $ordersCollection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($orderId)],
            ['$set' => ['feedbackGiven' => true]]
        );
        
        return [
            'success' => true,
            'message' => 'Feedback submitted successfully',
            'id' => (string)$result->getInsertedId()
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Feedback submission failed: ' . $e->getMessage()
        ];
    }
}

/**
 * Get feedback for a menu item
 * @param string $menuItemId MongoDB ObjectId
 * @return array
 */
function getMenuItemFeedback($menuItemId) {
    try {
        $collection = getFeedbacksCollection();
        $feedbacks = $collection->find(
            ['menuItemId' => new MongoDB\BSON\ObjectId($menuItemId)],
            ['sort' => ['timestamp' => -1]]
        );
        
        return iterator_to_array($feedbacks);
    } catch (Exception $e) {
        return [];
    }
}

// ==================== PROMOTION OPERATIONS ====================

/**
 * Get active promotions
 * @return array
 */
function getActivePromotions() {
    try {
        $collection = getPromotionsCollection();
        $now = new MongoDB\BSON\UTCDateTime();
        
        $promotions = $collection->find([
            'active' => true,
            'validFrom' => ['$lte' => $now],
            'validTo' => ['$gte' => $now]
        ]);
        
        return iterator_to_array($promotions);
    } catch (Exception $e) {
        return [];
    }
}

