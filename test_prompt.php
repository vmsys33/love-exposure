<?php
// Test script for verifying prompt generation

// Include the necessary functions and helpers
require_once 'chatbot.php';

echo "--- Testing Text File RAG ---\n";

// --- Test Case 1: A query that should match the text file ---
$userMessage1 = 'How much is the TurboWidget 5000';
echo "User Message: " . $userMessage1 . "\n";

$context1 = getContextFromFiles($userMessage1);
$prompt1 = $userMessage1;
if (!empty($context1)) {
    $prompt1 = "Based on the following information:\n" . $context1 . "\nPlease answer the user's question: " . $userMessage1;
}

echo "Generated Prompt:\n" . $prompt1 . "\n\n";


// --- Test Case 2: A query that should NOT match ---
$userMessage2 = 'Tell me about the weather';
echo "--- Testing a non-matching query ---\n";
echo "User Message: " . $userMessage2 . "\n";

$context2 = getContextFromFiles($userMessage2);
$prompt2 = $userMessage2;
if (!empty($context2)) {
    $prompt2 = "Based on the following information:\n" . $context2 . "\nPlease answer the user's question: " . $userMessage2;
}
echo "Generated Prompt:\n" . $prompt2 . "\n";

?>
