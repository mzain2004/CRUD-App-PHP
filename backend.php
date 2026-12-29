<?php
declare(strict_types=1);

require __DIR__ . '/src/http.php';
require __DIR__ . '/src/ItemRepository.php';

try {
    $items = ItemRepository::connect();

    switch ($_GET['action'] ?? '') {
        case 'create':
            requireMethod('POST');
            $name = nameFromPost();
            respond(201, ['id' => $items->create($name), 'name' => $name]);

        case 'read':
            requireMethod('GET');
            respond(200, $items->all());

        case 'update':
            requireMethod('POST');
            $id = idFromPost();
            $name = nameFromPost();
            $items->rename($id, $name)
                ? respond(200, ['id' => $id, 'name' => $name])
                : respond(404, ['error' => 'Item not found.']);

        case 'delete':
            requireMethod('POST');
            $id = idFromPost();
            $items->delete($id)
                ? respond(200, ['id' => $id])
                : respond(404, ['error' => 'Item not found.']);

        default:
            respond(400, ['error' => 'Unknown action.']);
    }
} catch (mysqli_sql_exception $e) {
    // Details go to the server log, never to the browser
    error_log('CRUD app database error: ' . $e->getMessage());
    respond(500, ['error' => 'The database is not answering.']);
}
