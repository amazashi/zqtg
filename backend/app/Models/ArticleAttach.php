<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleAttach extends Model
{
    protected $fillable = ['article_id', 'name', 'url', 'size', 'sort'];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
