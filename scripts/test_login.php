<?php
$base = 'http://127.0.0.1:8000';
$login_html = @file_get_contents($base . '/login');
if ($login_html === false) {
    echo "Failed to GET login page\n";
    exit(1);
}
if (!preg_match('/name="_token" value="([^"]+)"/', $login_html, $m)) {
    echo "CSRF token not found\n";
    exit(1);
}
$token = $m[1];
$headers = @get_headers($base . '/login', 1);
$cookies = '';
if ($headers !== false && isset($headers['Set-Cookie'])) {
    $sc = $headers['Set-Cookie'];
    if (is_array($sc)) {
        $parts = array_map(function($c){ return preg_replace('/;.*$/', '', $c); }, $sc);
        $cookies = implode('; ', $parts);
    } else {
        $cookies = preg_replace('/;.*$/', '', $sc);
    }
}
$post = http_build_query(['_token' => $token, 'email' => 'test@example.com', 'password' => 'password']);
$opts = ['http' => ['method' => 'POST', 'header' => "Content-Type: application/x-www-form-urlencoded\r\nCookie: $cookies\r\nAccept: text/html\r\n", 'content' => $post, 'ignore_errors' => true]];
$context = stream_context_create($opts);
$result = @file_get_contents($base . '/login', false, $context);
$meta = isset($http_response_header) ? implode("\n", $http_response_header) : '';
echo "--- RESPONSE HEADERS ---\n" . $meta . "\n\n";
echo "--- RESPONSE BODY START ---\n";
echo substr($result, 0, 2000);
echo "\n--- RESPONSE BODY END ---\n";
