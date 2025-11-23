<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = 'todo';  // Nama tabel
    protected $fillable = ['task', 'is_done'];

    // Definisikan relasi, jika ada (misalnya user_id jika terkait dengan pengguna)
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }
}
