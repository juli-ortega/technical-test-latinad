<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Display extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'displays';
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'user_id',
        'description',
        'price_per_day',
        'resolution_height',
        'resolution_width',
        'photo_path',
        'photo_thumb_path',
        'type',
    ];

    /**
     * Type casting for attributes.
     */
    protected $casts = [
        'price_per_day' => 'float',
        'resolution_height' => 'integer',
        'resolution_width' => 'integer',
        'type' => 'string', // 'indoor' or 'outdoor'
    ];

    /**
     * Relationship: A display belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
