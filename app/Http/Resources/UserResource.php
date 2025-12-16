<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    // Agar data tidak dibungkus 'data' double (opsional, sesuaikan style Anda)
    public static $wrap = 'data';

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,

            // Format Role: Ambil nama role pertama saja (string), bukan array object yang rumit
            // Asumsi: Satu user biasanya punya satu role utama di sistem ini
            'role' => $this->roles->first()?->name ?? 'user',

            // Format Tanggal: Standar ISO 8601 atau format yang mudah dibaca FE
            'joined_at' => $this->created_at->format('Y-m-d'),

            // Opsional: Avatar (jika nanti ada fitur upload foto profil)
            // 'avatar_url' => $this->avatar ? asset('storage/'.$this->avatar) : null,
        ];
    }
}
