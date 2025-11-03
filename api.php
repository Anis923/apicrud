<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

$conn = new mysqli("localhost", "root", "", "db_api");

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case "GET":
        $result = $conn->query("SELECT * FROM tbl_users");
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode($users);
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        $name = $data['name'];
        $age = $data['age'];
        $email = $data['email'];
        $conn->query("INSERT INTO tbl_users (name, age, email) VALUES ('$name', '$age', '$email')");
        echo json_encode(["message" => "User added successfully"]);
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'];
        $name = $data['name'];
        $age = $data['age'];
        $email = $data['email'];
        $conn->query("UPDATE tbl_users SET name='$name', age='$age', email='$email' WHERE id=$id");
        echo json_encode(["message" => "User updated successfully"]);
        break;

    case "DELETE":
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'];
        $conn->query("DELETE FROM tbl_users WHERE id=$id");
        echo json_encode(["message" => "User deleted successfully"]);
        break;
}
?>
