<?php
header('Content-Type: application/json');

if (!isset($_FILES['pdf'])) {
  echo json_encode(['error' => 'Tidak ada file yang diunggah']);
  exit;
}

$tmp = $_FILES['pdf']['tmp_name'];
$name = $_FILES['pdf']['name'];

// contoh proses ringkasan (dummy)
sleep(2); // simulasi delay
$summary = "Ini ringkasan singkat dari file <b>$name</b>. (Contoh hasil AI)";

echo json_encode(['summary' => $summary]);
