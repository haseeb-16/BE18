<?php
namespace Database\Factories;
use App\Models\{Department,Designation};use Illuminate\Database\Eloquent\Factories\Factory;
class EmployeeFactory extends Factory {public function definition():array{return ['employee_code'=>'EMP-'.fake()->unique()->numerify('#####'),'first_name'=>fake()->firstName(),'last_name'=>fake()->lastName(),'email'=>fake()->unique()->safeEmail(),'phone'=>fake()->phoneNumber(),'department_id'=>Department::factory(),'designation_id'=>Designation::factory(),'date_of_birth'=>fake()->dateTimeBetween('-55 years','-20 years')->format('Y-m-d'),'hire_date'=>fake()->date(),'salary'=>fake()->randomFloat(2,30000,200000),'is_active'=>true];}}
