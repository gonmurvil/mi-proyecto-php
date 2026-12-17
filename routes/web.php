<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProductController;


Route::view('/agencia', 'landing.index')->name('home');
Route::view('/agencia/contact', 'landing.contact')->name('contact');
Route::view('/agencia/services', 'landing.services')->name('services');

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

Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::get('/create', [UserController::class, 'create'])->name('user.create');
Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');

Route::get('/employees', [EmployeeController::class,'index'])->name('employee.index');
Route::get('/employees/by-id', [EmployeeController::class, 'byId']);
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName']);
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith']);
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn']);

Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [
    RecursoController::class,
    'createForUser'
])->name('recursos.createForUser');

Route::get('/usersWithResources', [
    UserController::class,
    'usersWithResources'
])->name('users.withResources');

Route::get('/usuario/{id}/nota/{nota_id}', function ($id, $nota_id) {
    return "Usuario $id - Nota $nota_id";
});
Route::get('/nota/nueva', function () {
    return 'Crear nueva nota'; });
Route::get('/note', [NoteController::class, 'index'])->name('note.index');
Route::get('/note/create', [NoteController::class, 'create'])->name('note.create');
Route::post('/note/store', [NoteController::class, 'store'])->name('note.store');
Route::put('/note/update/{note}', [NoteController::class, 'update'])->name('note.update');
Route::get('/note/edit/{note}', [NoteController::class, 'edit'])->name('note.edit');
Route::delete('/note/destroy/{note}', [NoteController::class, 'destroy'])->name('note.destroy');
Route::get('/note/show/{id}', [NoteController::class, 'show'])->name('note.show');

Route::resource('products', ProductController::class);


Route::get('/saludo/{nombre?}', function ($nombre = 'Invitado') {
    return "Hola, $nombre";
});
