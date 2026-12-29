<?php
declare(strict_types=1);

const MAX_NAME_LENGTH = 255;

function respond(int $status, array $body): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($body);
    exit;
}

function requireMethod(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header("Allow: $method");
        respond(405, ['error' => "Use $method for this action."]);
    }
}

function nameFromPost(): string
{
    $name = $_POST['name'] ?? '';
    $name = is_string($name) ? trim($name) : '';
    if ($name === '') {
        respond(422, ['error' => 'Name is required.']);
    }
    // Counts characters, not bytes, like the VARCHAR column does
    if (preg_match_all('/./su', $name) > MAX_NAME_LENGTH) {
        respond(422, ['error' => 'Name can be at most ' . MAX_NAME_LENGTH . ' characters.']);
    }
    return $name;
}

function idFromPost(): int
{
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        respond(422, ['error' => 'A valid id is required.']);
    }
    return $id;
}

function itemExists(mysqli $conn, int $id): bool
{
    $stmt = $conn->prepare('SELECT 1 FROM items WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Defaults suit a local XAMPP install. Override them with environment variables.
    $conn = new mysqli(
        getenv('DB_HOST') ?: 'localhost',
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASS') ?: '',
        getenv('DB_NAME') ?: 'crud-db'
    );
    $conn->set_charset('utf8mb4');

    switch ($_GET['action'] ?? '') {
        case 'create':
            requireMethod('POST');
            $name = nameFromPost();
            $stmt = $conn->prepare('INSERT INTO items (name) VALUES (?)');
            $stmt->bind_param('s', $name);
            $stmt->execute();
            respond(201, ['id' => $conn->insert_id, 'name' => $name]);

        case 'read':
            requireMethod('GET');
            $result = $conn->query('SELECT id, name, created_at FROM items ORDER BY id DESC');
            respond(200, $result->fetch_all(MYSQLI_ASSOC));

        case 'update':
            requireMethod('POST');
            $id = idFromPost();
            $name = nameFromPost();
            if (!itemExists($conn, $id)) {
                respond(404, ['error' => 'Item not found.']);
            }
            $stmt = $conn->prepare('UPDATE items SET name = ? WHERE id = ?');
            $stmt->bind_param('si', $name, $id);
            $stmt->execute();
            respond(200, ['id' => $id, 'name' => $name]);

        case 'delete':
            requireMethod('POST');
            $id = idFromPost();
            $stmt = $conn->prepare('DELETE FROM items WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            if ($stmt->affected_rows === 0) {
                respond(404, ['error' => 'Item not found.']);
            }
            respond(200, ['id' => $id]);

        default:
            respond(400, ['error' => 'Unknown action.']);
    }
} catch (mysqli_sql_exception $e) {
    // Details go to the server log, never to the browser
    error_log('CRUD app database error: ' . $e->getMessage());
    respond(500, ['error' => 'Database error.']);
}
