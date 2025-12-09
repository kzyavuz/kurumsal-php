<?php

require_once __DIR__ . '/ImageUploadTrait.php';

/**
 * GalleryRepository - Galeri Resimlerini Yönetmek İçin
 * 
 * Galeri resimlerine özel sorgular ve işlemleri içerir.
 */
class GalleryRepository extends BaseRepository
{
    use ImageUploadTrait;

    protected string $table = 'gallery_images';
    protected array $fillable = ['title', 'image', 'sort_order', 'is_active', 'created_at', 'updated_at'];
    protected array $searchable = ['title'];
    protected array $sortable = ['id', 'title', 'sort_order', 'created_at', 'is_active'];

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->setUploadDir(uploads_path('gallery/'));
    }

    /**
     * Aktif galeri resimlerini getir
     */
    public function getActiveGallery(string $orderBy = 'sort_order ASC, id DESC'): array
    {
        return $this->getActive($orderBy);
    }

    /**
     * Galeri resimleri pagination ile
     */
    public function getGalleryPaginated(int $page = 1, int $perPage = 12, string $orderBy = 'sort_order ASC, id DESC'): array
    {
        return $this->paginate($page, $perPage, $orderBy);
    }

    /**
     * Rastgele galeri resimlerini getir
     */
    public function getRandomGallery(int $limit = 6): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY RAND() LIMIT {$limit}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Galeri toplamını getir
     */
    public function countGallery(): int
    {
        return $this->countWhere('is_active', 1);
    }
}
