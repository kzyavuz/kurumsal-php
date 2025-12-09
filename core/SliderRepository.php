<?php

require_once __DIR__ . '/ImageUploadTrait.php';

/**
 * SliderRepository - Slider'ları Yönetmek İçin
 */
class SliderRepository extends BaseRepository
{
    use ImageUploadTrait;

    protected string $table = 'sliders';
    protected array $fillable = ['title', 'subtitle', 'image', 'button_text', 'button_url', 'sort_order', 'is_active', 'created_at', 'updated_at'];
    protected array $searchable = ['title', 'subtitle'];
    protected array $sortable = ['id', 'title', 'sort_order', 'created_at', 'is_active'];

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->setUploadDir(uploads_path('slider/'));
    }
    /**
     * Slider'ları sıra numarasına göre getir
     */
    public function getOrdered(): array
    {
        return $this->all('sort_order ASC, id DESC');
    }

    /**
     * Aktif slider'ları getir
     */
    public function getActiveSliders(): array
    {
        return $this->getActive('sort_order ASC, id DESC');
    }
}
