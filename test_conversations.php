<?php
/**
 * Test script for Conversations API
 * Usage: php test_conversations.php
 */

echo "=== Testing Conversations API ===\n\n";

// Test 1: Start a conversation
echo "1. Testing POST /api/conversations/start\n";
$url = "http://localhost:8000/api/conversations/start";
$data = [
    'visitor_name' => 'Test User',
    'visitor_contact' => 'test@example.com'
];
$response = makeRequest($url, 'POST', $data);
echo "Response: " . json_encode($response, JSON_PRETTY_PRINT) . "\n\n";

if (isset($response['id'])) {
    $conversationId = $response['id'];
    $token = $response['token'] ?? null;

    // Test 2: Send a message
    echo "2. Testing POST /api/conversations/{$conversationId}/message\n";
    $url = "http://localhost:8000/api/conversations/{$conversationId}/message";
    $data = [
        'message' => 'Hello, this is a test message',
        'sender_name' => 'Test User'
    ];
    $response = makeRequest($url, 'POST', $data);
    echo "Response: " . json_encode($response, JSON_PRETTY_PRINT) . "\n\n";

    // Test 3: Get conversation by token
    if ($token) {
        echo "3. Testing GET /api/conversations/{$token}\n";
        $url = "http://localhost:8000/api/conversations/{$token}";
        $response = makeRequest($url, 'GET', null);
        echo "Response: " . json_encode($response, JSON_PRETTY_PRINT) . "\n\n";
    }
}

function makeRequest($url, $method = 'GET', $data = null) {
    $options = [
        'http' => [
            'method' => $method,
            'header' => "Content-Type: application/json\r\nAccept: application/json\r\n",
            'timeout' => 5
        ]
    ];

    if ($data && ($method === 'POST' || $method === 'PATCH')) {
        $options['http']['content'] = json_encode($data);
    }

    try {
        $context = stream_context_create($options);
        $response = @file_get_contents($url, false, $context);
        return json_decode($response, true);
    } catch (Exception $e) {
        return ['error' => $e->getMessage()];
    }
}

echo "=== Test Complete ===\n";
?>
