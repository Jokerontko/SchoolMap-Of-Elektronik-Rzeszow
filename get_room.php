<?php
header('Content-Type: application/json; charset=utf-8');

if (!isset($_GET['room'])) {
    echo json_encode(["error" => "Brak numeru sali"]);
    exit;
}

$room = trim($_GET['room']);
$filePath = "rozpiskasal.csv";

if (!file_exists($filePath)) {
    echo json_encode(["error" => "Brak pliku CSV"]);
    exit;
}

$file = fopen($filePath, "r");
if (!$file) {
    echo json_encode(["error" => "Nie można otworzyć pliku CSV"]);
    exit;
}

$header = fgetcsv($file);

$results = [];

while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
    if (count($data) < 6) continue;

    $nr_sali = trim($data[0]);
    $stary_numer = $data[1];
    $nazwa = $data[2];
    $opiekunowie = $data[3];
    $pietro = $data[4];
    $nazwa_pietra = $data[5];

    // 🔍 NOWE WYSZUKIWANIE:
    if (
        stripos($nr_sali, $room) !== false ||       // numer sali
        stripos($opiekunowie, $room) !== false      // nauczyciel
    ) {
        $results[] = [
            "nr_sali" => $nr_sali,
            "stary_numer" => $stary_numer,
            "nazwy" => $nazwa,
            "opiekunowie" => $opiekunowie,
            "pietro" => $pietro,
            "nazwa_pietra" => $nazwa_pietra
        ];
    }
}

fclose($file);

// jeśli brak wyników
if (count($results) === 0) {
    echo json_encode(["error" => "Nie znaleziono sali"]);
    exit;
}

// 👉 bierzemy pierwszy wynik (tak jak masz teraz w JS)
echo json_encode($results[0], JSON_UNESCAPED_UNICODE);
?>
