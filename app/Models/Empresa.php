<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empresa extends Model
{
    protected $table = 'empresas';
    protected $fillable = ['nome'];

    public function licencas(): HasMany
    {
        return $this->hasMany(Licenca::class);
    }
}
