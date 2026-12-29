<?php
declare(strict_types=1);

// Every query on the items table is in this class
final class ItemRepository
{
    public function __construct(private mysqli $db)
    {
    }

    // Defaults suit a local XAMPP install. Override them with environment variables.
    public static function connect(): self
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $db = new mysqli(
            getenv('DB_HOST') ?: 'localhost',
            getenv('DB_USER') ?: 'root',
            getenv('DB_PASS') ?: '',
            getenv('DB_NAME') ?: 'crud-db'
        );
        $db->set_charset('utf8mb4');
        return new self($db);
    }

    /** @return list<array{id: int|string, name: string, created_at: string}> */
    public function all(): array
    {
        return $this->db
            ->query('SELECT id, name, created_at FROM items ORDER BY id DESC')
            ->fetch_all(MYSQLI_ASSOC);
    }

    public function create(string $name): int
    {
        $this->run('INSERT INTO items (name) VALUES (?)', 's', $name);
        return $this->db->insert_id;
    }

    // Returns false if there is no such item
    public function rename(int $id, string $name): bool
    {
        // MySQL reports 0 changed rows when the name stays the same, so look for the item first
        $found = $this->run('SELECT 1 FROM items WHERE id = ?', 'i', $id)->get_result()->num_rows > 0;
        if ($found) {
            $this->run('UPDATE items SET name = ? WHERE id = ?', 'si', $name, $id);
        }
        return $found;
    }

    // Returns false if there is no such item
    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM items WHERE id = ?', 'i', $id)->affected_rows > 0;
    }

    private function run(string $sql, string $types, int|string ...$values): mysqli_stmt
    {
        $statement = $this->db->prepare($sql);
        $statement->bind_param($types, ...$values);
        $statement->execute();
        return $statement;
    }
}
