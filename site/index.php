<?php
/**
 * IACA website: every request that isn't a real file comes here (see .htaccess).
 * The site code lives in the app/ folder, which visitors cannot open directly.
 */
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/routes.php';
