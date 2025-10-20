<?php

namespace App\Models;
use illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    use HasFactory; 
    protected $table= 'matakuliahs';
        protected $fillable=['nama','dp','deskripsi'];
    
}
