<?php

/**
 * CategoryRepository - Kategorileri Yönetmek İçin
 */
class CategoryRepository extends BaseRepository
{
    protected string $table = 'categories';
    protected array $fillable = ['name', 'slug', 'description', 'sort_order', 'is_active', 'created_at', 'updated_at'];
    protected array $searchable = ['name', 'description'];
    protected array $sortable = ['id', 'name', 'sort_order', 'created_at', 'is_active'];

    /**
     * Kategorileri sıra numarasına göre getir
     */
    public function getOrdered(): array
    {
        return $this->all('sort_order ASC, name ASC');
    }

    /**
     * Aktif kategorileri getir
     */
    public function getActiveCategories(): array
    {
        return $this->getActive('sort_order ASC, name ASC');
    }

    /**
     * Slug ile kategoriyi getir
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)[0] ?? null;
    }

    /**
     * Kategoride blog yazısı var mı kontrolü
     */
    public function hasBlog(int $categoryId): bool
    {
        $blogModel = new BlogRepository($this->db);
        return $blogModel->countByCategory($categoryId) > 0;
    }
}
