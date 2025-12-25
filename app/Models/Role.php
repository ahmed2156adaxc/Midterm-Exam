<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    // Role constants
    const ADMIN = 1;
    const EMPLOYEE = 2;
    const CUSTOMER = 3;

    /**
     * Get all users with this role
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Check if this is an admin role
     */
    public function isAdmin()
    {
        return $this->id === self::ADMIN;
    }

    /**
     * Check if this is an employee role
     */
    public function isEmployee()
    {
        return $this->id === self::EMPLOYEE;
    }

    /**
     * Check if this is a customer role
     */
    public function isCustomer()
    {
        return $this->id === self::CUSTOMER;
    }
}
