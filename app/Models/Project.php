<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'status', 'start_date', 'end_date'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class)
            ->withPivot(['assigned_date', 'project_role', 'assignment_status'])
            ->withTimestamps();
    }
}
