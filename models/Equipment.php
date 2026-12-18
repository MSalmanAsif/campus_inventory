<?php
// Model: all database work + validation rules. Only prepared statements.
class Equipment
{
    public const CONDITIONS = ['New', 'Good', 'Fair', 'Poor', 'Damaged'];

    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query('SELECT * FROM equipment ORDER BY id DESC')->fetchAll();
    }

    public function byCategory(string $category): array
    {
        $st = $this->db->prepare('SELECT * FROM equipment WHERE category = :c ORDER BY id DESC');
        $st->execute([':c' => $category]);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM equipment WHERE id = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function create(array $d): bool
    {
        $st = $this->db->prepare(
            'INSERT INTO equipment (item_name, category, quantity, condition_status)
             VALUES (:name, :cat, :qty, :cond)');
        return $st->execute([':name' => $d['item_name'], ':cat' => $d['category'],
                             ':qty' => $d['quantity'], ':cond' => $d['condition_status']]);
    }

    public function update(int $id, array $d): bool
    {
        $st = $this->db->prepare(
            'UPDATE equipment SET item_name = :name, category = :cat, quantity = :qty,
             condition_status = :cond WHERE id = :id');
        return $st->execute([':name' => $d['item_name'], ':cat' => $d['category'],
                             ':qty' => $d['quantity'], ':cond' => $d['condition_status'], ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $st = $this->db->prepare('DELETE FROM equipment WHERE id = :id');
        $st->execute([':id' => $id]);
        return $st->rowCount() > 0;
    }

    // Server-side validation. Returns [errors, cleanData].
    public static function validate(array $in): array
    {
        $errors = [];
        $name = trim($in['item_name'] ?? '');
        $cat  = trim($in['category'] ?? '');
        $cond = trim($in['condition_status'] ?? '');
        $qty  = filter_var($in['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100000]]);

        if ($name === '' || mb_strlen($name) > 100) $errors['item_name'] = 'Item name is required (max 100 characters).';
        if ($cat === ''  || mb_strlen($cat) > 50)   $errors['category'] = 'Category is required (max 50 characters).';
        if ($qty === false) $errors['quantity'] = 'Quantity must be a whole number (0 or more).';
        if (!in_array($cond, self::CONDITIONS, true)) $errors['condition_status'] = 'Choose a valid condition.';

        return [$errors, ['item_name' => $name, 'category' => $cat,
                          'quantity' => $qty === false ? ($in['quantity'] ?? '') : $qty,
                          'condition_status' => $cond]];
    }
}
