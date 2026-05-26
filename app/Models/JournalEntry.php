<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalEntry extends Model
{
    protected $fillable = ['reference', 'date', 'description', 'status', 'created_by', 'notes'];
    protected $casts = ['date' => 'date'];

    public function lines(): HasMany { return $this->hasMany(JournalEntryLine::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }

    public function getTotalDebitAttribute(): float { return $this->lines->sum('debit'); }
    public function getTotalCreditAttribute(): float { return $this->lines->sum('credit'); }
    public function isBalanced(): bool { return $this->total_debit === $this->total_credit; }

    public static function generateReference(): string
    {
        $prefix = 'JE-' . date('Ymd') . '-';
        $last = static::where('reference', 'like', $prefix . '%')->orderByDesc('reference')->first();
        $seq = $last ? ((int) substr($last->reference, strlen($prefix))) + 1 : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
