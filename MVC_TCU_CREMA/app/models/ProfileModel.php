<?php
declare(strict_types=1);

namespace Models;

class ProfileModel extends BaseModel
{
    protected string $table = 'profile';
    protected array  $fillable = ['name', 'bio', 'photo_url', 'cv_url'];

    /** Devuelve el perfil único (o null si no existe) */
    public function get(): ?array
    {
        $stmt = $this->pdo->query(
            "SELECT id, name, bio, photo_url, cv_url FROM {$this->table} LIMIT 1"
        );
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /** Crea o actualiza el único perfil y devuelve su id */
    public function upsert(array $data): int
    {
        $data = $this->onlyFillable($data);
        $exists = $this->get();

        if ($exists) {
            $this->update((int)$exists['id'], $data);
            return (int)$exists['id'];
        }
        return $this->create($data);
    }
}
