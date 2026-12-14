<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    protected $table = 'ru';
    protected $fillable = ['nama', 'isi', 'rating'];
    public $timestamps = false;

    use HasFactory;
}
