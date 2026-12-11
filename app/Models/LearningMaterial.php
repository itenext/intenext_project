<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LearningMaterial extends Model
{
    public const TYPES = ['video' => 'Video link', 'text' => 'Text lesson', 'file' => 'PDF file'];

    protected $fillable = ['course_id', 'title', 'type', 'body', 'video_url', 'file_path', 'file_name', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** The private PDF is removed from disk together with the row. */
    protected static function booted(): void
    {
        static::deleting(function (LearningMaterial $material) {
            if ($material->file_path) {
                Storage::disk('local')->delete($material->file_path);
            }
        });
    }
}
