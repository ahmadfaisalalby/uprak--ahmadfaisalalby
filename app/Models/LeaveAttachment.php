<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_request_id',
        'kind',
        'path',
        'original_name',
        'mime',
        'size',
        'width',
        'height',
        'sha256',
        'phash',
        'ocr_text',
        'analysis',
        'score',
        'verdict',
    ];

    protected function casts(): array
    {
        return [
            'analysis' => 'array',
        ];
    }

    public function leaveRequest(): BelongsTo
    {
        return $this->belongsTo(LeaveRequest::class, 'leave_request_id');
    }
}
