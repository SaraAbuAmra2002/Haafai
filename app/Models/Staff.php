<?php

namespace App\Models;

use App\Enums\DepartmentEnum;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Staff extends Model
{
    protected $fillable = [
        'staff_number',
        'national_id',
        'name',
        'department',
        'history_assignment_assets'
    ];

    public function assets()
    {
        return $this->hasMany(Asset::class, 'staff_id');
    }

    protected $casts = [
        'history_assignment_assets' => 'array',
    ];
}
