<?php

require_once __DIR__ . '/ImageUploadTrait.php';

/**
 * ServiceRepository - Hizmetleri Yönetmek İçin
 */
class ServiceRepository extends BaseRepository
{
    use ImageUploadTrait;

    protected string $table = 'services';
    protected array $fillable = ['title', 'slug', 'image', 'short_description', 'description', 'sort_order', 'is_active', 'created_at', 'updated_at'];
    protected array $searchable = ['title', 'description', 'short_description'];
    protected array $sortable = ['id', 'title', 'sort_order', 'created_at', 'is_active'];

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->setUploadDir(uploads_path('services/'));
    }
    /**
     * Hizmetleri sıra numarasına göre getir
     */
    public function getOrdered(): array
    {
        return $this->all('sort_order ASC, id ASC');
    }

    /**
     * Aktif hizmetleri getir
     */
    public function getActiveServices(): array
    {
        return $this->getActive('sort_order ASC, id ASC');
    }

    /**
     * Slug ile hizmeti getir
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)[0] ?? null;
    }

    /**
     * Hizmetleri pagination ile getir
     */
    public function getServicesPaginated(int $page = 1, int $perPage = 6): array
    {
        return $this->paginate($page, $perPage, 'sort_order ASC, id ASC');
    }
}
