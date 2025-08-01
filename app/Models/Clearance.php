<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clearance extends Model
{
    protected $table = 'clearance';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'datetime',
        'name',
        'age',
        'sex',
        'amount',
        'created_by',
        'updated_by',
        'is_active'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['pivot'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeCreatedBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function scopeUpdatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
