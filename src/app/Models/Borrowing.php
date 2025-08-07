<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'member_id',
        'borrowed_at',
        'returned_at',
    ];

    // Relasi: Borrowing belongs to Book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Relasi: Borrowing belongs to Member
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
