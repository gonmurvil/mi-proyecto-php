<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;


Route::view('/', 'landing.index')->name('home');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/services', 'landing.services')->name('services');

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
    $employee = Employee::create([
        'emp_id' => 1002,
        'emp_firstname' => 'Gonzalo',
        'emp_lastname' => 'Murciano Villagrasa',
        'emp_birth_date' => '2007-07-26',
        'emp_hire_date' => '2026-12-02',
        'salary' => 25000.50
    ]);
    return 'Empleado creado correctamente: ' . $employee->emp_firstname;
});