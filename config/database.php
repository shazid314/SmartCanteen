<?php
/**
 * MongoDB Database Configuration
 * Smart Canteen Management System
 */

// Load Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// MongoDB Connection Settings
define('MONGODB_HOST', 'localhost');
define('MONGODB_PORT', 27017);
define('MONGODB_DATABASE', 'smart_canteen');
define('MONGODB_USERNAME', ''); // Set if authentication is enabled
define('MONGODB_PASSWORD', ''); // Set if authentication is enabled

// Admin Credentials (Hardcoded)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin'); // In production, use password_hash()

/**
 * Get MongoDB Connection
 * @return MongoDB\Client
 */
function getMongoDBConnection() {
    try {
        // Build connection string
        $connectionString = "mongodb://";
        
        if (MONGODB_USERNAME && MONGODB_PASSWORD) {
            $connectionString .= MONGODB_USERNAME . ":" . MONGODB_PASSWORD . "@";
        }
        
        $connectionString .= MONGODB_HOST . ":" . MONGODB_PORT;
        
        // Create MongoDB client
        $client = new MongoDB\Client($connectionString);
        
        // Test connection
        $client->listDatabases();
        
        return $client;
    } catch (Exception $e) {
        die("MongoDB Connection Failed: " . $e->getMessage());
    }
}

/**
 * Get Database Instance
 * @return MongoDB\Database
 */
function getDatabase() {
    $client = getMongoDBConnection();
    return $client->{MONGODB_DATABASE};
}

/**
 * Get Students Collection
 * @return MongoDB\Collection
 */
function getStudentsCollection() {
    $db = getDatabase();
    return $db->students;
}

/**
 * Get Staffs Collection
 * @return MongoDB\Collection
 */
function getStaffsCollection() {
    $db = getDatabase();
    return $db->staffs;
}

/**
 * Get Orders Collection
 * @return MongoDB\Collection
 */
function getOrdersCollection() {
    $db = getDatabase();
    return $db->orders;
}

/**
 * Get Menu Items Collection
 * @return MongoDB\Collection
 */
function getMenuItemsCollection() {
    $db = getDatabase();
    return $db->menu_items;
}

/**
 * Get Feedbacks Collection
 * @return MongoDB\Collection
 */
function getFeedbacksCollection() {
    $db = getDatabase();
    return $db->feedbacks;
}

/**
 * Get Payments Collection
 * @return MongoDB\Collection
 */
function getPaymentsCollection() {
    $db = getDatabase();
    return $db->payments;
}

/**
 * Get Promotions Collection
 * @return MongoDB\Collection
 */
function getPromotionsCollection() {
    $db = getDatabase();
    return $db->promotions;
}

/**
 * Get Analytics Cache Collection
 * @return MongoDB\Collection
 */
function getAnalyticsCacheCollection() {
    $db = getDatabase();
    return $db->analytics_cache;
}

/**
 * Verify Admin Credentials
 * @param string $username
 * @param string $password
 * @return bool
 */
function verifyAdmin($username, $password) {
    return $username === ADMIN_USERNAME && $password === ADMIN_PASSWORD;
}
