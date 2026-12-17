<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProductController;


Route::view('/', 'landing.index')->name('index');
Route::view('/about', 'landing.about')->name('about');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/services', 'landing.services')->name('services');

Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primera nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();

    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {  
    $note = Note::first(); // Suponiendo que es la primera nota creada  
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */  
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

Route::get('/crear-empleado', function () {
    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Albert',
        'emp_lastname' => 'Ros',
        'emp_birth_date' => '2006-03-31',
        'emp_hire_date' => '2026-12-01',
        'salary' => 30000.00,
    ]);

    return 'Empleado creado';
    //Para crear: http://localhost:8080/crear-empleado
});

Route::get('/eliminar-empleado/{id}', function (int $id) {
    $employee = Employee::find($id);

    if (!$employee) {
        return "No se encontró un empleado con ID {$id}.";
    }

    $employee->delete();

    return "Empleado con ID {$id} eliminado.";
    //Para eliminar: http://localhost:8080/eliminar-empleado/ID
});

Route::get('/users', [UserController::class, 'index'])->name('user.index');

Route::get('/create', [UserController::class, 'create'])->name('user.create');

Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');

Route::get('/recursos', [RecursoController::class, 'index'])
    ->name('recursos.index');

Route::get('/recursos/create/{id}', [RecursoController::class, 'createForUser'])
    ->name('recursos.createForUser');

Route::get('/usersWithResources', [UserController::class, 'usersWithResources'])
    ->name('users.withResources');

//Rutas de la act 5.3
Route::get('/employees/by-id', [EmployeeController::class, 'byId'])
    ->name('employees.byId');

Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])
    ->name('employees.byLastName');

Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])
    ->name('employees.starts');

Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])
    ->name('employees.born');

//CRUD

Route::get('/usuario/{id}/nota/{nota_id}', function ($id, $nota_id) {
    return "Usuario {$id} - Nota {$nota_id}";
});

Route::get('/note/create', [NoteController::class, 'create'])
    ->name('note.create');

Route::get('/note/{note}', [NoteController::class, 'show'])->name('note.show');

Route::get('/saludo/{nombre?}', function ($nombre = 'Invitado') {
    return "Hola, {$nombre}";
});

Route::get('/nota/nueva', function () {
    return 'Crear nueva nota';
});

Route::get('/nota/{id}', function ($id) {
    return "Mostrando la nota con ID: {$id}";
});

Route::get('/notes', [NoteController::class, 'index'])->name('note.index');

Route::post('/note/store', [NoteController::class, 'store'])
    ->name('note.store');

Route::get('/note/edit/{note}', [NoteController::class, 'edit'])
    ->name('note.edit');
    
Route::put('/note/update/{note}', [NoteController::class, 'update'])
    ->name('note.update');

Route::delete('/note/destroy/{note}', [NoteController::class, 'destroy'])
    ->name('note.destroy');

//Crud actividad 6.2

Route::resource('product', ProductController::class);