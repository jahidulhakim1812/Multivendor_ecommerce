<?php
/** Default settings, pages and (optional) demo data. Used by install/index.php only. */

function seed_defaults(string $siteName, string $siteUrl): void {
    $defaults = [
        'site_name' => $siteName ?: 'Mim Shop', 'brand_sub' => 'Multi-Vendor E-Commerce', 'site_logo' => 'mimshop-logo.png', 'site_url' => $siteUrl, 'currency_symbol' => '৳',
        'default_commission' => '10', 'shipping_inside' => '60', 'shipping_outside' => '120', 'free_shipping_over' => '5000',
        'payment_methods' => 'cod,bkash,nagad', 'bkash_number' => '01700-000000', 'nagad_number' => '01800-000000', 'bank_details' => 'Bank: Example Bank Ltd, A/C: 0000 0000 0000, Name: ' . $siteName,
        'require_product_approval' => '1', 'vendor_registration' => '1', 'min_payout' => '500',
        'flash_sale_ends_at' => date('Y-m-d H:i:s', time() + 3 * 86400), 'mail_from' => '', 'smtp_host' => '', 'smtp_port' => '587', 'smtp_encryption' => 'tls', 'smtp_user' => '', 'smtp_pass' => '',
        'tagline_top' => 'Multi-Vendor Marketplace', 'tagline_top2' => 'Shop from Verified Sellers',
        'footer_about' => 'A trusted multi-vendor marketplace in Bangladesh. Shop from multiple verified sellers with confidence.',
        'social_facebook' => '#', 'social_youtube' => '#', 'social_instagram' => '#', 'social_tiktok' => '#',
    ];
    foreach ($defaults as $k => $v) q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, $v]);
    settings_all(true);

    $pages = [
        ['help-support', 'Help & Support', "<h4>How can we help?</h4><p>Browse the questions below or contact our support team.</p><h5>How do I track my order?</h5><p>Use the <a href='track-order.php'>Track Your Order</a> page with your order number and the email or phone number you used at checkout.</p><h5>Which payment methods do you accept?</h5><p>Cash on Delivery, bKash, Nagad and other methods shown at checkout.</p><h5>I am a seller — how do I join?</h5><p>Send a request from the <a href='register.php?role=vendor'>registration page</a>. After the marketplace admin approves it you receive a confirmation email with a link to set your password.</p>"],
        ['return-refund', 'Return & Refund', "<p>You can return most items within 7 days of delivery if they are unused and in the original packaging.</p><ul><li>Contact support with your order number.</li><li>The seller will confirm the return and arrange pickup.</li><li>Refunds are processed after the item is received and checked.</li></ul>"],
        ['privacy-policy', 'Privacy Policy', "<p>We collect only the information needed to process your orders and improve our service. We never sell your personal data. Payment details entered on mobile wallets are handled by the wallet provider.</p>"],
        ['terms-conditions', 'Terms & Conditions', "<p>By using this marketplace you agree to provide accurate information, to pay for the orders you place, and to follow the rules for buyers and sellers. Sellers are responsible for the accuracy of their listings and for fulfilling orders on time.</p>"],
        ['seller-guidelines', 'Seller Guidelines', "<ul><li>List only genuine, legal products with accurate photos and prices.</li><li>Confirm and ship orders within 2 working days.</li><li>The marketplace charges a commission on each delivered item; your rate is shown in your vendor panel.</li><li>Request payouts from your vendor panel once your balance passes the minimum amount.</li></ul>"],
    ];
    foreach ($pages as [$s, $t, $c]) q('INSERT IGNORE INTO pages (slug, title, content) VALUES (?, ?, ?)', [$s, $t, $c]);
}

