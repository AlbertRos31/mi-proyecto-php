<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;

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
        'emp_id' => 900001,
        'emp_firstname' => 'Ana',
        'emp_lastname' => 'García',
        'emp_birth_date' => '1995-04-12',
        'emp_hire_date' => '2024-06-01',
        'salary' => 35000.00,
    ]);

    return 'Empleado creado';
});