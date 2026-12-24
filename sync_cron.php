<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/InventorySync.php';

try {
    $db   = getDbConnection();
    $sync = new InventorySync($db);

    // $sync->fetchMarketplaceFeed()
    $sampleFeed = [
        ['sku' => 'CISCO-2960X-48', 'title' => 'Cisco Catalyst 2960-X 48 Port Switch', 'qty' => 15, 'price' => 425.00],
        ['sku' => 'MERAKI-MR46-HW', 'title' => 'Cisco Meraki MR46 Wi-Fi 6 Access Point', 'qty' => 9,  'price' => 580.50],
    ];

    foreach ($sampleFeed as $item) {
        $sync->upsertProduct($item);
    }

    echo "Inventory sync completed successfully.\n";
} catch (Throwable $e) {
    error_log('[InventorySyncCron] ' . $e->getMessage());
    exit(1);
}
