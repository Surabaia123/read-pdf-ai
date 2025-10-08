<?php
session_start();
require 'vendor/autoload.php';
use Smalot\PdfParser\Parser;

$config = require 'config.php';
$apiKey = $config['api_key'];
$baseUrl = $config['base_url'];

// Simpan konteks percakapan di session
if (!isset($_SESSION['chat_context'])) {
  $_SESSION['chat_context'] = [];
}

// === Fungsi panggil Gemini ===
function callGeminiAPI($prompt, $apiKey, $baseUrl) {
  $data = [
    "contents" => [
      ["role" => "user", "parts" => [["text" => $prompt]]]
    ]
  ];

  $ch = curl_init($baseUrl . "?key=" . $apiKey);
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data)
  ]);
  $response = curl_exec($ch);
  $error = curl_error($ch);
  curl_close($ch);

  if ($error) return "⚠️ Koneksi gagal: $error";
  $result = json_decode($response, true);
  return $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Tidak ada respon dari AI.';
}

// === Upload PDF ===
if (isset($_FILES['pdf'])) {
  $file = $_FILES['pdf']['tmp_name'];
  $parser = new Parser();
  $pdf = $parser->parseFile($file);
  $text = substr($pdf->getText(), 0, 7000);

  $prompt = "Ringkas isi dokumen berikut secara padat:\n\n" . $text;
  $reply = callGeminiAPI($prompt, $apiKey, $baseUrl);

  // simpan ke konteks agar bisa ditanya lagi
  $_SESSION['chat_context'][] = ['role' => 'system', 'content' => $reply];

  echo json_encode(['reply' => $reply]);
  exit;
}

// === Chat user ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $input = json_decode(file_get_contents('php://input'), true);
  $message = trim($input['message'] ?? '');

  $context = "";
  foreach ($_SESSION['chat_context'] as $ctx) {
    $context .= $ctx['role'] . ": " . $ctx['content'] . "\n";
  }

  $prompt = $context . "\nUser: " . $message;
  $reply = callGeminiAPI($prompt, $apiKey, $baseUrl);

  $_SESSION['chat_context'][] = ['role' => 'user', 'content' => $message];
  $_SESSION['chat_context'][] = ['role' => 'ai', 'content' => $reply];

  echo json_encode(['reply' => $reply]);
  exit;
}

// === Reset chat ===
if (isset($_POST['reset'])) {
  $_SESSION['chat_context'] = [];
  echo json_encode(['reply' => '👋 Chat telah direset.']);
  exit;
}
