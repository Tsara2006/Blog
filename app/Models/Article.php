<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{
    Use HasFactory;

    protected $fillable =[
        'titre',
        'contenu',
        'auteur',
        'image',
    ];
}
