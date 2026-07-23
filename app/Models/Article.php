<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
    'title',
    'content',
    'category',
    'target_module',
    'tags',
    'user_id',
    'author_name', // <--- Add this line
    'view_count',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor for author name display consistency
    public function getAuthorNameAttribute()
    {
        return $this->user ? $this->user->name : 'System Admin';
    }
}