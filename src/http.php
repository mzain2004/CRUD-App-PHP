<?php
declare(strict_types=1);

// Reading requests and writing JSON responses. respond() ends the request.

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
