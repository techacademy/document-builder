<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference_no',
        'client_id',
        'project_id',
        'created_by',
        'status',
        'valid_until',
        'total_amount',
        'notes',
        'subject',
    ];

    protected function casts(): array
    {
        return [
            'valid_until'  => 'date',
            'total_amount' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class)->withDefault(['name' => '—', 'client' => null]);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(QuotationSection::class)->orderBy('sort_order');
    }

    public function recalculateTotal(): void
    {
        $this->update([
            'total_amount' => $this->items()->sum('subtotal'),
        ]);
    }

    public static function generateReferenceNo(): string
    {
        $date  = now()->format('Ymd');
        $count = static::whereDate('created_at', now()->toDateString())->withTrashed()->count() + 1;
        return sprintf('QT%s%d', $date, $count);
    }
}
