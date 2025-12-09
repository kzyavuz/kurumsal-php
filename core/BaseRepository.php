<?php

/**
 * BaseRepository - Kurumsal Seviyede Repository Pattern
 * 
 * Tüm repository sınıflarının kalıtım aldığı temel sınıf.
 * Temel CRUD işlemleri, filtreleme, pagination gibi ortak işlemleri sağlar.
 */

require_once __DIR__ . '/ImageUploadTrait.php';

abstract class BaseRepository
{
    use ImageUploadTrait;

    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $searchable = [];
    protected array $sortable = ['id', 'created_at', 'updated_at'];
    protected array $relations = [];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Tüm kayıtları getir
     */
    public function all(string $orderBy = 'id DESC', array $columns = ['*']): array
    {
        $selectColumns = $this->prepareColumns($columns);
        $stmt = $this->db->query("SELECT {$selectColumns} FROM {$this->table} ORDER BY {$orderBy}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Tek kaydı ID ile getir
     */
    public function find(int $id, array $columns = ['*']): ?array
    {
        $selectColumns = $this->prepareColumns($columns);
        $stmt = $this->db->prepare("SELECT {$selectColumns} FROM {$this->table} WHERE {$this->primaryKey} = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Kayıt oluştur
     */
    public function create(array $data, ?array $imageFile = null): int|bool
    {
        try {
            $this->beginTransaction();

            $data = $this->filterFillable($data);

            if ($imageFile && $imageFile['error'] !== UPLOAD_ERR_NO_FILE) {
                $data['image'] = $this->uploadImage($imageFile);
            }

            if (empty($data)) {
                $this->rollback();
                return false;
            }

            $keys = array_keys($data);
            $fields = implode(", ", array_map(fn($k) => "`{$k}`", $keys));
            $placeholders = implode(", ", array_fill(0, count($keys), '?'));

            $sql = "INSERT INTO {$this->table} ({$fields}) VALUES ({$placeholders})";
            $stmt = $this->db->prepare($sql);

            if (!$stmt->execute(array_values($data))) {
                $this->rollback();
                return false;
            }

            $lastId = $this->db->lastInsertId();

            $this->commit();
            return $lastId;
        } catch (Exception $e) {
            $this->rollback();
            throw $e;
        }
    }

    /**
     * Kaydı güncelle
     */
    public function update(int $id, array $data, ?array $imageFile = null): bool
    {
        try {
            $this->beginTransaction();

            $data = $this->filterFillable($data);

            if ($imageFile && $imageFile['error'] !== UPLOAD_ERR_NO_FILE) {

                $old = $this->find($id);

                $oldImagePath = null;
                if ($old && !empty($old['image'])) {
                    $oldImagePath = $this->uploadDir . $old['image'];
                }

                $data['image'] = $this->uploadImage($imageFile, $oldImagePath);
            }

            if (empty($data)) {
                $this->rollback();
                return false;
            }

            $assignments = implode(" = ?, ", array_map(fn($k) => "`{$k}`", array_keys($data))) . " = ?";
            $values = array_values($data);
            $values[] = $id;

            $sql = "UPDATE {$this->table} SET {$assignments} WHERE {$this->primaryKey} = ?";
            $stmt = $this->db->prepare($sql);

            $result = $stmt->execute($values);

            $this->commit();
            return $result;
        } catch (Exception $e) {
            $this->rollback();
            throw $e;
        }
    }

    public function delete(int $id, ?string $imageColumn = 'image'): bool
    {
        try {
            $this->beginTransaction();

            $row = $this->find($id);

            if (!$row) {
                $this->rollback();
                return false;
            }

            if ($imageColumn && isset($row[$imageColumn]) && !empty($row[$imageColumn])) {

                $imagePath = $this->uploadDir . $row[$imageColumn];

                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?");
            $result = $stmt->execute([$id]);

            $this->commit();
            return $result;
        } catch (Exception $e) {
            $this->rollback();
            throw $e;
        }
    }

    /**
     * Birden fazla kaydı sil (WHERE koşulu ile)
     */
    public function deleteWhere(string $column, $value, ?string $imageColumn = 'image'): bool
    {
        try {
            $this->beginTransaction();

            // 1) Önce silinecek kayıtları çekelim
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE `{$column}` = ?");
            $stmt->execute([$value]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($rows)) {
                $this->rollback();
                return false;
            }

            // 2) Kayıtlardaki resimleri sil
            if ($imageColumn) {
                foreach ($rows as $row) {
                    if (!empty($row[$imageColumn])) {
                        $imagePath = $this->uploadDir . $row[$imageColumn];

                        if (file_exists($imagePath)) {
                            unlink($imagePath);
                        }
                    }
                }
            }

            // 3) Kayıtları DB’den sil
            $sql = "DELETE FROM {$this->table} WHERE `{$column}` = ?";
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute([$value]);

            $this->commit();
            return $success;
        } catch (Exception $e) {
            $this->rollback();
            throw $e;
        }
    }


    /**
     * WHERE filtresi ile kayıt ara
     */
    public function where(string $column, $value, string $orderBy = 'id DESC', array $columns = ['*']): array
    {
        $selectColumns = $this->prepareColumns($columns);
        $sql = "SELECT {$selectColumns} FROM {$this->table} WHERE `{$column}` = ? ORDER BY {$orderBy}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$value]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * WHERE IN filtresi
     */
    public function whereIn(string $column, array $values, string $orderBy = 'id DESC'): array
    {
        if (empty($values)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($values), '?'));
        $sql = "SELECT * FROM {$this->table} WHERE `{$column}` IN ({$placeholders}) ORDER BY {$orderBy}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Aktif kayıtları getir (is_active = 1)
     */
    public function getActive(string $orderBy = 'id DESC'): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY {$orderBy}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Aktif kaydı ID ile getir
     */
    public function getActiveRecord(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Arama yap (fulltext search)
     */
    public function search(string $query, string $orderBy = 'id DESC'): array
    {
        if (empty($this->searchable)) {
            return [];
        }

        $searchColumns = implode(' LIKE ? OR ', array_map(fn($c) => "`{$c}`", $this->searchable)) . ' LIKE ?';
        $searchTerms = array_fill(0, count($this->searchable), "%{$query}%");

        $sql = "SELECT * FROM {$this->table} WHERE {$searchColumns} ORDER BY {$orderBy}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($searchTerms);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Toplam kayıt sayısı
     */
    public function count(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    /**
     * WHERE koşulu ile kayıt sayısı
     */
    public function countWhere(string $column, $value): int
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE `{$column}` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$value]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    /**
     * Pagination ile kayıtları getir
     */
    public function paginate(int $page = 1, int $perPage = 10, string $orderBy = 'id DESC'): array
    {
        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Limit ile kayıtları getir
     */
    public function limit(int $limit = 10, string $orderBy = 'id DESC'): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$orderBy} LIMIT {$limit}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Aktif kayıtları limit ile getir
     */
    public function getActiveWithLimit(int $limit = 3, string $orderBy = 'sort_order ASC, id DESC'): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY {$orderBy} LIMIT {$limit}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * İlk kaydı getir
     */
    public function getFirstRecord(): ?array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} LIMIT 1");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Özel SQL sorgusu çalıştır (tek satır)
     */
    public function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Özel SQL sorgusu çalıştır (çok satır)
     */
    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * SQL komutu çalıştır (INSERT, UPDATE, DELETE için)
     */
    public function execute(string $sql, array $params = []): bool
    {
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * İşlem başlat (Transaction)
     */
    public function beginTransaction(): void
    {
        $this->db->beginTransaction();
    }

    /**
     * İşlemi onayla
     */
    public function commit(): void
    {
        $this->db->commit();
    }

    /**
     * İşlemi geri al
     */
    public function rollback(): void
    {
        $this->db->rollBack();
    }

    /**
     * Son insert ID'sini getir
     */
    public function lastInsertId(): string
    {
        return $this->db->lastInsertId();
    }

    /**
     * Fillable alanları filtrele
     */
    protected function filterFillable(array $data): array
    {
        if (empty($this->fillable)) {
            return $data;
        }

        return array_intersect_key($data, array_flip($this->fillable));
    }

    /**
     * Seçilecek kolonları hazırla
     */
    protected function prepareColumns(array $columns): string
    {
        if ($columns === ['*']) {
            return '*';
        }

        return implode(', ', array_map(fn($c) => "`{$c}`", $columns));
    }

    /**
     * Database bağlantısını getir
     */
    public function getDb(): PDO
    {
        return $this->db;
    }

    /**
     * Tablo adını getir
     */
    public function getTableName(): string
    {
        return $this->table;
    }
}
