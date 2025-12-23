<?php
namespace Formacom\Agenda\Models;

use Illuminate\Database\Eloquent\Model;
use Formacom\Agenda\Models\Contacto;

class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nombre',
        'email',
        'password',
    ];

    public function contactos()
    {
        return $this->hasMany(Contacto::class, 'usuario_id');
    }
}


