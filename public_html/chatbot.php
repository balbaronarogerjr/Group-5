<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = strtolower(trim($input['message'] ?? ''));

// Simple rule-based chatbot responses
$responses = [
    'hello' => 'Hi there! How can I help you today?',
    'how are you' => 'I am a chatbot, always ready to help!',
    'what is your name' => 'I am your school chatbot assistant.',
    'bye' => 'Goodbye! Have a nice day!',
];

// Default reply if nothing matches
$reply = "Sorry, I don't understand that. Can you try asking something else?";

// Find matching response
foreach ($responses as $key => $response) {
    if (strpos($userMessage, $key) !== false) {
        $reply = $response;
        break;
    }
}

echo json_encode(['reply' => $reply]);
