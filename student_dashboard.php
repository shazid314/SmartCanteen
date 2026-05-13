<?php
require_once 'session.php';
requireLogin();

$user = getCurrentUser();

// Only students can access this page
if ($user['userType'] !== 'student') {
    header('Location: index.php');
    exit();
}

require_once 'config/database.php';
require_once 'includes/db_helper.php';

// Get filter from URL
$categoryFilter = isset($_GET['category']) ? $_GET['category'] : 'All';

// Fetch menu items
$filters = [];
if ($categoryFilter !== 'All') {
    $filters['category'] = $categoryFilter;
}
$menuItems = getMenuItems($filters);

// Group items by category
$itemsByCategory = [];
foreach ($menuItems as $item) {
    $category = $item['category'] ?? 'Other';
    if (!isset($itemsByCategory[$category])) {
        $itemsByCategory[$category] = [];
    }
    $itemsByCategory[$category][] = $item;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Smart Canteen</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .nav-left h1 {
            font-size: 28px;
            font-weight: 700;
        }
        
        .nav-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        
        .cart-icon-container {
            position: relative;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .cart-icon-container:hover {
            transform: scale(1.1);
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 25px;
        }
        
        .user-icon {
            font-size: 32px;
        }
        
        .user-details {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 15px;
        }
        
        .user-role {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .logout-btn {
            padding: 10px 25px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .logout-btn:hover {
            background: white;
            color: #764ba2;
        }
        
        .container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .filter-section {
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .filter-section h2 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .filter-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 12px 28px;
            border: 2px solid #764ba2;
            background: white;
            color: #764ba2;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .filter-btn:hover {
            background: #764ba2;
            color: white;
            transform: translateY(-2px);
        }
        
        .filter-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }
        
        .menu-section {
            margin-bottom: 40px;
        }
        
        .category-header {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .category-header h3 {
            font-size: 22px;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }
        
        .menu-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }
        
        .menu-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
        }
        
        .menu-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .menu-info {
            padding: 20px;
        }
        
        .menu-name {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .menu-description {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        
        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .menu-price {
            font-size: 22px;
            font-weight: 700;
            color: #764ba2;
        }
        
        .menu-category-tag {
            padding: 6px 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .add-to-cart-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .qty-btn {
            width: 32px;
            height: 32px;
            border: 2px solid #764ba2;
            background: white;
            color: #764ba2;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        
        .qty-btn:hover {
            background: #764ba2;
            color: white;
        }
        
        .qty-input {
            width: 50px;
            text-align: center;
            border: 2px solid #ecf0f1;
            border-radius: 6px;
            padding: 6px;
            font-weight: 600;
        }
        
        .add-to-cart-btn {
            flex: 1;
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .add-to-cart-btn:hover {
            transform: scale(1.05);
        }
        
        .empty-state {
            background: white;
            padding: 60px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .empty-state-icon {
            font-size: 100px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #7f8c8d;
        }
        
        .cart-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .cart-modal.active {
            display: flex;
        }
        
        .cart-content {
            background: white;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .cart-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .cart-header h2 {
            font-size: 24px;
        }
        
        .close-cart {
            background: none;
            border: none;
            color: white;
            font-size: 30px;
            cursor: pointer;
            line-height: 1;
        }
        
        .cart-items {
            padding: 25px;
            overflow-y: auto;
            flex: 1;
        }
        
        .cart-item {
            display: flex;
            gap: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        
        .cart-item-icon {
            font-size: 40px;
            flex-shrink: 0;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .cart-item-price {
            color: #764ba2;
            font-weight: 600;
        }
        
        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .cart-qty-btn {
            width: 30px;
            height: 30px;
            border: 2px solid #764ba2;
            background: white;
            color: #764ba2;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 700;
        }
        
        .cart-qty-display {
            font-weight: 700;
            min-width: 30px;
            text-align: center;
        }
        
        .remove-item {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .cart-footer {
            padding: 25px;
            border-top: 2px solid #ecf0f1;
        }
        
        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: 700;
        }
        
        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .checkout-btn:hover {
            transform: scale(1.02);
        }
        
        .empty-cart {
            text-align: center;
            padding: 40px;
        }
        
        .empty-cart-icon {
            font-size: 60px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="nav-left">
            <h1>🍽️ Smart Canteen</h1>
        </div>
        <div class="nav-right">
            <div class="cart-icon-container" onclick="toggleCart()">
                <span style="font-size: 28px;">🛒</span>
                <span class="cart-badge" id="cartBadge">0</span>
            </div>
            
            <div class="user-info">
                <div class="user-icon">👤</div>
                <div class="user-details">
                    <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                    <div class="user-role">ID: <?php echo htmlspecialchars($user['identifier']); ?></div>
                </div>
            </div>
            
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="filter-section">
            <h2>Browse Menu</h2>
            <div class="filter-buttons">
                <a href="?category=All" class="filter-btn <?php echo $categoryFilter === 'All' ? 'active' : ''; ?>">All Items</a>
                <a href="?category=Breakfast" class="filter-btn <?php echo $categoryFilter === 'Breakfast' ? 'active' : ''; ?>">Breakfast</a>
                <a href="?category=Main Course" class="filter-btn <?php echo $categoryFilter === 'Main Course' ? 'active' : ''; ?>">Main Course</a>
                <a href="?category=Snacks" class="filter-btn <?php echo $categoryFilter === 'Snacks' ? 'active' : ''; ?>">Snacks</a>
                <a href="?category=Beverages" class="filter-btn <?php echo $categoryFilter === 'Beverages' ? 'active' : ''; ?>">Beverages</a>
                <a href="?category=Dessert" class="filter-btn <?php echo $categoryFilter === 'Dessert' ? 'active' : ''; ?>">Dessert</a>
            </div>
        </div>
        
        <?php if (empty($menuItems)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">🍽️</div>
                <h3>No Items Available</h3>
                <p>There are no menu items available in this category at the moment.</p>
            </div>
        <?php else: ?>
            <?php if ($categoryFilter !== 'All'): ?>
                <!-- Single category view -->
                <div class="menu-grid">
                    <?php foreach ($menuItems as $item): ?>
                        <div class="menu-card">
                            <?php if (!empty($item['imageUrl'])): ?>
                                <img src="<?php echo htmlspecialchars($item['imageUrl']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                                <div class="menu-image">
                                    <?php 
                                    $icons = [
                                        'Breakfast' => '🥞',
                                        'Main Course' => '🍛',
                                        'Snacks' => '🍟',
                                        'Beverages' => '🥤',
                                        'Dessert' => '🍰'
                                    ];
                                    echo $icons[$item['category']] ?? '🍽️';
                                    ?>
                                </div>
                            <?php endif; ?>
                            <div class="menu-info">
                                <div class="menu-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="menu-description"><?php echo htmlspecialchars($item['description'] ?? 'Delicious food item'); ?></div>
                                <div class="menu-footer">
                                    <div class="menu-price">₹<?php echo number_format($item['price'], 2); ?></div>
                                    <div class="menu-category-tag"><?php echo htmlspecialchars($item['category'] ?? 'Other'); ?></div>
                                </div>
                                <div class="add-to-cart-section">
                                    <div class="quantity-selector">
                                        <button class="qty-btn" onclick="decrementQty('<?php echo (string)$item['_id']; ?>')">−</button>
                                        <input type="number" class="qty-input" id="qty-<?php echo (string)$item['_id']; ?>" value="1" min="1" max="10" readonly>
                                        <button class="qty-btn" onclick="incrementQty('<?php echo (string)$item['_id']; ?>')">+</button>
                                    </div>
                                    <button class="add-to-cart-btn" onclick="addToCart('<?php echo (string)$item['_id']; ?>', '<?php echo htmlspecialchars(addslashes($item['name'])); ?>', <?php echo $item['price']; ?>, '<?php echo htmlspecialchars($item['category']); ?>')">
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- All categories view - grouped by category -->
                <?php foreach ($itemsByCategory as $category => $items): ?>
                    <div class="menu-section">
                        <div class="category-header">
                            <h3>
                                <?php 
                                $categoryIcons = [
                                    'Breakfast' => '🥞',
                                    'Main Course' => '🍛',
                                    'Snacks' => '🍟',
                                    'Beverages' => '🥤',
                                    'Dessert' => '🍰'
                                ];
                                echo $categoryIcons[$category] ?? '🍽️';
                                ?>
                                <?php echo htmlspecialchars($category); ?>
                            </h3>
                        </div>
                        <div class="menu-grid">
                            <?php foreach ($items as $item): ?>
                                <div class="menu-card">
                                    <?php if (!empty($item['imageUrl'])): ?>
                                        <img src="<?php echo htmlspecialchars($item['imageUrl']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    <?php else: ?>
                                        <div class="menu-image">
                                            <?php echo $categoryIcons[$item['category']] ?? '🍽️'; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="menu-info">
                                        <div class="menu-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                        <div class="menu-description"><?php echo htmlspecialchars($item['description'] ?? 'Delicious food item'); ?></div>
                                        <div class="menu-footer">
                                            <div class="menu-price">₹<?php echo number_format($item['price'], 2); ?></div>
                                            <div class="menu-category-tag"><?php echo htmlspecialchars($item['category'] ?? 'Other'); ?></div>
                                        </div>
                                        <div class="add-to-cart-section">
                                            <div class="quantity-selector">
                                                <button class="qty-btn" onclick="decrementQty('<?php echo (string)$item['_id']; ?>')">−</button>
                                                <input type="number" class="qty-input" id="qty-<?php echo (string)$item['_id']; ?>" value="1" min="1" max="10" readonly>
                                                <button class="qty-btn" onclick="incrementQty('<?php echo (string)$item['_id']; ?>')">+</button>
                                            </div>
                                            <button class="add-to-cart-btn" onclick="addToCart('<?php echo (string)$item['_id']; ?>', '<?php echo htmlspecialchars(addslashes($item['name'])); ?>', <?php echo $item['price']; ?>, '<?php echo htmlspecialchars($item['category']); ?>')">
                                                Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <!-- Cart Modal -->
    <div class="cart-modal" id="cartModal">
        <div class="cart-content">
            <div class="cart-header">
                <h2>🛒 Your Cart</h2>
                <button class="close-cart" onclick="toggleCart()">&times;</button>
            </div>
            <div class="cart-items" id="cartItems">
                <!-- Cart items will be inserted here -->
            </div>
            <div class="cart-footer">
                <div class="cart-total">
                    <span>Total:</span>
                    <span id="cartTotal">₹0.00</span>
                </div>
                <button class="checkout-btn" onclick="proceedToCheckout()">Proceed to Checkout</button>
            </div>
        </div>
    </div>
    
    <script>
        // Initialize cart from localStorage
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        // Update cart badge on load
        updateCartBadge();
        
        function incrementQty(itemId) {
            const input = document.getElementById('qty-' + itemId);
            if (input.value < 10) {
                input.value = parseInt(input.value) + 1;
            }
        }
        
        function decrementQty(itemId) {
            const input = document.getElementById('qty-' + itemId);
            if (input.value > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }
        
        function addToCart(itemId, itemName, itemPrice, itemCategory) {
            const qtyInput = document.getElementById('qty-' + itemId);
            const quantity = parseInt(qtyInput.value);
            
            // Check if item already in cart
            const existingItemIndex = cart.findIndex(item => item.id === itemId);
            
            if (existingItemIndex > -1) {
                // Update quantity
                cart[existingItemIndex].quantity += quantity;
            } else {
                // Add new item
                cart.push({
                    id: itemId,
                    name: itemName,
                    price: itemPrice,
                    category: itemCategory,
                    quantity: quantity
                });
            }
            
            // Save to localStorage
            localStorage.setItem('cart', JSON.stringify(cart));
            
            // Reset quantity input
            qtyInput.value = 1;
            
            // Update UI
            updateCartBadge();
            
            // Show feedback
            showNotification('✓ Added to cart!');
        }
        
        function updateCartBadge() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartBadge').textContent = totalItems;
        }
        
        function toggleCart() {
            const modal = document.getElementById('cartModal');
            modal.classList.toggle('active');
            
            if (modal.classList.contains('active')) {
                renderCart();
            }
        }
        
        function renderCart() {
            const cartItemsContainer = document.getElementById('cartItems');
            
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = `
                    <div class="empty-cart">
                        <div class="empty-cart-icon">🛒</div>
                        <h3>Your cart is empty</h3>
                        <p>Add some delicious items to get started!</p>
                    </div>
                `;
                document.getElementById('cartTotal').textContent = '₹0.00';
                return;
            }
            
            const icons = {
                'Breakfast': '🥞',
                'Main Course': '🍛',
                'Snacks': '🍟',
                'Beverages': '🥤',
                'Dessert': '🍰'
            };
            
            let html = '';
            let total = 0;
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                
                html += `
                    <div class="cart-item">
                        <div class="cart-item-icon">${icons[item.category] || '🍽️'}</div>
                        <div class="cart-item-details">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">₹${item.price.toFixed(2)} × ${item.quantity} = ₹${itemTotal.toFixed(2)}</div>
                        </div>
                        <div class="cart-item-actions">
                            <button class="cart-qty-btn" onclick="updateCartQty('${item.id}', -1)">−</button>
                            <span class="cart-qty-display">${item.quantity}</span>
                            <button class="cart-qty-btn" onclick="updateCartQty('${item.id}', 1)">+</button>
                            <button class="remove-item" onclick="removeFromCart('${item.id}')">Remove</button>
                        </div>
                    </div>
                `;
            });
            
            cartItemsContainer.innerHTML = html;
            document.getElementById('cartTotal').textContent = '₹' + total.toFixed(2);
        }
        
        function updateCartQty(itemId, change) {
            const itemIndex = cart.findIndex(item => item.id === itemId);
            
            if (itemIndex > -1) {
                cart[itemIndex].quantity += change;
                
                if (cart[itemIndex].quantity <= 0) {
                    cart.splice(itemIndex, 1);
                }
                
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartBadge();
                renderCart();
            }
        }
        
        function removeFromCart(itemId) {
            cart = cart.filter(item => item.id !== itemId);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartBadge();
            renderCart();
        }
        
        function proceedToCheckout() {
            if (cart.length === 0) {
                alert('Your cart is empty!');
                return;
            }
            
            // Redirect to checkout page (to be created)
            window.location.href = 'checkout.php';
        }
        
        function showNotification(message) {
            // Create notification element
            const notification = document.createElement('div');
            notification.textContent = message;
            notification.style.cssText = `
                position: fixed;
                top: 90px;
                right: 30px;
                background: #2ecc71;
                color: white;
                padding: 15px 25px;
                border-radius: 10px;
                font-weight: 600;
                z-index: 9999;
                animation: slideIn 0.3s ease;
            `;
            
            document.body.appendChild(notification);
            
            // Remove after 2 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 2000);
        }
        
        // Close cart when clicking outside
        document.getElementById('cartModal').addEventListener('click', function(e) {
            if (e.target === this) {
                toggleCart();
            }
        });
    </script>
</body>
</html>
