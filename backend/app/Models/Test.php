<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Test extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'base_price'];
}
