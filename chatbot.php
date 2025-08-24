<?php
// Set the content type to JSON
header('Content-Type: application/json');

// --- Custom Knowledge Base Functions ---

/**
 * Searches for a query in text files within the custom_data directory.
 * @param string $query The user's message to search for.
 * @return string A string containing the content of all matching files.
 */
function getContextFromFiles($query) {
    $context = '';
    $dataDir = __DIR__ . '/custom_data/';
    $files = glob($dataDir . '*.txt');

    if (empty($query) || empty($files)) {
        return $context;
    }

    foreach ($files as $file) {
        $content = file_get_contents($file);
        // Use case-insensitive search
        if (stripos($content, $query) !== false) {
            $context .= "---\n";
            $context .= "Source: " . basename($file) . "\n";
            $context .= $content . "\n";
        }
    }

    return $context;
}

// --- End Custom Functions ---

// --- Database Helper ---
require_once 'database_helper.php';
// --- End Database Helper ---

// Google AI API Configuration
$apiKey = 'AIzaSyDnZ0FYhbTI20V72-zJ8KfYB_qV3p_zy-o';
$apiUrl = 'https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash:generateContent';

// Get the user's message from the POST request
$data = json_decode(file_get_contents('php://input'), true);
$userMessage = $data['message'];

if (empty($userMessage)) {
    echo json_encode(['reply' => 'Please enter a message.']);
    exit;
}

// --- Prepare the prompt for the AI ---

$prompt = '';

// Check if the user wants to query the database
if (strncasecmp($userMessage, 'SQL:', 4) === 0) {
    $sqlQuery = trim(substr($userMessage, 4));

    if (empty($sqlQuery)) {
        $botReply = "It looks like you want to run a SQL query, but you haven't provided one. Please provide a query after 'SQL:'.";
        echo json_encode(['reply' => $botReply]);
        exit;
    }

    $dbResult = queryDatabase($sqlQuery);

    if ($dbResult['success']) {
        $formattedResults = formatDbResults($dbResult['data']);
        $prompt = "The user executed the following SQL query:\n`" . $sqlQuery . "`\n\nThe query returned these results:\n" . $formattedResults . "\n\nPlease describe the results in a clear, natural way. If the query was to change data (INSERT, UPDATE, DELETE), simply state that the query was executed.";
    } else {
        // If the query fails, we can send the error back directly or ask the AI to interpret it.
        // For security and simplicity, we'll send a generic error to the user and log the real error.
        error_log($dbResult['error']); // Log the actual error for debugging
        $botReply = "Sorry, there was an error executing your SQL query. Please check the syntax and try again.";
        echo json_encode(['reply' => $botReply]);
        exit;
    }

} else {
    // If not a SQL query, use the text file context search
    $context = getContextFromFiles($userMessage);
    $prompt = $userMessage; // Default prompt
    if (!empty($context)) {
        $prompt = "Based on the following information:\n" . $context . "\nPlease answer the user's question: " . $userMessage;
    }
}

// Prepare the request data for Google AI API
$postData = [
    'contents' => [
        [
            'parts' => [
                [
                    'text' => $prompt // Use the potentially augmented prompt
                ]
            ]
        ]
    ],
    'generationConfig' => [
        'temperature' => 0.7,
        'topK' => 40,
        'topP' => 0.95,
        'maxOutputTokens' => 1024,
    ]
];

// Make the API call to Google AI
$ch = curl_init($apiUrl . '?key=' . $apiKey);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $result = json_decode($response, true);
    
    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        $botReply = $result['candidates'][0]['content']['parts'][0]['text'];
    } else {
        $botReply = 'Sorry, I received an unexpected response format from the AI service.';
    }
} else {
    // Handle API errors
    $errorData = json_decode($response, true);
    if (isset($errorData['error']['message'])) {
        $botReply = 'AI Service Error: ' . $errorData['error']['message'];
    } else {
        $botReply = 'Sorry, there was an error connecting to the AI service. Please try again.';
    }
}

// Return the response as JSON
echo json_encode(['reply' => $botReply]);
?>
