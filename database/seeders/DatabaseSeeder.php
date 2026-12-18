<?php
namespace Database\Seeders;
use App\Models\{Department,Designation,Employee,Project,EmployeeProfile};use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {public function run():void{
$deps=collect(['Human Resources','Engineering','Finance','Marketing'])->map(fn($n)=>Department::firstOrCreate(['name'=>$n]));
$desigs=collect(['HR Officer','Software Engineer','Accountant','Marketing Executive'])->map(fn($n)=>Designation::firstOrCreate(['name'=>$n]));
if(Employee::count()===0){for($i=0;$i<20;$i++){Employee::factory()->create(['department_id'=>$deps[$i%4]->id,'designation_id'=>$desigs[$i%4]->id]);}}
$projects = collect([
 ['name'=>'HR Portal','description'=>'Internal human resources portal','status'=>'active'],
 ['name'=>'Customer Dashboard','description'=>'Customer-facing analytics dashboard','status'=>'planned'],
 ['name'=>'Mobile App API','description'=>'Backend API for the mobile application','status'=>'active'],
])->map(fn($data)=>Project::firstOrCreate(['name'=>$data['name']],$data));
foreach(Employee::all() as $index=>$employee){
    EmployeeProfile::firstOrCreate(['employee_id'=>$employee->id],['bio'=>'Sample employee profile.','emergency_contact'=>'0300-0000000']);
    if($index < 12){
        $project = $projects[$index % $projects->count()];
        $employee->projects()->syncWithoutDetaching([$project->id=>[
            'assigned_date'=>now()->subDays($index)->toDateString(),
            'project_role'=>['Developer','Tester','Project Coordinator'][$index % 3],
            'assignment_status'=>'active'
        ]]);
    }
}
}}
