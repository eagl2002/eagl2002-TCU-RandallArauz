<?php
declare(strict_types=1);

namespace Models;

class ProjectModel extends BaseModel
{
    protected string $table = 'projects';
    protected array  $fillable = ['title', 'date', 'organization_id', 'summary', 'pdf_url'];

    /** Listado con nombre de organización (útil para la vista SSR) */
    public function allWithOrganization(?int $limit = null, ?int $offset = null): array
    {
        $sql = "SELECT p.id,
                       p.title,
                       p.date,
                       p.organization_id,
                       p.summary,
                       p.pdf_url,
                       o.name AS organization_name
                FROM {$this->table} p
                LEFT JOIN organizations o ON o.id = p.organization_id
                ORDER BY COALESCE(p.date, '0000-00-00') DESC, p.id DESC";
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
