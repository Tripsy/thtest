<?php

declare(strict_types=1);

namespace ThinkHuge\Models;

use PDO;
use ThinkHuge\Enums\Currency;
use ThinkHuge\Enums\TransactionType;

final class BalanceModel extends BaseModel
{
    // Model properties
    public ?int $user_id = null;
    public ?float $amount = null;
    public ?string $transaction_type = null;
    public ?string $currency = null;
    public ?string $reference = null;

    protected ?string $created_at = null;
    protected ?string $deleted_at = null;

    public function __construct()
    {
        parent::__construct();

        $this->setTable('balance');
        $this->setColumns(['user_id', 'amount', 'transaction_type', 'currency', 'reference']);
        $this->withTimestamps();
        $this->withSoftDelete();
    }

    public function toArray($columns = []): array
    {
        $data = parent::toArray($columns);

        if (isset($data['transaction_type'])) {
            $data['transaction_type'] = TransactionType::from($data['transaction_type'])->name;
        }

        if (isset($data['currency'])) {
            $data['currency'] = Currency::from($data['currency'])->name;
        }

        return $data;
    }

    /**
     * Save a new entry
     */
    public function save(): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO $this->table (user_id, amount, transaction_type, currency, reference, created_at) VALUES (:user_id, :amount, :transaction_type, :currency, :reference, NOW())"
        );

        $stmt->execute([
            'user_id' => $this->user_id,
            'amount' => abs($this->amount),
            'transaction_type' => $this->transaction_type,
            'currency' => $this->currency,
            'reference' => $this->reference,
        ]);

        $this->id = (int)$this->db->lastInsertId();

        return $this->id;
    }

    public function find(array $filter): array
    {
        $queryString = '
            SELECT 
                b.id, b.user_id, u.name AS user_name, b.amount, b.transaction_type, b.currency, b.reference, b.created_at
            FROM balance b 
            INNER JOIN user u ON b.user_id = u.id     
        ';

        $queryWhere = [];
        $queryBindings = [];

        if (!empty($filter['name'])) {
            $queryWhere[] = 'u.name LIKE :name';
            $queryBindings['name'] = '%' . $filter['name'] . '%';
        }

        if (!empty($filter['startDate'])) {
            $queryWhere[] = 'b.created_at >= :startDate';
            $queryBindings['startDate'] = $filter['startDate'];
        }

        if (!empty($filter['endDate'])) {
            $queryWhere[] = 'b.created_at <= :endDate';
            $queryBindings['endDate'] = $filter['endDate'];
        }

        if ($queryWhere) {
            $queryString .= ' WHERE ' . implode(' AND ', $queryWhere);
        }

        $stmt = $this->db->prepare($queryString);

        $stmt->execute($queryBindings);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //    /**
    //     * Get all
    //     */
    //    public function all(): array
    //    {
    //        $stmt = $this->db->query("SELECT * FROM $this->table");
    //        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);
    //
    //        return array_map(fn ($row) => (new self())->fill($row), $rows);
    //    }
}
