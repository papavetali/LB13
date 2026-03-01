<?php
header("Content-Type: application/json");

$file = "data.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
}

$data = json_decode(file_get_contents($file), true) ?? [];

/* GET */
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    echo json_encode([
        "status" => "ok",
        "items" => $data
    ]);
    exit;
}

/* POST */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $input = json_decode(file_get_contents("php://input"), true);

    if (!empty($input["name"])) {

        $newItem = [
            "id" => uniqid(),
            "name" => htmlspecialchars($input["name"])
        ];

        $data[] = $newItem;

        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);

        echo json_encode([
            "status" => "success",
            "message" => "Запись успешно добавлена"
        ]);
        exit;
    }

    echo json_encode([
        "status" => "error",
        "message" => "Пустое поле"
    ]);
}