function seed_admin(string $name, string $email, string $password): int {
    return insert('users', ['role' => 'admin', 'name' => $name, 'email' => strtolower($email), 'password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
}

function seed_demo(): void {
    $cats = [
        // slug => [name, icon, color, parent]
        'electronics' => ['Electronics', 'bi-laptop', '#2563eb', null], 'fashion' => ['Fashion', 'bi-handbag', '#e11d48', null],
        'mobiles' => ['Mobiles & Accessories', 'bi-phone', '#0891b2', null], 'home-living' => ['Home & Living', 'bi-house-heart', '#d97706', null],
        'beauty' => ['Beauty & Personal Care', 'bi-flower1', '#c026d3', null], 'health' => ['Health & Wellness', 'bi-heart-pulse', '#2563eb', null],
        'sports' => ['Sports & Outdoors', 'bi-dribbble', '#16a34a', null], 'books' => ['Books & Stationery', 'bi-book', '#b45309', null],
        'toys-baby' => ['Toys & Baby', 'bi-balloon-heart', '#ea580c', null], 'automotive' => ['Automotive', 'bi-car-front', '#4f46e5', null],
        'smartphones' => ['Smartphones', 'bi-phone-fill', '#2563eb', 'mobiles'], 'laptops' => ['Laptops', 'bi-laptop-fill', '#2563eb', 'electronics'],
        'headphones' => ['Headphones', 'bi-headphones', '#2563eb', 'electronics'], 'smart-watches' => ['Smart Watches', 'bi-smartwatch', '#0f766e', 'electronics'],
        'computer-accessories' => ['Computer Accessories', 'bi-keyboard', '#475569', 'electronics'],
        'mens-fashion' => ["Men's Fashion", 'bi-person-standing', '#1d4ed8', 'fashion'], 'womens-fashion' => ["Women's Fashion", 'bi-person-standing-dress', '#db2777', 'fashion'],
        'home-appliances' => ['Home Appliances', 'bi-cup-hot', '#64748b', 'home-living'], 'furniture' => ['Furniture', 'bi-lamp', '#b45309', 'home-living'],
        'beauty-care' => ['Beauty Care', 'bi-stars', '#c026d3', 'beauty'], 'sports-gear' => ['Sports Gear', 'bi-trophy', '#16a34a', 'sports'],
    ];
    $cid = []; $i = 0;
    foreach ($cats as $slug => [$n, $ic, $col, $par]) {
        $cid[$slug] = insert('categories', ['parent_id' => $par ? $cid[$par] : null, 'name' => $n, 'slug' => $slug, 'icon' => $ic, 'color' => $col, 'sort_order' => ++$i]);
    }
    $brands = ['Sony', 'Apple', 'Samsung', 'ASUS', 'Casio', 'Xiaomi', 'Nike', 'Adidas', 'Logitech', 'Anker', 'Philips', 'Dior', 'Local Brand'];
    $bid = [];
    foreach ($brands as $b) $bid[$b] = insert('brands', ['name' => $b, 'slug' => slugify($b)]);

    $vendors = [
        ['TechWorld Store', 'bi-shop-window', '#2563eb', 'Rahim Uddin', 'techworld@demo.test', 9, 4.9, 2400, 'Dhaka', 1],
        ['Fashion Hub', 'bi-person-arms-up', '#e11d48', 'Nusrat Jahan', 'fashionhub@demo.test', 12, 4.8, 1900, 'Chattogram', 1],
        ['Home Living BD', 'bi-cup-hot', '#0891b2', 'Karim Hossain', 'homeliving@demo.test', 10, 4.7, 3100, 'Dhaka', 1],
        ['Gadget Point', 'bi-truck', '#1e293b', 'Sabbir Ahmed', 'gadgetpoint@demo.test', 8, 4.8, 1600, 'Sylhet', 1],
        ['Beauty Mart', 'bi-flower2', '#db2777', 'Tania Rahman', 'beautymart@demo.test', 12, 4.7, 2200, 'Dhaka', 1],
    ];
    $vid = [];
    foreach ($vendors as $k => [$store, $ic, $col, $owner, $mail, $rate, $ra, $rc, $city]) {
        $uid = insert('users', ['role' => 'vendor', 'name' => $owner, 'email' => $mail, 'phone' => '0171' . rand(1000000, 9999999), 'password_hash' => password_hash('Vendor@123', PASSWORD_DEFAULT), 'city' => $city]);
        $vid[$k] = insert('vendors', ['user_id' => $uid, 'store_name' => $store, 'slug' => slugify($store), 'icon' => $ic, 'color' => $col, 'commission_rate' => $rate,
            'tagline' => 'Trusted seller on ' . site_name(), 'description' => $store . ' offers genuine products with fast delivery and easy returns.', 'city' => $city, 'rating_avg' => $ra, 'rating_count' => $rc,
            'is_featured' => 1, 'payout_method' => 'bkash', 'payout_account' => '01711-000000']);
    }
    // vendor index, name, category, brand, price, sale, cost, stock, featured, flash
    $products = [
        [0, 'Sony WH-CH720N Wireless Headphone', 'headphones', 'Sony', 21990, 12990, 15500, 40, 1, 1], [0, 'Smart Watch Pro (BT Calling)', 'smart-watches', 'Xiaomi', 3990, 2590, 1700, 80, 1, 1],
        [3, 'Wireless Earbuds ANC', 'headphones', 'Anker', 2690, 1890, 1100, 120, 0, 1], [3, 'RGB Mechanical Keyboard', 'computer-accessories', 'Logitech', 4250, 3190, 2300, 60, 1, 1],
        [3, 'Gaming Mouse (High DPI)', 'computer-accessories', 'Logitech', 1590, 1290, 700, 90, 0, 1], [3, 'Power Bank 20000mAh', 'mobiles', 'Anker', 3690, 2390, 1600, 70, 0, 1],
        [0, 'iPhone 15 (128GB)', 'smartphones', 'Apple', 114990, null, 101000, 14, 1, 0], [0, 'ASUS Vivobook 15', 'laptops', 'ASUS', 69990, null, 62000, 18, 1, 0],
        [0, 'Samsung Galaxy A55 (8/256GB)', 'smartphones', 'Samsung', 54990, 51990, 47000, 22, 0, 0], [0, 'Redmi Note 13 (6/128GB)', 'smartphones', 'Xiaomi', 24990, null, 21000, 35, 0, 0],
        [1, "Men's Winter Jacket", 'mens-fashion', 'Local Brand', 3290, null, 1700, 45, 0, 0], [1, 'Women\'s Party Dress', 'womens-fashion', 'Local Brand', 2990, null, 1500, 30, 1, 0],
        [1, "Men's Sports Shoes", 'mens-fashion', 'Nike', 2490, null, 1500, 55, 0, 0], [1, 'Cotton Panjabi (Eid Edition)', 'mens-fashion', 'Local Brand', 1990, 1590, 900, 70, 0, 0],
        [1, 'Embroidered Salwar Kameez', 'womens-fashion', 'Local Brand', 3490, 2990, 1800, 40, 0, 0], [1, 'Adidas Training T-Shirt', 'mens-fashion', 'Adidas', 1490, null, 800, 100, 0, 0],
        [3, 'Casio Analog Watch', 'smart-watches', 'Casio', 2190, null, 1300, 50, 0, 0], [3, 'Laptop Backpack', 'computer-accessories', 'Local Brand', 1790, null, 900, 65, 0, 0],
        [2, 'Smart Blender 1.5L', 'home-appliances', 'Philips', 5290, 4490, 3200, 25, 1, 0], [2, 'Electric Kettle 1.8L', 'home-appliances', 'Philips', 1890, null, 1000, 60, 0, 0],
        [2, 'Wooden Study Chair', 'furniture', 'Local Brand', 7490, 6490, 4300, 15, 0, 0], [2, 'Modern Floor Lamp', 'furniture', 'Local Brand', 3490, null, 1900, 28, 0, 0],
        [2, 'Non-stick Cookware Set (7 pcs)', 'home-appliances', 'Local Brand', 4990, 3990, 2600, 33, 1, 0], [2, 'Memory Foam Pillow', 'home-living', 'Local Brand', 1290, null, 600, 80, 0, 0],
        [4, 'Perfume for Men 100ml', 'beauty-care', 'Dior', 1490, null, 800, 75, 0, 0], [4, 'Vitamin C Face Serum', 'beauty-care', 'Local Brand', 1190, 890, 450, 110, 1, 0],
        [4, 'Hair Dryer 2000W', 'beauty-care', 'Philips', 2490, 1990, 1300, 40, 0, 0], [4, 'Herbal Shampoo 500ml', 'beauty', 'Local Brand', 590, null, 280, 200, 0, 0],
        [4, 'Yoga Mat (6mm)', 'sports-gear', 'Local Brand', 1290, 990, 500, 85, 0, 0], [4, 'Football (Size 5)', 'sports-gear', 'Adidas', 1790, null, 950, 60, 0, 0],
        [4, 'Cricket Bat (English Willow)', 'sports-gear', 'Local Brand', 6990, 5990, 4200, 12, 0, 0], [0, 'Smartphone Tripod Stand', 'mobiles', 'Local Brand', 890, null, 400, 140, 0, 0],
        [3, 'USB-C Fast Charger 65W', 'mobiles', 'Anker', 2490, 1990, 1100, 95, 0, 0], [3, 'Bluetooth Speaker (Waterproof)', 'headphones', 'Sony', 5990, 4990, 3500, 38, 1, 0],
        [2, 'Notebook Set (A5, 5 pcs)', 'books', 'Local Brand', 490, null, 220, 300, 0, 0], [2, 'Kids Building Blocks (250 pcs)', 'toys-baby', 'Local Brand', 1490, 1190, 650, 50, 0, 0],
        [2, 'Car Phone Holder', 'automotive', 'Local Brand', 690, null, 300, 120, 0, 0], [0, 'Blood Pressure Monitor', 'health', 'Local Brand', 3290, 2790, 1900, 26, 0, 0],
    ];
    $pids = [];
    foreach ($products as [$v, $name, $cat, $brand, $price, $sale, $cost, $stock, $feat, $flash]) {
        $r = rand(40, 49) / 10; $rc = rand(40, 1300);
        $pids[] = insert('products', ['vendor_id' => $vid[$v], 'category_id' => $cid[$cat], 'brand_id' => $bid[$brand], 'name' => $name, 'slug' => unique_slug('products', $name), 'sku' => 'SKU' . rand(10000, 99999),
            'short_desc' => 'Genuine ' . strtolower($name) . ' with warranty and fast delivery across Bangladesh.',
            'description' => "<p>$name — quality guaranteed by " . $vendors[$v][0] . ".</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>",
            'price' => $price, 'sale_price' => $sale, 'cost_price' => $cost, 'stock' => $stock, 'status' => 'active', 'is_featured' => $feat, 'is_flash' => $flash,
            'rating_avg' => $r, 'rating_count' => $rc, 'views' => rand(50, 4000), 'created_at' => date('Y-m-d H:i:s', time() - rand(0, 40) * 86400)]);
    }
    // one product waiting for approval, to try the moderation flow
    insert('products', ['vendor_id' => $vid[1], 'category_id' => $cid['womens-fashion'], 'name' => 'Handloom Cotton Saree', 'slug' => 'handloom-cotton-saree', 'short_desc' => 'Pending approval demo product.', 'description' => '<p>Waiting for super admin approval.</p>',
        'price' => 2590, 'cost_price' => 1400, 'stock' => 20, 'status' => 'pending']);

    // customers
    $cust = [];
    foreach (['Ayesha Siddika', 'Mahmudul Hasan', 'Farhana Akter', 'Imran Khan', 'Sumaiya Islam', 'Tanvir Ahmed'] as $i => $n) {
        $em = 'customer' . ($i + 1) . '@demo.test';
        $cust[] = [insert('users', ['role' => 'customer', 'name' => $n, 'email' => $em, 'phone' => '0181' . rand(1000000, 9999999), 'address' => 'House ' . rand(1, 90) . ', Road ' . rand(1, 20) . ', Dhaka', 'city' => 'Dhaka', 'password_hash' => password_hash('Customer@123', PASSWORD_DEFAULT)]), $n, $em];
    }
    // orders spread over the last 60 days
    $pool = all('SELECT p.*, v.commission_rate FROM products p JOIN vendors v ON v.id = p.vendor_id WHERE p.status = \'active\'');
    $methods = ['cod', 'cod', 'cod', 'bkash', 'nagad'];
    for ($n = 0; $n < 90; $n++) {
        $age = rand(0, 58); $ts = time() - $age * 86400 - rand(0, 80000);
        [$cuid, $cn, $cem] = $cust[array_rand($cust)];
        $zone = rand(0, 3) ? 'inside' : 'outside'; $ship = shipping_fee($zone);
        $lines = []; $sub = 0;
        foreach ((array)array_rand($pool, rand(1, 3)) as $pi) { $p = $pool[$pi]; $qty = rand(1, 2); $unit = eff_price($p); $lines[] = [$p, $qty, $unit]; $sub += $unit * $qty; }
        $method = $methods[array_rand($methods)];
        $oid = insert('orders', ['order_no' => new_order_no(), 'customer_id' => $cuid, 'name' => $cn, 'email' => $cem, 'phone' => '01812345678', 'address' => 'House 12, Road 5, Dhanmondi', 'city' => $zone === 'inside' ? 'Dhaka' : 'Rajshahi',
            'zone' => $zone, 'subtotal' => $sub, 'shipping' => $ship, 'discount' => 0, 'total' => $sub + $ship, 'payment_method' => $method, 'payment_status' => 'unpaid', 'status' => 'pending', 'created_at' => date('Y-m-d H:i:s', $ts)]);
        foreach ($lines as [$p, $qty, $unit]) {
            $roll = rand(1, 100);
            if ($age > 9) $st = $roll <= 82 ? 'delivered' : ($roll <= 92 ? 'cancelled' : 'returned');
            elseif ($age > 4) $st = $roll <= 40 ? 'delivered' : ($roll <= 75 ? 'shipped' : 'processing');
            else $st = $roll <= 40 ? 'pending' : ($roll <= 70 ? 'confirmed' : 'processing');
            $line = $unit * $qty; $rate = (float)$p['commission_rate']; $com = round($line * $rate / 100, 2);
            insert('order_items', ['order_id' => $oid, 'product_id' => $p['id'], 'vendor_id' => $p['vendor_id'], 'name' => $p['name'], 'image' => null, 'price' => $unit, 'qty' => $qty, 'cost' => $p['cost_price'],
                'commission_rate' => $rate, 'commission_amount' => $com, 'vendor_earning' => $line - $com, 'status' => $st, 'delivered_at' => $st === 'delivered' ? date('Y-m-d H:i:s', $ts + 3 * 86400) : null, 'created_at' => date('Y-m-d H:i:s', $ts)]);
        }
        insert('order_status_log', ['order_id' => $oid, 'status' => 'pending', 'note' => 'Order placed', 'actor' => 'customer', 'created_at' => date('Y-m-d H:i:s', $ts)]);
        refresh_order_status_silent($oid);
    }
    q("UPDATE products p SET sold_count = (SELECT COALESCE(SUM(qty),0) FROM order_items oi WHERE oi.product_id = p.id AND oi.status NOT IN ('cancelled','returned'))");

    // vendor expenses (so profit & loss shows real numbers, including a loss month for one vendor)
    $cats_exp = ['Marketing', 'Packaging', 'Rent', 'Staff', 'Delivery', 'Utilities'];
    foreach ($vid as $k => $v) {
        for ($j = 0; $j < 10; $j++) {
            $big = ($k === 1 && $j < 3);
            insert('vendor_expenses', ['vendor_id' => $v, 'title' => $cats_exp[$j % 6] . ' cost', 'category' => $cats_exp[$j % 6], 'amount' => $big ? rand(25000, 40000) : rand(1500, 9000), 'expense_date' => date('Y-m-d', time() - rand(0, 55) * 86400)]);
        }
    }
    // reviews
    foreach (array_slice($pids, 0, 14) as $pid) foreach (array_slice($cust, 0, rand(1, 3)) as $c)
        q('INSERT IGNORE INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)', [$pid, $c[0], rand(4, 5), ['Great quality, exactly as described!', 'Fast delivery and well packed.', 'Value for money. Recommended seller.', 'Very happy with this purchase.'][rand(0, 3)]]);
    // keep the headline ratings from the seed values: only recompute where real reviews exist
    // banners
    insert('banners', ['position' => 'hero', 'title' => 'Shop from', 'highlight' => 'Multiple Trusted Sellers at One Place!', 'chips' => 'Wide Seller Network,Secure Payment,Fast Delivery', 'button_text' => 'Shop Now', 'link' => 'shop.php', 'art' => 'bi-headphones,bi-camera,bi-smartwatch', 'bg_from' => '#2563eb', 'bg_to' => '#1e40af', 'sort_order' => 1]);
    insert('banners', ['position' => 'hero', 'title' => 'Flash Sale is live', 'highlight' => 'Up to 40% off top gadgets', 'subtitle' => 'Limited stock from verified sellers.', 'chips' => 'Genuine Products,Easy Returns', 'button_text' => 'See Flash Deals', 'link' => 'shop.php?view=flash', 'art' => 'bi-lightning-charge-fill,bi-phone,bi-battery-charging', 'bg_from' => '#3b82f6', 'bg_to' => '#1d4ed8', 'sort_order' => 2]);
    insert('banners', ['position' => 'hero', 'title' => 'Sell on ' . site_name(), 'highlight' => 'Open your own store today', 'subtitle' => 'Reach thousands of buyers. Simple tools, clear profit reports.', 'button_text' => 'Request to Join', 'link' => 'register.php?role=vendor', 'art' => 'bi-shop,bi-graph-up-arrow,bi-wallet2', 'bg_from' => '#eff6ff', 'bg_to' => '#dbeafe', 'dark_text' => 1, 'sort_order' => 3]);
    insert('banners', ['position' => 'promo', 'title' => 'Fashion', 'highlight' => 'New Collection', 'subtitle' => 'Up to 50% OFF', 'button_text' => 'Shop Now', 'link' => 'shop.php?cat=fashion', 'art' => 'bi-handbag,bi-person-standing-dress', 'bg_from' => '#fde4e8', 'bg_to' => '#f9c5d1', 'dark_text' => 1, 'sort_order' => 1]);
    insert('banners', ['position' => 'promo', 'title' => 'Latest Gadgets', 'highlight' => '& Electronics', 'subtitle' => 'Up to 40% OFF', 'button_text' => 'Shop Now', 'link' => 'shop.php?cat=electronics', 'art' => 'bi-laptop,bi-headphones', 'bg_from' => '#dbeafe', 'bg_to' => '#bfdbfe', 'dark_text' => 1, 'sort_order' => 2]);
    // coupons
    insert('coupons', ['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'min_order' => 1000, 'max_discount' => 500, 'usage_limit' => 500, 'expires_at' => date('Y-m-d', time() + 90 * 86400)]);
    insert('coupons', ['code' => 'SAVE200', 'type' => 'fixed', 'value' => 200, 'min_order' => 2500, 'expires_at' => date('Y-m-d', time() + 60 * 86400)]);
    // a pending seller application so the approval workflow can be tried straight away
    insert('vendor_applications', ['ref' => 'APP-DEMO01', 'owner_name' => 'Shamim Reza', 'email' => 'shamim.reza@demo.test', 'phone' => '01755000111', 'store_name' => 'Reza Electronics', 'category_interest' => 'Electronics, Mobiles',
        'address' => 'Mirpur 10, Dhaka', 'city' => 'Dhaka', 'description' => 'We sell genuine mobile accessories and small electronics. 5 years of offline retail experience.']);
    foreach (['newsfan@demo.test', 'shopper@demo.test'] as $em) q('INSERT IGNORE INTO newsletter (email) VALUES (?)', [$em]);
}

/** Same as refresh_order_status() but without sending emails (used while seeding) */
function refresh_order_status_silent(int $oid): void {
    $st = array_column(all('SELECT status FROM order_items WHERE order_id = ?', [$oid]), 'status');
    $live = array_values(array_filter($st, fn($s) => !in_array($s, ['cancelled', 'returned'])));
    if (!$live) $status = 'cancelled'; elseif (!array_diff($live, ['delivered'])) $status = 'completed';
    elseif (array_intersect($live, ['shipped', 'delivered'])) $status = 'shipped'; elseif (array_intersect($live, ['confirmed', 'processing'])) $status = 'processing'; else $status = 'pending';
    $o = one('SELECT payment_method FROM orders WHERE id = ?', [$oid]);
    $upd = ['status' => $status];
    if ($status === 'completed' && $o['payment_method'] === 'cod') $upd['payment_status'] = 'paid';
    if ($status === 'completed' && $o['payment_method'] !== 'cod') $upd['payment_status'] = 'paid';
    update('orders', $upd, 'id = ?', [$oid]);
}
