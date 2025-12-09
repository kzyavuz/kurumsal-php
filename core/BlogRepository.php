<?php

require_once __DIR__ . '/ImageUploadTrait.php';


class BlogRepository extends BaseRepository
{
    use ImageUploadTrait;

    protected string $table = 'blog';
    protected array $fillable = [
        'category_id',
        'title',
        'slug',
        'content',
        'image',
        'short_description',
        'is_active',
        'created_at',
        'updated_at'
    ];
    protected array $searchable = ['title', 'content', 'short_description'];

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->setUploadDir(uploads_path('blog/'));
    }
    /**
     * Blog yazılarını kategorilerle birlikte getir
     */
    public function getBlogWithCategories(string $orderBy = 'b.created_at DESC'): array
    {
        $sql = "SELECT b.*, c.name AS category_name
                FROM {$this->table} b
                LEFT JOIN categories c ON c.id = b.category_id
                ORDER BY {$orderBy}";
        return $this->query($sql);
    }

    /**
     * ID ile blog yazısını kategori adıyla birlikte getir
     */
    public function findBlogWithCategory(int $id): ?array
    {
        $sql = "SELECT b.*, c.name AS category_name
                FROM {$this->table} b
                LEFT JOIN categories c ON c.id = b.category_id
                WHERE b.id = ? LIMIT 1";
        return $this->queryOne($sql, [$id]);
    }

    /**
     * Kategoriye göre blog yazılarını getir
     */
    public function getBlogByCategory(?int $categoryId = null, string $orderBy = 'b.created_at DESC', int $limit = null): array
    {
        if ($categoryId === null) {
            // Tüm blogları kategorilerle birlikte getir
            $sql = "SELECT b.*, c.name AS category_name
                    FROM {$this->table} b
                    LEFT JOIN categories c ON c.id = b.category_id
                    ORDER BY {$orderBy}";
            if ($limit) {
                $sql .= " LIMIT {$limit}";
            }
            return $this->query($sql);
        }

        // Belirli kategorideki blogları getir
        $sql = "SELECT b.*, c.name AS category_name
                FROM {$this->table} b
                LEFT JOIN categories c ON c.id = b.category_id
                WHERE b.category_id = ?
                ORDER BY {$orderBy}";
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        return $this->query($sql, [$categoryId]);
    }

    /**
     * Aktif blog yazılarını kategorilerle birlikte getir
     */
    public function getActiveBlogWithCategories(string $orderBy = 'b.created_at DESC'): array
    {
        $sql = "SELECT b.*, c.name AS category_name
                FROM {$this->table} b
                LEFT JOIN categories c ON c.id = b.category_id
                WHERE b.is_active = 1
                ORDER BY {$orderBy}";
        return $this->query($sql);
    }

    /**
     * Slug ile blog yazısını getir
     */
    public function findBySlug(string $slug): ?array
    {
        $rows = $this->where('slug', $slug, 'id DESC');
        return $rows[0] ?? null;
    }

    /**
     * Blog yazısı sayısı
     */
    public function countPublished(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table} WHERE is_active = 1");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    /**
     * Kategoriye göre blog yazısı sayısı
     */
    public function countByCategory(int $categoryId): int
    {
        return $this->countWhere('category_id', $categoryId);
    }

    /**
     * Son blog yazılarını getir
     */
    public function getLatest(int $limit = 5): array
    {
        return $this->getActiveBlogWithCategories('b.created_at DESC LIMIT ' . $limit);
    }
}
