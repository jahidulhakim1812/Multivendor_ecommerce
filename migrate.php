<?php
if(PHP_SAPI !== 'cli') {http_response_code(404);exit;}
require __DIR__.'/config.php';
$orderCustomerId = $conn->query("SHOW COLUMNS FROM orders LIKE 'customer_id'")->fetch_assoc();
if ($orderCustomerId && $orderCustomerId['Null'] !== 'YES') {
    $conn->query('ALTER TABLE orders MODIFY customer_id INT NULL');
}
$columns=['products'=>['active'=>'TINYINT NOT NULL DEFAULT 1','unit_cost'=>'DECIMAL(10,2) NOT NULL DEFAULT 0','is_featured'=>'TINYINT NOT NULL DEFAULT 0','is_flash_sale'=>'TINYINT NOT NULL DEFAULT 0','sale_price'=>'DECIMAL(10,2) DEFAULT NULL'],'users'=>['commission_rate'=>'DECIMAL(5,2) NOT NULL DEFAULT 10','phone'=>'VARCHAR(30) DEFAULT NULL','address'=>'TEXT DEFAULT NULL','nid_front'=>'VARCHAR(255) DEFAULT NULL','nid_back'=>'VARCHAR(255) DEFAULT NULL'],'order_items'=>['unit_cost'=>'DECIMAL(10,2) DEFAULT NULL','commission_rate'=>'DECIMAL(5,2) DEFAULT NULL'],'categories'=>['image'=>'VARCHAR(255) DEFAULT NULL']];
foreach($columns as $table=>$cols) foreach($cols as $name=>$definition) {if(!$conn->query("SHOW COLUMNS FROM `$table` LIKE '$name'")->num_rows) $conn->query("ALTER TABLE `$table` ADD COLUMN `$name` $definition");}
foreach(explode(";",file_get_contents(__DIR__.'/multivendor_shop.sql')) as $sql) {if(preg_match('/^\s*CREATE TABLE (approval_mail_log|vendor_expenses|wishlists|reviews|payouts)\s/i',$sql)) $conn->query(preg_replace('/CREATE TABLE /i','CREATE TABLE IF NOT EXISTS ',$sql,1));}
echo "Migration complete.\n";
