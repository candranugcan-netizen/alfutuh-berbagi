<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TanyaUstadzCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'urutan',
    ];

    public function questions()
    {
        return $this->hasMany(TanyaUstadzQuestion::class, 'category_id');
    }

    public function publishedQuestions()
    {
        return $this->hasMany(TanyaUstadzQuestion::class, 'category_id')
            ->where('status', TanyaUstadzQuestion::STATUS_ANSWERED)
            ->where('is_published', true);
    }
}
