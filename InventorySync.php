<?php
declare(strict_types=1);

class InventorySync
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /**
     *(cURL + JSON)
     */
    public function fetchMarketplaceFeed(string $apiUrl, string $apiToken): array
    {
        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $apiToken,
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($response === false || $httpCode !== 200) {
            throw new RuntimeException("API request failed (HTTP {$httpCode}): {$curlErr}");
        }

        $data = json_decode($response, true);
        if (!is_array($data)) {
            throw new RuntimeException('Invalid JSON payload received from marketplace API.');
        }

        return $data;
    }

    /**
     *
     */
    public function upsertProduct(array $item): void
    {
        $sku   = trim((string)($item['sku'] ?? ''));
        $title = trim((string)($item['title'] ?? ''));
        $qty   = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);
        $price = filter_var($item['price'] ?? null, FILTER_VALIDATE_FLOAT);

        if ($sku === '' || $title === '' || $qty === false || $qty < 0 || $price === false || $price < 0) {
            throw new InvalidArgumentException("Invalid product payload for SKU: {$sku}");
        }

        $this->db->begin_transaction();

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO products (sku, title, stock_qty, price)
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                    title = VALUES(title),
                    stock_qty = VALUES(stock_qty),
                    price = VALUES(price)"
            );
            $stmt->bind_param('ssid', $sku, $title, $qty, $price);
            $stmt->execute();
            $stmt->close();

            $this->writeLog($sku, 'SUCCESS', "Synced qty={$qty}, price={$price}");
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            $this->writeLog($sku, 'ERROR', $e->getMessage());
            throw $e;
        }
    }

    private function writeLog(string $sku, string $status, string $message): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO sync_logs (sku, status, message) VALUES (?, ?, ?)"
        );
        $stmt->bind_param('sss', $sku, $status, $message);
        $stmt->execute();
        $stmt->close();
    }
}
