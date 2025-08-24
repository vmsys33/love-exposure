<?php
// Set the content type to JSON
header('Content-Type: application/json');

// Instructions for the user:
// 1. Replace the following with your actual AI API key.
$apiKey = 'YOUR_API_KEY_HERE';
// 2. Replace this URL with the API endpoint of your chosen AI service.
$apiUrl = 'https://api.example.com/v1/chat/completions';

// Get the user's message from the POST request
$data = json_decode(file_get_contents('php://input'), true);
$userMessage = $data['message'];

if (empty($userMessage)) {
    echo json_encode(['reply' => 'Please enter a message.']);
    exit;
}

// --- IMPORTANT ---
// The following is a MOCK API call.
// You will need to replace this with the actual API call to your AI service.
// This example simulates a response.
// For a real implementation, you would use cURL to send a request to the AI service.

// MOCK RESPONSE
$botReply = "This is a mock response. To connect to a real AI, you need to edit chatbot.php and add your API key and endpoint URL.";

// In a real scenario, you would structure your data according to your AI provider's documentation.
// For example, for OpenAI, the request body might look like this:
/*
$postData = [
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        ['role' => 'user', 'content' => $userMessage]
    ]
];

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$botReply = $result['choices'][0]['message']['content'];
*/


// Return the mock response as JSON
echo json_encode(['reply' => $botReply]);
?>
