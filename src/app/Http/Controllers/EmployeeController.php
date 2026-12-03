<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    //ordenar por ID ascendente
    public function byId()
    {
        $employees = Employee::orderBy('emp_id')->get();
        return view('employees.index', compact('employees'));
    }

    //listado por nombre y apellidos (ascendentes)
    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', compact('employees'));
    }

    //subconjunto por letra inicial de apellido
    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'LIKE', 'A%')
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', compact('employees'));
    }

    //subconjunto por año de nacimiento
    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', 1980)
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', compact('employees'));
    }
}
