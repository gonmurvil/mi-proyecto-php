<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(){
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function byId(){
        return Employee::orderBy('emp_id', 'asc')->get();
    }

    public function byLastName(){
        return Employee::orderBy('emp_lastname', 'asc')
            ->orderBy('emp_firstname', 'asc')
            ->get();
    }

    public function lastNameStartsWith(){
        return Employee::where('emp_lastname', 'like', 'A%')
            ->orderBy('emp_lastname', 'asc')
            ->orderBy('emp_firstname', 'asc')
            ->get();
    }

    public function bornIn(){
        return Employee::whereYear('emp_birth_date', 1990)
            ->orderBy('emp_lastname', 'asc')
            ->orderBy('emp_firstname', 'asc')
            ->get();
    }

}
