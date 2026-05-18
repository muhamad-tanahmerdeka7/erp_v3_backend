<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class CostCenter extends Model
{
    protected $fillable = ['code', 'name', 'type', 'manager', 'is_active'];
    
    public function goodsIssues()
    {
        return $this->hasMany(GoodsIssue::class);
    }
}