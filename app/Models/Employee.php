<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    public string $name;
    public float $salary;
    public string $department;

    public function __construct(string $name, float $salary, string $department)
    {
        $this->name = $name;
        $this->salary = $salary;
        $this->department = $department;
    }

    public function toArray(): array
    {
        return ['name'=>$this->name,'salary'=>$this->salary,'department'=>$this->department];
    }
}
