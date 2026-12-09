<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'game',
        'description',
        'rules',
        'format',
        'banner',
        'prize_pool',
        'entry_fee',
        'is_vip',
        'max_participants',
        'start_date',
        'status',
        'winner_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'entry_fee' => 'decimal:2',
            'is_vip' => 'boolean',
            'max_participants' => 'integer',
            'start_date' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(TournamentParticipant::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class, 'tournament_id')->orderBy('round')->orderBy('match_number');
    }

    public function isFull(): bool
    {
        return $this->participants()->count() >= $this->max_participants;
    }

    public function isUserRegistered(int $userId): bool
    {
        return $this->participants()->where('user_id', $userId)->exists();
    }
}
