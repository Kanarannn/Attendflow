<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReplacementActivity extends Model
{
    protected $fillable = [
        'leave_request_id', 'course_name', 'activity_date', 'start_time',
        'end_time', 'location', 'notes',
    ];

    protected function casts(): array
    {
        return ['activity_date' => 'date'];
    }

    public function leaveRequest(): BelongsTo
    {
        return $this->belongsTo(LeaveRequest::class);
    }
}
