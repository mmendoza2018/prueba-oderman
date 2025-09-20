<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class File extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'file_name',
        'file_type',
        'file_size',
        'google_drive_id',
        'user_id',
    ];

    /**
     * Get the user that owns the File.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
