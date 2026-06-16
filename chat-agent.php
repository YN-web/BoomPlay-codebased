<?php
session_start();
header('Content-Type: application/json');

// 🔒 SECURITY CHECK
if (!isset($_SESSION['user_email'])) {
    echo json_encode(['error' => 'Authentication required. Log into BoomPlay first.']);
    exit();
}

// 🔑 CONFIGURATION: Your secure token and the updated production endpoint model string
$api_key = "AQ.Ab8RN6K7p5y6g5tpTXCizv-CgqKsg1hREfu5d-4yNzfNgJIrOA"; 
$api_url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";

// Read the raw JSON message arriving from our frontend JavaScript
$input_data = json_decode(file_get_contents('php://input'), true);
$user_message = isset($input_data['message']) ? trim($input_data['message']) : '';

if (empty($user_message)) {
    echo json_encode(['error' => 'Message field cannot be blank.']);
    exit();
}

// 🎓 SYSTEM PROMPT: Instructs the AI how to represent BoomPlay Store 1886
$system_instruction = "You are the official AI Audio Concierge for 'BoomPlay Store 1886', an elite, high-fidelity acoustic e-commerce platform. "
                    . "Your tone must be highly sophisticated, tech-savvy, and elite. You specialize in luxury headphones, vinyl players, and studio monitors. "
                    . "If the user asks about system architecture, explain proudly that our system features a custom multi-container Docker platform with an integrated CI/CD pipeline via GitHub Actions. "
                    . "If they want to submit a critique, guide them politely to navigate to our 'feedback.php' file dashboard. Always keep answers concise and professional.";

// Structure the request payload precisely for the Google Gemini API architecture
$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => $user_message]
            ]
        ]
    ],
    "systemInstruction" => [
        "parts" => [
            ["text" => $system_instruction]
        ]
    ],
    "generationConfig" => [
        "temperature" => 1.0, // Optimized temperature configuration for generation constraints
        "maxOutputTokens" => 300
    ]
];

// Initialize cURL to perform the remote API handshake securely
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'x-goog-api-key: ' . $api_key // Authentication key header
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(['reply' => 'Network error connecting to API: ' . curl_error($ch)]);
    curl_close($ch);
    exit();
}

curl_close($ch);

// Parse the response coming from Gemini
$response_data = json_decode($response, true);

if (isset($response_data['error'])) {
    echo json_encode(['reply' => 'Google API Error: ' . $response_data['error']['message']]);
    exit();
}

if (isset($response_data['candidates'][0]['content']['parts'][0]['text'])) {
    $ai_reply = $response_data['candidates'][0]['content']['parts'][0]['text'];
    echo json_encode(['reply' => $ai_reply]);
} else {
    echo json_encode(['reply' => "Raw Response Check: " . substr(strip_tags($response), 0, 150)]);
}
?>