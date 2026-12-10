<?php

namespace App\Models;

use App\Enums\ServiceCategory;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Layanan yang tersedia di satu Posyandu.
 *
 * @property int $id
 * @property int $posyandu_id
 * @property ServiceCategory $category
 * @property bool $is_active
 */
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    /** @var list<string> posyandu_id & audit kolom ditetapkan service layer. */
    protected $fillable = [
        'name',
        'category',
        'description',
        'preparation',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'posyandu_id' => 'integer',
            'category' => ServiceCategory::class,
            'is_active' => 'boolean',
        ];
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /** Layanan aktif milik Posyandu aktif (BR-002, BR-022). */
    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereHas('posyandu', fn (Builder $q) => $q->where('is_active', true));
    }
}
