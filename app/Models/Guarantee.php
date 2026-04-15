<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guarantee extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'type',
        'ktp_number',
        'ktp_name',
        'ktp_image_path',
        'item_description',
        'item_image_path',
        'is_returned',
        'returned_at',
        'returned_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_returned' => 'boolean',
            'returned_at' => 'datetime',
        ];
    }

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function returner()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }
}
