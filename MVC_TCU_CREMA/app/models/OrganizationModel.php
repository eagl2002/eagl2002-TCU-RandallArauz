<?php
declare(strict_types=1);

namespace Models;

class OrganizationModel extends BaseModel
{
    protected string $table = 'organizations';
    protected array  $fillable = ['name', 'logo_url', 'description', 'website'];

    /** Listado ordenado para el front (más recientes primero) */
    public function all(?int $limit = null, ?int $offset = null): array
    {
        $sql = "SELECT id, name, logo_url, description, website
                FROM {$this->table}
                ORDER BY id DESC";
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
}
