<?php
require __DIR__.'/../vendor/autoload.php';

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Dotenv;

// Load .env
$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$apiKey = $_ENV['GROQ_API_KEY'];

echo "Testing Groq API Connection...\n";
echo "API Key starts with: " . substr($apiKey, 0, 7) . "...\n";

// Use curl directly or a simple file_get_contents since we are outside the Laravel container here if we run as a standalone script, 
// but we want to test the Laravel Http facade if possible.
// Actually, let's just use a simple curl to be safe and independent.

$url = 'https://api.groq.com/openai/v1/chat/completions';
$data = [
    'model' => 'llama3-8b-8192',
    'messages' => [
        ['role' => 'user', 'content' => 'Say "Groq is working!"']
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $apiKey,
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $result = json_decode($response, true);
    echo "\nSUCCESS! Response from Groq:\n";
    echo $result['choices'][0]['message']['content'] . "\n";
} else {
    echo "\nFAILED! HTTP Code: $httpCode\n";
    echo "Response: $response\n";
}
