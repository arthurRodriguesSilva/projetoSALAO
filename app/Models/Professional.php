<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professional extends Model
{
    protected $table = 'professionals';

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'email',
        'specialty',
        'commission_percentage',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'commission_percentage' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
