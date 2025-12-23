<?php

namespace Formacom\Agenda\Models;

use Illuminate\Database\Eloquent\Model;
use Formacom\Agenda\Models\Usuario;

class Contacto extends Model
{
    protected $table = 'contacto';
    protected $primaryKey = 'contacto_id';

    protected $fillable = [
        'nombre',
        'telefono',
        'usuario_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}

