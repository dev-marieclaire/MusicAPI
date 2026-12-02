<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Song extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'duracion_seg', 'activo', 'cantante_id'];

    public function singer()
    { return $this->belongsTo(Cantante::class, 'cantante_id'); }
}
