<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    //
    // ... inside the Budget class

protected $fillable = [
    'user_id', 'budget_name', 'saving_goal', 'monthly_deposit_target', 'duration_months'
];

public function user()
{
    return $this->belongsTo(User::class);
}
}
