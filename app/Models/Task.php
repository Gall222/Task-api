<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @OA\Schema(
 *     schema="Task",
 *     type="object",
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="title", type="string"),
 *     @OA\Property(property="description", type="string"),
 *     @OA\Property(property="status", type="string", enum={"planned","in_progress","done"}),
 *     @OA\Property(property="due_date", type="string", format="date"),
 *     @OA\Property(property="user_id", type="integer"),
 *     @OA\Property(property="attachment", type="string"),
 *     @OA\Property(property="attachment_url", type="string")
 * )
 */
class Task extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $appends = [
        'attachment_url'
    ];

    protected $fillable = [
        'title',
        'description',
        'status',
        'due_date',
        'user_id',
        'attachment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->attachment
            ? url('storage/' . $this->attachment)
            : null;
    }
}
