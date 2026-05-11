<?php
function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

$code_verifier = bin2hex(random_bytes(64)); // 128 chars
$code_challenge = base64url_encode(hash('sha256', $code_verifier, true));

echo "code_verifier: " . $code_verifier . "\n";
echo "code_challenge: " . $code_challenge . "\n";
?>
