<?php
header('Content-Type: application/json; charset=utf-8');

if (!isset($_GET['room'])) {
    echo json_encode(["error" => "Brak numeru sali"]);
    exit;
}

$room = trim($_GET['room']);

$roomsFile = "rooms_category.txt";
$howFile = (isset($_GET['accessible']) && isset($_GET['accessible']) && $_GET['accessible'] === "1")
    ? "HowToGetInw.txt"
    : "HowToGet.txt";

if (!file_exists($roomsFile) || !file_exists($howFile)) {
    echo json_encode(["error" => "Brak plików konfiguracyjnych"]);
    exit;
}

// ===== 1. znajdź kategorię =====
$category = null;

foreach (file($roomsFile) as $line) {
    $line = trim($line);
    if ($line === "") continue;

    $parts = explode(";", $line);
    if (count($parts) < 2) continue;

    // NOWE: lista sal oddzielona przecinkami
    $roomsList = array_map('trim', explode(",", $parts[0]));

    if (in_array($room, $roomsList)) {
        $category = trim($parts[1]);
        break;
    }
}

if (!$category) {
    echo json_encode(["error" => "Nie znaleziono kategorii sali"]);
    exit;
}

// ===== 2. znajdź instrukcje =====
$instructions = [];
$currentCategory = null;

foreach (file($howFile) as $line) {
    $line = rtrim($line);

    // wykrycie nowej kategorii (np. 0A;)
    if (preg_match('/^(.+);$/', $line, $matches)) {
       $currentCategory = trim($matches[1]);
        continue;
    }

    // jeśli jesteśmy w dobrej kategorii — zapisuj linie
    if ($currentCategory === $category && $line !== "") {
        $instructions[] = $line;
    }
}

if (empty($instructions)) {
    echo json_encode(["error" => "Brak instrukcji dla tej sali"]);
    exit;
}

// ===== 3. zwróć wynik =====
echo json_encode([
    "category" => $category,
    "instructions" => implode("\n", $instructions)
], JSON_UNESCAPED_UNICODE);
