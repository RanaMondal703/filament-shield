<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherDetail extends Model
{
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
