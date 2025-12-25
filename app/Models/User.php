<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'credit',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'credit' => 'decimal:2',
        ];
    }

    /**
     * Get the role that belongs to the user
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get all purchases for this user
     */
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin()
    {
        return $this->role_id === Role::ADMIN;
    }

    /**
     * Check if user is an employee
     */
    public function isEmployee()
    {
        return $this->role_id === Role::EMPLOYEE;
    }

    /**
     * Check if user is a customer
     */
    public function isCustomer()
    {
        return $this->role_id === Role::CUSTOMER;
    }

    /**
     * Check if user has enough credit for a purchase
     */
    public function hasEnoughCredit($amount)
    {
        return $this->credit >= $amount;
    }

    /**
     * Deduct credit from user account
     */
    public function deductCredit($amount)
    {
        $this->credit = (float) $this->credit - (float) $amount;
        $this->save();
    }
}

