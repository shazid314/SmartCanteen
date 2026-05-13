<?php
/**
 * Database Connection Test Script
 * Use this to verify MongoDB connection and test helper functions
 */

// Load MongoDB library
require_once __DIR__ . '/vendor/mongodb/mongodb/src/functions.php';
spl_autoload_register(function ($class) {
    $prefix = 'MongoDB\\';
    $base_dir = __DIR__ . '/vendor/mongodb/mongodb/src/';
    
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

require_once __DIR__ . '/includes/db_helper.php';

echo "=== Smart Canteen Database Test ===\n\n";

// Test 1: Connection Test
echo "1. Testing MongoDB connection...\n";
try {
    $db = getDatabase();
    echo "   ✓ Connected to database: " . $db->getDatabaseName() . "\n\n";
} catch (Exception $e) {
    echo "   ✗ Connection failed: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Test 2: Admin Login
echo "2. Testing Admin login...\n";
$adminLogin = loginAdmin('admin', 'admin');
if ($adminLogin['success']) {
    echo "   ✓ Admin login successful\n";
    echo "   User Type: " . $adminLogin['data']['userType'] . "\n\n";
} else {
    echo "   ✗ Admin login failed: " . $adminLogin['message'] . "\n\n";
}

// Test 3: Register Student
echo "3. Testing Student registration...\n";
$studentReg = registerStudent('TEST001', 'Test Student', 'testpass123');
if ($studentReg['success']) {
    echo "   ✓ Student registered: " . $studentReg['studentId'] . "\n\n";
} else {
    echo "   ℹ " . $studentReg['message'] . "\n\n";
}

// Test 4: Student Login
echo "4. Testing Student login...\n";
$studentLogin = loginStudent('TEST001', 'testpass123');
if ($studentLogin['success']) {
    echo "   ✓ Student login successful\n";
    echo "   Name: " . $studentLogin['data']['name'] . "\n";
    echo "   ID: " . $studentLogin['data']['studentId'] . "\n\n";
} else {
    echo "   ✗ Student login failed: " . $studentLogin['message'] . "\n\n";
}

// Test 5: Register Staff
echo "5. Testing Staff registration...\n";
$staffReg = registerStaff('TESTST001', 'Test Staff', 'staffpass123');
if ($staffReg['success']) {
    echo "   ✓ Staff registered: " . $staffReg['staffId'] . "\n\n";
} else {
    echo "   ℹ " . $staffReg['message'] . "\n\n";
}

// Test 6: Staff Login
echo "6. Testing Staff login...\n";
$staffLogin = loginStaff('TESTST001', 'staffpass123');
if ($staffLogin['success']) {
    echo "   ✓ Staff login successful\n";
    echo "   Name: " . $staffLogin['data']['name'] . "\n";
    echo "   ID: " . $staffLogin['data']['staffId'] . "\n\n";
} else {
    echo "   ✗ Staff login failed: " . $staffLogin['message'] . "\n\n";
}

// Test 7: List Collections
echo "7. Listing all collections...\n";
$collections = $db->listCollections();
foreach ($collections as $collection) {
    $count = $db->{$collection->getName()}->countDocuments([]);
    echo "   • " . $collection->getName() . " (" . $count . " documents)\n";
}

echo "\n=== All tests completed! ===\n";
