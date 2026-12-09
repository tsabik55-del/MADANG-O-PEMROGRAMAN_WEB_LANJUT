<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'image',
        'price',
        'status_ketersediaan',
        'options',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'status_ketersediaan' => 'boolean',
        'options' => 'array',
    ];

    /**
     * Menghasilkan URL foto menu.
     * Mendukung foto di folder public/image
     * maupun storage/app/public.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (blank($this->image)) {
                return null;
            }

            $path = ltrim($this->image, '/');

            // Cek file di folder public secara langsung.
            if (file_exists(public_path($path))) {
                return asset($path);
            }

            // Cek file di storage Laravel.
            if (Storage::disk('public')->exists($path)) {
                return asset('storage/' . $path);
            }

            return null;
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
