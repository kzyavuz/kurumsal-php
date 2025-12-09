<?php

/**
 * ImageUploadTrait - Resim Yükleme ve Yönetimi
 * 
 * Repository sınıflarına resim yükleme, validasyon, silme gibi
 * özellikleri eklemek için kullanılan trait.
 */
trait ImageUploadTrait
{
    protected array $allowedImageMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    protected array $allowedImageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    protected int $maxImageSize = 5242880; // 5MB
    protected string $uploadDir = '';

    /**
     * Resim yükleme dizinini ayarla
     */
    public function setUploadDir(string $dir): self
    {
        $this->uploadDir = $dir;
        return $this;
    }

    /**
     * İzin verilen MIME türlerini ayarla
     */
    public function setAllowedMimes(array $mimes): self
    {
        $this->allowedImageMimes = $mimes;
        return $this;
    }

    /**
     * Maksimum dosya boyutunu ayarla (bytes)
     */
    public function setMaxImageSize(int $bytes): self
    {
        $this->maxImageSize = $bytes;
        return $this;
    }

    /**
     * Dosya yükle ve validasyon yap
     */
    public function uploadImage(array $file, ?string $oldImage = null): string|bool
    {
        // Validasyon
        $validation = $this->validateImage($file);
        if ($validation !== true) {
            throw new Exception($validation);
        }

        // Eski resmi sil
        if ($oldImage && file_exists($oldImage)) {
            @unlink($oldImage);
        }

        // Yeni dosya adı oluştur
        $filename = $this->generateImageFilename($file['name']);
        $destination = $this->uploadDir . $filename;

        // Dizin oluştur (varsa)
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }

        // Dosyayı taşı
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }

        throw new Exception("Resim yükleme başarısız oldu.");
    }

    /**
     * Resim validasyonu yap
     */
    protected function validateImage(array $file): bool|string
    {
        // Dosya seçili mi?
        if (empty($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return "Dosya seçilmedi.";
        }

        // Hata var mı?
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return $this->getUploadErrorMessage($file['error']);
        }

        // Boyut kontrolü
        if ($file['size'] > $this->maxImageSize) {
            return "Dosya boyutu çok büyük. Maksimum " . ($this->maxImageSize / 1024 / 1024) . "MB";
        }

        // MIME tipi kontrolü
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $this->allowedImageMimes)) {
            return "İzin verilen dosya türü değil. Sadece: " . implode(', ', $this->allowedImageExtensions);
        }

        // Uzantı kontrolü
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowedImageExtensions)) {
            return "İzin verilen dosya uzantısı değil.";
        }

        return true;
    }

    /**
     * Dosya hata mesajını getir
     */
    protected function getUploadErrorMessage(int $errorCode): string
    {
        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE => "Dosya php.ini'de izin verilen boyuttan büyük.",
            UPLOAD_ERR_FORM_SIZE => "Dosya form'da izin verilen boyuttan büyük.",
            UPLOAD_ERR_PARTIAL => "Dosya kısmen yüklendi.",
            UPLOAD_ERR_NO_TMP_DIR => "Geçici dizin bulunamadı.",
            UPLOAD_ERR_CANT_WRITE => "Dosya diske yazılamadı.",
            UPLOAD_ERR_EXTENSION => "PHP uzantısı tarafından engellendi.",
            default => "Bilinmeyen yükleme hatası."
        };
    }

    /**
     * Resim dosya adı oluştur
     */
    protected function generateImageFilename(string $originalName): string
    {
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $timestamp = time();
        $random = bin2hex(random_bytes(8));
        return "{$timestamp}_{$random}.{$ext}";
    }

    /**
     * Resmi sil
     */
    public function deleteImage(string $imagePath): bool
    {
        if (!empty($imagePath) && file_exists($imagePath)) {
            return @unlink($imagePath);
        }
        return true;
    }

    /**
     * Resim URL'sini getir
     */
    public function getImageUrl(string $imagePath, string $baseUrl = ''): string
    {
        if (empty($imagePath)) {
            return '';
        }
        return $baseUrl . $imagePath;
    }
}
