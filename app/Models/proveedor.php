<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class proveedor extends Model
{
    use HasFactory;
    protected $table = 'proveedors';
    protected $primaryKey = 'id_proveedor';
}
