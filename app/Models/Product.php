<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\LaravelPackageTools\Concerns\Package\HasTranslations;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory, HasTranslations;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price'
    ];

    public array $translatable = ['name', 'description'];

    public function category(): BelongsTo {
        return $this->belongsTo(Category::class);
    }

    public function inventory(): HasMany {
        return $this->hasMany(Inventory::class);
    }

    public function users(): BelongsToMany {
        return $this->belongsToMany(User::class);
    }
}
