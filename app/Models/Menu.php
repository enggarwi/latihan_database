<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Memungkinkan Mass Assignment untuk kolom-kolom ini
    protected $fillable = [
        'nama_menu',
        'foto',
        'harga',
    ];
}