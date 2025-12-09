<?php

/**
 * ContactRepository - İletişim Mesajlarını Yönetmek İçin
 */
class ContactRepository extends BaseRepository
{
    protected string $table = 'contact_messages';
    protected array $fillable = ['name', 'email', 'subject', 'message', 'is_read', 'created_at', 'updated_at'];
    protected array $searchable = ['name', 'email', 'subject', 'message'];
    protected array $sortable = ['id', 'name', 'email', 'created_at'];

    /**
     * Okunmamış mesajları getir
     */
    public function getUnread(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE is_read = 0 ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Okunmamış mesaj sayısı
     */
    public function countUnread(): int
    {
        return $this->countWhere('is_read', 0);
    }

    /**
     * Mesajı okundu olarak işaretle
     */
    public function markAsRead(int $id): bool
    {
        return $this->update($id, ['is_read' => 1]);
    }

    /**
     * Birden fazla mesajı okundu olarak işaretle
     */
    public function markAsReadBatch(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "UPDATE {$this->table} SET is_read = 1 WHERE id IN ({$placeholders})";
        return $this->execute($sql, $ids);
    }

    /**
     * Eski mesajları sil
     */
    public function deleteOldMessages(int $days = 30): bool
    {
        $date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        $sql = "DELETE FROM {$this->table} WHERE created_at < ?";
        return $this->execute($sql, [$date]);
    }

    /**
     * Email'e göre mesajları getir
     */
    public function getByEmail(string $email): array
    {
        return $this->where('email', $email, 'created_at DESC');
    }
}
