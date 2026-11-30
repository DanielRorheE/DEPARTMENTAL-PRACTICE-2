<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Equipment extends Model
{
    public const CATEGORIES = ['paddles', 'balls', 'nets', 'accessories'];

    public const AVAILABILITY_STATUSES = ['available', 'unavailable'];

    /** @use HasFactory<\Database\Factories\EquipmentFactory> */
    use HasFactory;

    protected $table = 'equipment';

    /**
     * user_id is fillable for seeders/factories only. Controllers always set it
     * from the authenticated session and never accept it from request input.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'equipment_name',
        'category',
        'unit_price',
        'description',
        'availability_status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
        ];
    }

    /** Each equipment record belongs to the administrator who created it. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Human-readable category label used in views and exports. */
    protected function categoryLabel(): Attribute
    {
        return Attribute::get(fn () => Str::ucfirst($this->category));
    }

    /** Human-readable availability label used in views and exports. */
    protected function availabilityLabel(): Attribute
    {
        return Attribute::get(fn () => Str::ucfirst($this->availability_status));
    }
}
