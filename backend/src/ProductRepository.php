<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

// Усі SQL-запити до каталогу. Параметри передаються лише через prepared statements.
final class ProductRepository
{
    private const SELECT = 'SELECT p.id, p.name, c.name AS category, p.price, p.volume, p.image, p.description
                            FROM products p
                            JOIN categories c ON c.id = p.category_id';

    /** @return array<int, array<string, mixed>> */
    public function all(?string $category = null, ?string $search = null, ?string $sort = null): array
    {
        $where  = [];
        $params = [];

        if ($category !== null && $category !== '') {
            $where[]  = 'c.name = :category';
            $params[':category'] = $category;
        }
        if ($search !== null && $search !== '') {
            // LIKE у SQLite не розрізняє регістр лише для ASCII, тому порівнюємо через PHP-функцію
            $where[]  = 'lower_uk(p.name) LIKE :search';
            $params[':search'] = '%' . mb_strtolower($search, 'UTF-8') . '%';
        }

        $order = match ($sort) {
            'cheap'     => 'p.price ASC, p.id ASC',
            'expensive' => 'p.price DESC, p.id ASC',
            default     => 'p.id ASC',
        };

        $sql = self::SELECT
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY ' . $order;

        $pdo = db();
        $pdo->sqliteCreateFunction('lower_uk', static fn (string $s): string => mb_strtolower($s, 'UTF-8'), 1);

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return array_map([$this, 'cast'], $stmt->fetchAll());
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $stmt = db()->prepare(self::SELECT . ' WHERE p.id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $this->cast($row);
    }

    /** @return string[] */
    public function categories(): array
    {
        return db()->query('SELECT name FROM categories ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
    }

    /** @param array<string, mixed> $row */
    private function cast(array $row): array
    {
        $row['id']    = (int) $row['id'];
        $row['price'] = (int) $row['price'];
        return $row;
    }
}
