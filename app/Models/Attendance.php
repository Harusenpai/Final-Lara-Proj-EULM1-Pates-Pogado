<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model {
    protected $fillable = ['member_id', 'event_id', 'status', 'remarks'];
    public function member(): BelongsTo { return $this->belongsTo(Member::class); }
    public function event(): BelongsTo { return $this->belongsTo(Event::class); }
}
