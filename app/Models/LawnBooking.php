<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LawnBooking extends Model
{
    use HasFactory;
    public function scopeAfter10Days($query)
    {
        return $query->where('program_start_date', '=', Carbon::today()->addDays(10));
    }

    public static function getAfter10DaysCount()
    {
        return self::whereDate('program_start_date', now()->addDays(10))->count();
    }
}
