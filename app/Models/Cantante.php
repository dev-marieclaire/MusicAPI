<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cantante extends Model
{
    use HasFactory;

    protected $table = 'singers';

    protected $fillable = ['nombre_artistico', 'fecha_nacimiento', 'activo'];

    public function cantante()
    { return $this; }
}
