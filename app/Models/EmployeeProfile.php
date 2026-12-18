<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeProfile extends Model
{
    protected $fillable = ['employee_id', 'bio', 'emergency_contact'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
