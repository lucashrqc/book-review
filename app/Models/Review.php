<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'review',
        'rating',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    protected static function booted()
    {
        // Dessa forma é possível executar callbacks nos eventos da model.
        // Mas é importante notar que nem sempre o evento da model vai ser ativado.
        // Para mass asignment não funcionará, somente se a model for carregada. Não funcionaria -> \App\Models\Review::where('id', ...)->update(['rating'] => 2);
        static::updated(fn(Review $review) => cache()->forget('book:' . $review->book_id));
        static::deleted(fn(Review $review) => cache()->forget('book:' . $review->book_id));
        static::created(fn(Review $review) => cache()->forget('book:' . $review->book_id));
    }
}
