<?php

namespace App\Models;

use App\Core\Model;

final class MahasiswaProfile extends Model
{
    protected string $table = 'mahasiswa_profiles';
    protected string $primaryKey = 'user_id';

    public function withUser(int $userId): ?array
    {
        $row = $this->query(
            "SELECT mp.*, u.nama_lengkap, u.email, u.username, u.no_telepon, u.foto_url
             FROM mahasiswa_profiles mp
             JOIN users u ON u.id = mp.user_id
             WHERE mp.user_id = ? LIMIT 1",
            [$userId]
        )->fetch();
        return $row === false ? null : $row;
    }
}
