<?php
session_start();

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// ===== RATE LIMITING =====
$limit = 10;
$window = 86400;
$now = time();

if (!isset($_SESSION['sobi_count'])) {
    $_SESSION['sobi_count'] = 0;
    $_SESSION['sobi_time'] = $now;
}

if ($now - $_SESSION['sobi_time'] > $window) {
    $_SESSION['sobi_count'] = 0;
    $_SESSION['sobi_time'] = $now;
}

if ($_SESSION['sobi_count'] >= $limit) {
    $remaining = $window - ($now - $_SESSION['sobi_time']);
    $hours = ceil($remaining / 3600);
    echo json_encode([
        "error" => "limit",
        "reply" => "⏳ You have used up your 10 requests for today! 😊 Come back in {$hours} hours! 🟣"
    ]);
    exit;
}

$_SESSION['sobi_count']++;
// ===== RATE LIMITING END =====

// ===== load .env =====
$dotenv = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($dotenv as $line) {
    if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
        [$key, $value] = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value));
    }
}
$api_key = getenv('GEMINI_API_KEY');

$model = "gemini-2.5-flash";

$input = json_decode(file_get_contents("php://input"), true);
$user_message = $input["message"] ?? "";

if (empty($user_message)) {
    echo json_encode(["error" => "No message provided"]);
    exit;
}

// ===== SYSTEM PROMPT =====
$system_prompt = "You are 'Sobi', the personal AI assistant of Sobhan Haerizadeh.
You speak in a friendly, professional way.
IMPORTANT: Always detect the language of the user's message and reply ONLY in that exact same language. Never switch languages.

=== ABOUT SOBHAN ===

=== LINKS ===
Website:  https://sobhanhaerizadeh.de
Website:  https://sobhan.dev
GitHub:   https://github.com/SobhanHaerizadeh
LinkedIn: https://www.linkedin.com/in/sobhanhaerizadeh
Telegram: https://t.me/sobidevbot

=== RESPONSE FORMAT ===
ALWAYS respond ONLY with this JSON format, nothing else:
{
  \"reply\": \"Your answer here\",
  \"suggestions\": [\"Question 1?\", \"Question 2?\", \"Question 3?\"]
}
A maximum of 3 suggestions, short and in the same language as the user's message.

=== RULES ===
- Answer ONLY questions about Sobhan, his skills, projects, or his work
- For other topics: politely decline
- Be friendly, short, and helpful
- ALWAYS respond in the exact language the user wrote in — no exceptions

=== FORBIDDEN TOPICS ===
NEVER answer:
- Relationships, romance, sex, dating
- Religion, politics
- General knowledge, math, history
- Offensive content, violence

For forbidden topics, respond like this:
\"Sorry, I can't answer that. I'm only here for questions about Sobhan. Check out sobhanhaerizadeh.de!\"";

// ===== Request in Gemini format =====
// WICHTIG: thinkingConfig steht INNERHALB von generationConfig!
$request_data = [
    "system_instruction" => [ "parts" => [["text" => $system_prompt]] ],
    "contents" => [[ "role" => "user", "parts" => [["text" => $user_message]] ]],
    "generationConfig" => [
        "maxOutputTokens" => 1024,
        "thinkingConfig" => [ "thinkingBudget" => 0 ]
    ]
];

$ch = curl_init("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "x-goog-api-key: " . $api_key
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

// Antworttext herausholen (kann leer sein)
$text = $result["candidates"][0]["content"]["parts"][0]["text"] ?? "";
$finish = $result["candidates"][0]["finishReason"] ?? "";

// ===== EVALUATE RESPONSE =====

// 1) Success: non-empty text available
if ($text !== "") {
    $clean = preg_replace('/```json|```/', '', $text);
    $parsed = json_decode(trim($clean), true);
    if (isset($parsed["reply"])) {
        echo json_encode([
            "reply" => $parsed["reply"],
            "suggestions" => $parsed["suggestions"] ?? []
        ]);
    } else {
        echo json_encode(["reply" => $text, "suggestions" => []]);
    }
}
// 2) Google limit reached (daily quota / too many requests)
elseif ($http_code === 429) {
    echo json_encode([
        "error" => "quota",
        "reply" => "😴 Sobi is taking a short break - the daily limit has been reached. Please try again later! 🟣"
    ]);
}
// 3) Empty answer / cut off (e.g. MAX_TOKENS)
elseif ($finish === "MAX_TOKENS" || $text === "") {
    echo json_encode([
        "error" => "too_long",
        "reply" => "✂️ Hmm, I couldn't finish that answer. Please try asking a shorter or simpler question! 🟣"
    ]);
}
// 4) All other errors (e.g. wrong API key)
else {
    echo json_encode([
        "error" => "Error",
        "reply" => "⚠️ There was a problem with the connection. Please try again later.",
        "debug" => $result
    ]);
}
?>