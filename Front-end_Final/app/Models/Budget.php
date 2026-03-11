<?php

// app/Models/Budget.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    // Allow these fields to be filled via a form
    protected $fillable = [
        'user_id',
        'name',
        'saving_goal',
        'monthly_deposit',
        'duration',
        'is_shared', // <-- Add this line
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
