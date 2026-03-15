<?php

namespace App\Models\landlord;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    use HasFactory;

    protected $connection = 'saleprosaas_landlord';
    protected $table = 'batches';

    protected $fillable = [
        'total',
        'status',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(TillmateToPpnTransaction::class, 'batch_id');
    }
}


