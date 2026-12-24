\# Plain PHP \& MySQLi Inventory Sync



A lightweight, framework-free PHP 8+ and MariaDB/MySQLi integration service designed to synchronize marketplace inventory feeds (e.g., Shopify, Amazon, eBay) into a relational database safely and reliably via scheduled cron jobs.



\## Key Engineering Highlights



\* \*\*Zero-Framework Architecture:\*\* Built in clean, strict-typed Plain PHP (`declare(strict\_types=1)`) using native `mysqli` and `cURL` extensions for minimal overhead and maximum portability.

\* \*\*SQL Injection Protection:\*\* All database reads and writes strictly use `mysqli` prepared statements (`prepare` / `bind\_param`).

\* \*\*Atomic Transactions:\*\* Uses explicit `begin\_transaction()`, `commit()`, and `rollback()` blocks so failed API payloads or database errors never leave partial or corrupted inventory counts.

\* \*\*Audit Logging:\*\* Every SKU sync attempt is recorded in a dedicated `sync\_logs` table with `SUCCESS` or `ERROR` status details for quick debugging.

\* \*\*Environment-Based Configuration:\*\* Database credentials are read via `getenv()` rather than hardcoded in source files.



\## Project Structure



```text

php-inventory-sync/

├── schema.sql          # Database \& table definitions (products, sync\_logs)

├── db.php              # Strict MySQLi connection helper using environment variables

├── InventorySync.php   # Core REST API cURL client, validation, and transactional upsert logic

├── sync\_cron.php       # CLI entry point for scheduled cron execution

└── README.md           # Project documentation

```



\## Setup \& Usage



1\. \*\*Import the Database Schema:\*\*

&#x20;  ```bash

&#x20;  mysql -u root -p < schema.sql

&#x20;  ```



2\. \*\*Configure Environment Variables:\*\*

&#x20;  ```bash

&#x20;  export DB\_HOST="127.0.0.1"

&#x20;  export DB\_USER="your\_db\_user"

&#x20;  export DB\_PASS="your\_db\_password"

&#x20;  export DB\_NAME="inventory\_demo"

&#x20;  ```



3\. \*\*Run the Sync Script (CLI / Cron):\*\*

&#x20;  ```bash

&#x20;  php sync\_cron.php

&#x20;  ```



