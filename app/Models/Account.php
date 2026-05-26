<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Account extends Model
{
    protected $fillable = ['code', 'name', 'type', 'normal_balance', 'parent_id', 'description', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function parent(): BelongsTo { return $this->belongsTo(Account::class, 'parent_id'); }
    public function children(): HasMany { return $this->hasMany(Account::class, 'parent_id'); }
    public function journalLines(): HasMany { return $this->hasMany(JournalEntryLine::class); }

    public function getBalanceAttribute(): float
    {
        $debits = $this->journalLines()->whereHas('journalEntry', fn($q) => $q->where('status', 'posted'))->sum('debit');
        $credits = $this->journalLines()->whereHas('journalEntry', fn($q) => $q->where('status', 'posted'))->sum('credit');
        return $this->normal_balance === 'debit' ? ($debits - $credits) : ($credits - $debits);
    }

    public static function getTypeLabel(string $type): string
    {
        return match($type) {
            'asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity',
            'revenue' => 'Revenue', 'expense' => 'Expense', default => ucfirst($type),
        };
    }
}
