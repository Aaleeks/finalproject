<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TournamentMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'tournament_id',
        'round',
        'round_name',
        'match_number',
        'player1_id',
        'player2_id',
        'winner_id',
        'player1_score',
        'player2_score',
        'status',
        'proof_image',
        'dispute_reason',
        'scheduled_at',
    ];

    protected function casts(): array
    {
        return [
            'round' => 'integer',
            'match_number' => 'integer',
            'player1_score' => 'integer',
            'player2_score' => 'integer',
            'scheduled_at' => 'datetime',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function player1(): BelongsTo
    {
        return $this->belongsTo(User::class, 'player1_id');
    }

    public function player2(): BelongsTo
    {
        return $this->belongsTo(User::class, 'player2_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(MatchMessage::class, 'match_id')->oldest();
    }

    public function isParticipant(int $userId): bool
    {
        return $this->player1_id === $userId || $this->player2_id === $userId;
    }
}
