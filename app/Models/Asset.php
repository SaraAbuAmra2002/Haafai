<?php

namespace App\Models;

use App\Enums\AssetStatusEnum;
use App\Enums\AssetTypeEnum;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Asset extends Model
{
    protected $fillable = [
        'asset_number',
        'type',
        'status',
        'purchased_date',
        'staff_id',
        'assigned_date',
        'discarded_date',
        'last_returned_date'
    ];
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}
