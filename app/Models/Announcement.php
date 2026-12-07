<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Announcement extends Model
{
    use HasFactory;

    public const AUDIENCES = [
        'all' => 'Toute l’école',
        'parents' => 'Parents',
        'teachers' => 'Enseignants',
        'students' => 'Élèves',
        'staff' => 'Personnel',
    ];

    protected $fillable = ['title', 'body', 'audience', 'publish_at', 'status', 'created_by'];

    protected function casts(): array
    {
        return [
            'publish_at' => 'datetime',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(AnnouncementDelivery::class);
    }
}
