<?php

namespace App\Models;

use App\Core\Model;

final class Notifikasi extends Model
{
    protected string $table = 'notifikasi';

    private const TIPE = ['tugas', 'presensi', 'forum', 'sistem'];

    public function forUser(int $userId, int $limit = 30): array
    {
        $limit = max(1, min(100, $limit));
        return $this->query(
            "SELECT * FROM notifikasi
             WHERE user_id = ?
             ORDER BY created_at DESC
             LIMIT {$limit}",
            [$userId]
        )->fetchAll();
    }

    public function unreadCount(int $userId): int
    {
        $row = $this->query(
            "SELECT COUNT(*) AS n FROM notifikasi WHERE user_id = ? AND is_read = 0",
            [$userId]
        )->fetch();
        return (int) ($row['n'] ?? 0);
    }

    public function create(
        int $userId,
        string $judul,
        ?string $isi,
        string $tipe,
        ?string $linkUrl
    ): void {
        if (!in_array($tipe, self::TIPE, true)) {
            $tipe = 'sistem';
        }
        $this->query(
            "INSERT INTO notifikasi (user_id, judul, isi, tipe, link_url)
             VALUES (?, ?, ?, ?, ?)",
            [$userId, $judul, $isi, $tipe, $linkUrl]
        );
    }

    public function markAllRead(int $userId): void
    {
        $this->query(
            "UPDATE notifikasi SET is_read = 1 WHERE user_id = ? AND is_read = 0",
            [$userId]
        );
    }
}
