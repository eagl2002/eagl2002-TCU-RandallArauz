<?php
declare(strict_types=1);

namespace Models;

abstract class BaseModel
{
    protected \PDO $pdo;
    protected string $table;
    protected string $idField = 'id';

    /**
     * Campos permitidos para create/update.
     * Define esto en cada modelo hijo.
     * @var string[]
     */
    protected array $fillable = [];

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** Listado con opción de paginado */
    public function all(?int $limit = null, ?int $offset = null): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
            if ($offset !== null) $sql .= " OFFSET :offset";
        }
        $stmt = $this->pdo->prepare($sql);
        if ($limit !== null) {
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            if ($offset !== null) $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Buscar por id */
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->idField} = :id"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /** Crear registro y devolver id */
    public function create(array $data): int
    {
        $data = $this->onlyFillable($data);
        if (!$data) {
            throw new \InvalidArgumentException('No hay campos válidos para insertar.');
        }

        $cols = array_keys($data);
        $place = array_map(fn($c) => ':' . $c, $cols);
        $sql = "INSERT INTO {$this->table} (" . implode(',', $cols) . ")
                VALUES (" . implode(',', $place) . ")";
        $stmt = $this->pdo->prepare($sql);

        foreach ($data as $k => $v) $stmt->bindValue(':' . $k, $v);
        $stmt->execute();

        return (int)$this->pdo->lastInsertId();
    }

    /** Actualizar por id */
    public function update(int $id, array $data): bool
    {
        $data = $this->onlyFillable($data);
        if (!$data) return false;

        $sets = [];
        foreach ($data as $k => $v) $sets[] = "{$k} = :{$k}";
        $sql = "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE {$this->idField} = :__id";

        $stmt = $this->pdo->prepare($sql);
        foreach ($data as $k => $v) $stmt->bindValue(':' . $k, $v);
        $stmt->bindValue(':__id', $id, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    /** Eliminar por id */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM {$this->table} WHERE {$this->idField} = :id"
        );
        return $stmt->execute([':id' => $id]);
    }

    /** Filtra $data por $fillable */
    protected function onlyFillable(array $data): array
    {
        if (!$this->fillable) return [];
        return array_intersect_key($data, array_flip($this->fillable));
    }
}
