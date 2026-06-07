<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodIssueItem extends Model
{
    protected $fillable = ['good_issue_id', 'material_name', 'qty'];

    // Relasi balik ke header GoodIssue
    public function goodIssue()
    {
        return $this->belongsTo(GoodIssue::class);
    }
}