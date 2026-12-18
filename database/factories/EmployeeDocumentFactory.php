<?php
namespace Database\Factories;
use App\Models\Employee;use Illuminate\Database\Eloquent\Factories\Factory;
class EmployeeDocumentFactory extends Factory {public function definition():array{return ['employee_id'=>Employee::factory(),'document_type'=>'Certificate','file_name'=>fake()->word().'.pdf','file_path'=>'documents/'.fake()->uuid().'.pdf','uploaded_at'=>now()];}}
