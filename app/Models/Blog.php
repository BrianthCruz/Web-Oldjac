<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $table = 'contenido';
    protected $fillable = ['titulo', 'texto', 'categoria','imagen','textoTraduccion','tituloTraduccion','categoriaTraduccion'];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];

    public function categoria(){
        return$this->hasOne('App\Models\Categoria', 'id', 'categoria_id')->withTrashed();
    }
}

