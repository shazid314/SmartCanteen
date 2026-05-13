<?php
/**
 * MongoDB Database Initialization Script
 * Run this script once to set up collections and indexes
 */

// Load MongoDB library only
require_once __DIR__ . '/../vendor/mongodb/mongodb/src/functions.php';
spl_autoload_register(function ($class) {
    $prefix = 'MongoDB\\';
    $base_dir = __DIR__ . '/../vendor/mongodb/mongodb/src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

require_once __DIR__ . '/../config/database.php';

echo "=== Smart Canteen MongoDB Setup ===\n\n";

try {
    $db = getDatabase();
    echo "✓ Connected to database: " . MONGODB_DATABASE . "\n\n";
    
    // ==================== STUDENTS COLLECTION ====================
    echo "Setting up STUDENTS collection...\n";
    
    $studentsCollection = $db->students;
    
    // Create indexes for students
    $studentsCollection->createIndex(['studentId' => 1], ['unique' => true]);
    $studentsCollection->createIndex(['createdAt' => -1]);
    
    echo "  ✓ Created unique index on studentId\n";
    echo "  ✓ Created index on createdAt\n";
    echo "✓ Students collection ready\n\n";
    
    // ==================== STAFFS COLLECTION ====================
    echo "Setting up STAFFS collection...\n";
    
    $staffsCollection = $db->staffs;
    
    // Create indexes for staffs
    $staffsCollection->createIndex(['staffId' => 1], ['unique' => true]);
    $staffsCollection->createIndex(['createdAt' => -1]);
    
    echo "  ✓ Created unique index on staffId\n";
    echo "  ✓ Created index on createdAt\n";
    echo "✓ Staffs collection ready\n\n";
    
    // ==================== MENU_ITEMS COLLECTION ====================
    echo "Setting up MENU_ITEMS collection...\n";
    
    $menuItemsCollection = $db->menu_items;
    
    // Create indexes for menu_items
    $menuItemsCollection->createIndex(['category' => 1]);
    $menuItemsCollection->createIndex(['available' => 1]);
    $menuItemsCollection->createIndex(['createdAt' => -1]);
    
    echo "  ✓ Created index on category\n";
    echo "  ✓ Created index on available\n";
    echo "  ✓ Created index on createdAt\n";
    echo "✓ Menu Items collection ready\n\n";
    
    // ==================== ORDERS COLLECTION ====================
    echo "Setting up ORDERS collection...\n";
    
    $ordersCollection = $db->orders;
    
    // Create indexes for orders
    $ordersCollection->createIndex(['orderNumber' => 1], ['unique' => true]);
    $ordersCollection->createIndex(['studentId' => 1]);
    $ordersCollection->createIndex(['status' => 1]);
    $ordersCollection->createIndex(['paymentStatus' => 1]);
    $ordersCollection->createIndex(['placedAt' => -1]);
    $ordersCollection->createIndex(['pickupTimeEstimate' => 1]);
    $ordersCollection->createIndex(['tokenNumber' => 1]);
    
    echo "  ✓ Created unique index on orderNumber\n";
    echo "  ✓ Created index on studentId\n";
    echo "  ✓ Created index on status\n";
    echo "  ✓ Created index on paymentStatus\n";
    echo "  ✓ Created index on placedAt\n";
    echo "  ✓ Created index on pickupTimeEstimate\n";
    echo "  ✓ Created index on tokenNumber\n";
    echo "✓ Orders collection ready\n\n";
    
    // ==================== PAYMENTS COLLECTION ====================
    echo "Setting up PAYMENTS collection...\n";
    
    $paymentsCollection = $db->payments;
    
    // Create indexes for payments
    $paymentsCollection->createIndex(['orderId' => 1]);
    $paymentsCollection->createIndex(['studentId' => 1]);
    $paymentsCollection->createIndex(['transactionId' => 1], ['unique' => true, 'sparse' => true]);
    $paymentsCollection->createIndex(['status' => 1]);
    $paymentsCollection->createIndex(['timestamp' => -1]);
    
    echo "  ✓ Created index on orderId\n";
    echo "  ✓ Created index on studentId\n";
    echo "  ✓ Created unique index on transactionId\n";
    echo "  ✓ Created index on status\n";
    echo "  ✓ Created index on timestamp\n";
    echo "✓ Payments collection ready\n\n";
    
    // ==================== FEEDBACKS COLLECTION ====================
    echo "Setting up FEEDBACKS collection...\n";
    
    $feedbacksCollection = $db->feedbacks;
    
    // Create indexes for feedbacks
    $feedbacksCollection->createIndex(['orderId' => 1]);
    $feedbacksCollection->createIndex(['studentId' => 1]);
    $feedbacksCollection->createIndex(['menuItemId' => 1]);
    $feedbacksCollection->createIndex(['rating' => 1]);
    $feedbacksCollection->createIndex(['timestamp' => -1]);
    
    echo "  ✓ Created index on orderId\n";
    echo "  ✓ Created index on studentId\n";
    echo "  ✓ Created index on menuItemId\n";
    echo "  ✓ Created index on rating\n";
    echo "  ✓ Created index on timestamp\n";
    echo "✓ Feedbacks collection ready\n\n";
    
    // ==================== PROMOTIONS COLLECTION ====================
    echo "Setting up PROMOTIONS collection...\n";
    
    $promotionsCollection = $db->promotions;
    
    // Create indexes for promotions
    $promotionsCollection->createIndex(['active' => 1]);
    $promotionsCollection->createIndex(['validFrom' => 1]);
    $promotionsCollection->createIndex(['validTo' => 1]);
    
    echo "  ✓ Created index on active\n";
    echo "  ✓ Created index on validFrom\n";
    echo "  ✓ Created index on validTo\n";
    echo "✓ Promotions collection ready\n\n";
    
    // ==================== ANALYTICS_CACHE COLLECTION ====================
    echo "Setting up ANALYTICS_CACHE collection...\n";
    
    $analyticsCacheCollection = $db->analytics_cache;
    
    // Create indexes for analytics_cache
    $analyticsCacheCollection->createIndex(['type' => 1]);
    $analyticsCacheCollection->createIndex(['computedAt' => -1]);
    
    echo "  ✓ Created index on type\n";
    echo "  ✓ Created index on computedAt\n";
    echo "✓ Analytics Cache collection ready\n\n";
    
    // ==================== SUMMARY ====================
    echo "=== Setup Complete ===\n\n";
    echo "Collections created:\n";
    echo "  • students (with indexes on studentId)\n";
    echo "  • staffs (with indexes on staffId)\n";
    echo "  • menu_items (with indexes on category, available)\n";
    echo "  • orders (with indexes on orderNumber, studentId, status, paymentStatus)\n";
    echo "  • payments (with indexes on orderId, studentId, transactionId)\n";
    echo "  • feedbacks (with indexes on orderId, studentId, rating)\n";
    echo "  • promotions (with indexes on active, validFrom, validTo)\n";
    echo "  • analytics_cache (with indexes on type, computedAt)\n\n";
    
    echo "Admin Login (Hardcoded):\n";
    echo "  Username: " . ADMIN_USERNAME . "\n";
    echo "  Password: " . ADMIN_PASSWORD . "\n\n";
    
    echo "Database setup successful! ✓\n";
    
} catch (Exception $e) {
    echo "\n❌ Error during setup: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
