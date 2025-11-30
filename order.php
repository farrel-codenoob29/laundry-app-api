<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"), true);

if ($method == 'GET') {
    $sql = "SELECT * FROM orders ORDER BY created_at DESC";
    $result = $conn->query($sql);

    $orders = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    echo json_encode($orders);

} elseif ($method == 'POST') {
    if (!isset($input['name'], $input['email'], $input['phone'], $input['address'], $input['weight'], $input['service_type'])) {
        echo json_encode(["error" => "Data tidak lengkap"]);
        exit;
    }

    $name = $conn->real_escape_string($input['name']);
    $email = $conn->real_escape_string($input['email']);
    $phone = $conn->real_escape_string($input['phone']);
    $address = $conn->real_escape_string($input['address']);
    $weight = (int) $input['weight'];
    $service_type = $conn->real_escape_string($input['service_type']);

    $sql = "INSERT INTO orders (name, email, phone, address, weight, service_type, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssds", $name, $email, $phone, $address, $weight, $service_type);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Pesanan berhasil ditambahkan"]);
    } else {
        echo json_encode(["error" => "Gagal menambahkan pesanan"]);
    }

} elseif ($method == 'DELETE') {
    if (!isset($_GET['id'])) {
        echo json_encode(["error" => "ID tidak ditemukan"]);
        exit;
    }

    $id = intval($_GET['id']);

    $sql = "DELETE FROM orders WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Pesanan berhasil dihapus"]);
    } else {
        echo json_encode(["error" => "Gagal menghapus pesanan"]);
    }
} else {
    echo json_encode(["error" => "Metode tidak diizinkan"]);
}

$conn->close();
?>
