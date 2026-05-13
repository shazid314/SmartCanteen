<?php
/**
 * Add Sample Menu Items
 * Run this script once to populate the menu with sample items
 */

require_once 'vendor/mongodb/mongodb/src/functions.php';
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

require_once 'includes/db_helper.php';

echo "=== Adding Sample Menu Items ===\n\n";

$sampleMenuItems = [
    // Breakfast
    [
        'name' => 'Masala Dosa',
        'description' => 'Crispy rice crepe with spiced potato filling',
        'price' => 50.00,
        'category' => 'Breakfast',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Idli Sambar',
        'description' => 'Steamed rice cakes with lentil curry',
        'price' => 40.00,
        'category' => 'Breakfast',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Poha',
        'description' => 'Flattened rice with vegetables and spices',
        'price' => 35.00,
        'category' => 'Breakfast',
        'imageUrl' => '',
        'available' => true
    ],
    
    // Main Course
    [
        'name' => 'Chicken Biryani',
        'description' => 'Aromatic basmati rice with tender chicken pieces',
        'price' => 120.00,
        'category' => 'Main Course',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Paneer Butter Masala',
        'description' => 'Cottage cheese in rich tomato gravy with rice',
        'price' => 90.00,
        'category' => 'Main Course',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Dal Tadka',
        'description' => 'Yellow lentils tempered with spices, served with rice',
        'price' => 70.00,
        'category' => 'Main Course',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Vegetable Pulao',
        'description' => 'Fragrant rice cooked with mixed vegetables',
        'price' => 80.00,
        'category' => 'Main Course',
        'imageUrl' => '',
        'available' => true
    ],
    
    // Snacks
    [
        'name' => 'Samosa',
        'description' => 'Crispy pastry filled with spiced potatoes (2 pcs)',
        'price' => 20.00,
        'category' => 'Snacks',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Vada Pav',
        'description' => 'Spiced potato fritter in a bun',
        'price' => 25.00,
        'category' => 'Snacks',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Bread Pakora',
        'description' => 'Bread slices dipped in gram flour batter and fried',
        'price' => 30.00,
        'category' => 'Snacks',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'French Fries',
        'description' => 'Crispy golden potato fries',
        'price' => 40.00,
        'category' => 'Snacks',
        'imageUrl' => '',
        'available' => true
    ],
    
    // Beverages
    [
        'name' => 'Masala Chai',
        'description' => 'Traditional Indian spiced tea',
        'price' => 15.00,
        'category' => 'Beverages',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Mango Lassi',
        'description' => 'Refreshing yogurt-based mango drink',
        'price' => 35.00,
        'category' => 'Beverages',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Cold Coffee',
        'description' => 'Chilled coffee with milk and ice cream',
        'price' => 40.00,
        'category' => 'Beverages',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Fresh Lime Soda',
        'description' => 'Refreshing lime drink with soda',
        'price' => 25.00,
        'category' => 'Beverages',
        'imageUrl' => '',
        'available' => true
    ],
    
    // Dessert
    [
        'name' => 'Gulab Jamun',
        'description' => 'Sweet fried dough balls in sugar syrup (2 pcs)',
        'price' => 30.00,
        'category' => 'Dessert',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Ice Cream',
        'description' => 'Vanilla or chocolate ice cream (1 scoop)',
        'price' => 35.00,
        'category' => 'Dessert',
        'imageUrl' => '',
        'available' => true
    ],
    [
        'name' => 'Kheer',
        'description' => 'Traditional rice pudding with cardamom',
        'price' => 40.00,
        'category' => 'Dessert',
        'imageUrl' => '',
        'available' => true
    ]
];

$successCount = 0;
$errorCount = 0;

foreach ($sampleMenuItems as $item) {
    $result = addMenuItem($item);
    if ($result['success']) {
        echo "✓ Added: " . $item['name'] . " (" . $item['category'] . ")\n";
        $successCount++;
    } else {
        echo "✗ Failed: " . $item['name'] . " - " . $result['message'] . "\n";
        $errorCount++;
    }
}

echo "\n=== Summary ===\n";
echo "Successfully added: $successCount items\n";
echo "Failed: $errorCount items\n";
echo "\nMenu items are now available in the student dashboard!\n";
