<?php

/**
 * SettingsRepository - Ayarları Yönetmek İçin (Key-Value Pair)
 */
class SettingsRepository extends BaseRepository
{
    protected string $table = 'settings';
    protected array $fillable = ['key', 'value'];

    /**
     * Ayarı key ile getir
     */
    public function getSetting(string $key, $default = null)
    {
        $stmt = $this->db->prepare("SELECT value FROM {$this->table} WHERE `key` = ? LIMIT 1");
        $stmt->execute([$key]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['value'] : $default;
    }

    /**
     * Ayarı güncelle veya oluştur
     */
    public function setSetting(string $key, $value): bool
    {
        $sql = "INSERT INTO {$this->table} (`key`, `value`) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$key, $value]);
    }

    /**
     * Birden fazla ayarı güncelle
     */
    public function setSettings(array $pairs): bool
    {
        $sql = "INSERT INTO {$this->table} (`key`, `value`) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($pairs as $key => $value) {
            if (!$stmt->execute([$key, $value])) {
                return false;
            }
        }
        return true;
    }

    /**
     * Tüm ayarları getir
     */
    public function getAllSettings(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['key']] = $row['value'];
        }
        
        return $settings;
    }

    /**
     * Ayarı sil
     */
    public function deleteSetting(string $key): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE `key` = ?");
        return $stmt->execute([$key]);
    }

    /**
     * Prefix ile başlayan ayarları getir
     */
    public function getSettingsByPrefix(string $prefix): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE `key` LIKE ? ORDER BY `key` ASC");
        $stmt->execute(["{$prefix}%"]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['key']] = $row['value'];
        }
        
        return $settings;
    }
}
