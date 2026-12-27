<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model {
    protected $fillable = ['title', 'event_date', 'venue', 'description', 'status'];
    protected function casts(): array { return ['event_date' => 'date']; }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }
}
