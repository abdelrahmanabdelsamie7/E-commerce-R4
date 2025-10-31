<?php
include_once '../../connection/config.php';
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD']; 
$response = ['status' => 'error', 'message' => 'Invalid request'];

switch ($method) {
    case 'GET':
        $result = mysqli_query($connection, "SELECT * FROM categories");
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        $response = ['status' => 'success', 'data' => $data];
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $title = mysqli_real_escape_string($connection, $input['title'] ?? '');
        $description = mysqli_real_escape_string($connection, $input['description'] ?? '');

        if (!$title) {
            $response = ['status' => 'error', 'message' => 'title is required'];
            break;
        }

        $query = "INSERT INTO categories (title, description) VALUES ('$title', '$description')";
        if (mysqli_query($connection, $query)) {
            $response = ['status' => 'success', 'message' => 'Category created successfully'];
        } else {
            $response = ['status' => 'error', 'message' => mysqli_error($connection)];
        }
        break;

    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        $id = intval($input['id'] ?? 0);
        $title = mysqli_real_escape_string($connection, $input['title'] ?? '');
        $description = mysqli_real_escape_string($connection, $input['description'] ?? '');

        if (!$id || !$title) {
            $response = ['status' => 'error', 'message' => 'ID and title required'];
            break;
        }

        $query = "UPDATE categories SET title='$title', description='$description' WHERE id=$id";
        if (mysqli_query($connection, $query)) {
            $response = ['status' => 'success', 'message' => 'Category updated'];
        } else {
            $response = ['status' => 'error', 'message' => mysqli_error($connection)];
        }
        break;

    case 'DELETE':
        $input = json_decode(file_get_contents('php://input'), true);
        $id = intval($input['id'] ?? 0);

        if (!$id) {
            $response = ['status' => 'error', 'message' => 'ID required'];
            break;
        }

        $query = "DELETE FROM categories WHERE id=$id";
        if (mysqli_query($connection, $query)) {
            $response = ['status' => 'success', 'message' => 'Category deleted'];
        } else {
            $response = ['status' => 'error', 'message' => mysqli_error($connection)];
        }
        break;

    default:
        http_response_code(405);
        $response = ['status' => 'error', 'message' => 'Method Not Allowed'];
        break;
}

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;