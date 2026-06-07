<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodIssue extends Model
{
    // Tambahkan properti fillable
    protected $fillable = ['issue_number', 'warehouse', 'vehicle_code', 'issue_date', 'notes'];

    // Definisikan relasi ke item
    public function items()
    {
        return $this->hasMany(GoodIssueItem::class);
    }
}