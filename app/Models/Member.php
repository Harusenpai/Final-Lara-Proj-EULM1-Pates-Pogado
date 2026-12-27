<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model {
    protected $fillable = ['student_id', 'name', 'email', 'course', 'year_level', 'status'];
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }
}
