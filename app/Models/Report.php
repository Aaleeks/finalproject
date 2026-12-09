<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'reported_user_id',
        'reportable_type',
        'reportable_id',
        'reason',
        'details',
        'status',
        'action_taken',
        'resolved_by',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function getTargetDescription(): string
    {
        return match ($this->reportable_type) {
            'chat_message' => 'Mensaje de chat #'.$this->reportable_id,
            'forum_thread' => 'Hilo de foro #'.$this->reportable_id,
            'forum_post' => 'Comentario de foro #'.$this->reportable_id,
            'match' => 'Partida / Disputa #'.$this->reportable_id,
            'user' => 'Usuario #'.$this->reportable_id,
            default => $this->reportable_type.' #'.$this->reportable_id,
        };
    }
}
