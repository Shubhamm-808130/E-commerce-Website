<?php
include_once __DIR__ . '/../config/ai_config.php';

/**
 * Communicates with Google Gemini API using native cURL.
 * Passes API Key via X-goog-api-key HTTP header.
 * Returns the text response on success, or null on failure.
 */
function callGeminiAPI(string $prompt, string $systemInstruction = '')
{
  if (!defined('GEMINI_API_KEY') || empty(GEMINI_API_KEY) || GEMINI_API_KEY === 'YOUR_FREE_GEMINI_API_KEY_HERE') {
    return null;
  }

  // Use the official recommended model alias from Google AI Studio cURL quickstart
  $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';

  $payload = [
    'contents' => [
      [
        'parts' => [
          ['text' => $prompt]
        ]
      ]
    ],
    'generationConfig' => [
      'temperature' => 0.3,
      'maxOutputTokens' => 2048
    ]
  ];

  if (!empty($systemInstruction)) {
    $payload['systemInstruction'] = [
      'parts' => [
        ['text' => $systemInstruction]
      ]
    ];
  }

  $jsonData = json_encode($payload);

  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
  curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-goog-api-key: ' . GEMINI_API_KEY // Pass key securely in header
  ]);
  curl_setopt($ch, CURLOPT_TIMEOUT, 8); 
  curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Prevent SSL connection failure on local XAMPP/Windows

  $response = curl_exec($ch);
  $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $err = curl_error($ch);
  curl_close($ch);

  if ($httpCode !== 200 || !$response) {
    if (defined('STDIN')) {
      echo "[DEBUG] callGeminiAPI failed. HTTP Code: $httpCode. cURL Error: $err. Response: $response\n";
    }
    return null; // Graceful fallback
  }

  $responseData = json_decode($response, true);

  // Extract output text from Gemini response structure
  if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
    return trim($responseData['candidates'][0]['content']['parts'][0]['text']);
  }

  if (defined('STDIN')) {
    echo "[DEBUG] callGeminiAPI response structure did not match. Raw Response: $response\n";
  }
  return null;
}
?>
