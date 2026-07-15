<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    // Beri tahu Laravel bahwa nama tabel di Oracle adalah 'admin' (bukan 'admins')
    protected $table = 'admin'; 

    protected $fillable = ['nama_admin', 'email', 'password', 'role_level'];

    // Relasi: Satu admin bisa memverifikasi banyak kampanye donasi
    public function kampanye() {
        return $this->hasMany(KampanyeDonasi::class, 'verifikator_admin_id');
    }
}
