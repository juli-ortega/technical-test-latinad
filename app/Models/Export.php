<?php

namespace App\Models;

use App\Enums\ExportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Export extends Model
{

    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'exports';
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'filters',
        'status',
        'path',
        'error',
        'expires_at',
    ];

    protected $casts = [
        'filters' => 'array',
        'status' => ExportStatus::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
