<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

http_response_code(200);
echo json_encode([
    'application' => 'Magento AI Agent Host',
    'status' => 'scaffold',
    'message' => 'Agent endpoint will be implemented in the next lesson.'
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
