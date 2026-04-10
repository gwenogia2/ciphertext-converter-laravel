<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Model extends Model
{
    use HasFactory;
    protected $table = 'public.pegguna';
    protected $fillable = ['email', 'pengguna'];
    protected $primaryKey = 'id';
}
