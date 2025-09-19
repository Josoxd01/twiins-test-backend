<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Relatives extends Model
{
    use HasFactory;

    protected $table = 'relatives';

    protected $fillable = [
        'employee_id',
        'name',
        'relationship',
        'birth_date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
