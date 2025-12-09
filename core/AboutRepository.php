<?php
require_once __DIR__ . '/ImageUploadTrait.php';

class AboutRepository extends BaseRepository
{
    use ImageUploadTrait;

    protected string $table = 'about';
    protected array $fillable = ['title', 'content', 'image', 'created_at', 'updated_at'];
    protected array $searchable = ['title', 'content'];
    
    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->setUploadDir(uploads_path('about/'));
    }
}