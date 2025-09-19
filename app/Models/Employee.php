<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'job',
        'entry_date',
    ];

    public function relatives()
    {
        return $this->hasMany(Relatives::class, 'employee_id');
    }

}
