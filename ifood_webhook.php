<?php
// ifood_webhook.php
file_put_contents("logs/ifood_webhook_" . date("Ymd_His") . ".txt", json_encode([
    'headers' => getallheaders(),
    'body' => file_get_contents("php://input")
], JSON_PRETTY_PRINT));

http_response_code(200); // Confirma recebimento
echo "ok";
