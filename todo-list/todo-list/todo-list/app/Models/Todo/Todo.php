<?php

namespace App\Models\Todo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi
    protected $fillable = ['task', 'is_done'];

    // Definisikan status selesai
    const STATUS_DONE = 1;
    const STATUS_PENDING = 0;
}
