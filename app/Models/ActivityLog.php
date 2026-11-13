<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'aktivitas', 'ip_address'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Static Helper untuk mencatat log dalam 1 baris
    public static function record($aktivitas, $userId = null)
    {
        self::create([
            'user_id'    => $userId ?? auth()->id(),
            'aktivitas'  => $aktivitas,
            'ip_address' => request()->ip(),
        ]);
    }
}