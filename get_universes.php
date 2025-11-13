<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Подключение к базе данных
$servername = "localhost";
$username = "u3083138_default";
$password = "fQ51eRk4WJhi2mpx";
$dbname = "u3083138_characters";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Connection failed: " . $conn->connect_error]);
    exit;
}

// Устанавливаем кодировку
$conn->set_charset("utf8");

// ИСПРАВЛЕННЫЙ ЗАПРОС - используем правильное имя таблицы Universes
$sql = "SELECT UniID, Name, Year, World, Status, Logo, Preview FROM Universes ORDER BY UniID";
$result = $conn->query($sql);

$universes = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $universes[] = [
            'UniID' => $row['UniID'],
            'Name' => $row['Name'],
            'Year' => $row['Year'],
            'World' => $row['World'],
            'Status' => $row['Status'],
            'Logo' => $row['Logo'],
            'Preview' => $row['Preview']
        ];
    }
    echo json_encode(["success" => true, "universes" => $universes]);
} else {
    echo json_encode(["success" => false, "error" => "No universes found in table 'Universes'"]);
}

$conn->close();
?>