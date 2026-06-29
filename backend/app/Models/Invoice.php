<?php

namespace App\Models;

use Database\Factories\InvoiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $contract_id
 * @property string $invoice_number
 * @property Carbon $period_month
 * @property string $amount
 * @property string $late_fee
 * @property Carbon $due_date
 * @property string $status
 */
class Invoice extends Model
{
    /** @use HasFactory<InvoiceFactory> */
    use HasFactory;

    public const STATUS_UNPAID = 'unpaid';

    public const STATUS_PAID = 'paid';

    public const STATUS_OVERDUE = 'overdue';

    public const STATUS_PARTIAL = 'partial';

    protected $fillable = [
        'contract_id',
        'invoice_number',
        'period_month',
        'amount',
        'late_fee',
        'due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'period_month' => 'date',
            'due_date' => 'date',
            'amount' => 'decimal:2',
            'late_fee' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<TenantContract, $this>
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(TenantContract::class, 'contract_id');
    }

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'invoice_id');
    }

    public function totalDue(): float
    {
        return (float) $this->amount + (float) $this->late_fee;
    }

    public function totalPaid(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function outstanding(): float
    {
        return round($this->totalDue() - $this->totalPaid(), 2);
    }
}
