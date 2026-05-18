<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Pastikan package Sanctum terinstall

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang dapat diisi secara mass-assignment.
     */
    protected $fillable = [
        'employee_id', 
        'name', 
        'email', 
        'password', 
        'role_id', 
        'department', 
        'position', 
        'phone', 
        'avatar', 
        'is_active'
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi (JSON).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data (Gaya Laravel 11).
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean', // Tambahan agar 0/1 jadi true/false
        ];
    }

    /**
     * Relasi ke Model Role.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Cek apakah user memiliki role tertentu.
     */
    public function hasRole($roleName)
    {
        // Pastikan relasi role dimuat untuk menghindari error null
        return $this->role && $this->role->name === $roleName;
    }

    /**
     * Logika Hard-coded Permission.
     */
    public function canAccess($permission)
    {
        if (!$this->role) {
            return false;
        }

        $permissions = [
            'admin' => ['*'],
            'manager' => ['view_dashboard', 'view_stock', 'view_po', 'approve_po', 'view_reports', 'approve_gi'],
            'production_staff' => ['view_dashboard', 'view_stock', 'create_gi', 'view_production', 'create_production_order'],
            'qc' => ['view_dashboard', 'view_stock', 'view_gr', 'perform_qc', 'view_qc_samples', 'block_stock'],
            'logistik' => ['view_dashboard', 'view_stock', 'create_po', 'view_po', 'create_gr', 'view_suppliers'],
        ];

        $userPermissions = $permissions[$this->role->name] ?? [];
        
        if (in_array('*', $userPermissions)) {
            return true;
        }
        
        return in_array($permission, $userPermissions);
    }
}