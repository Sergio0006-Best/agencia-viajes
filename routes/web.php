<?php

use App\Models\Employee;
use Illuminate\Support\Facades\Route;
use App\Models\Note;

Route::view('/', 'home')->name('home');
Route::view('/services', 'services')->name('services');
Route::view('/contact', 'contact')->name('contact');

Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::first();
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

Route::get('/crear-empleado', function () {
    $note = Note::first();
    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Carlos',
        'emp_lastname' => 'Sancez',
        'emp_birth_date' => '2002-05-14',
        'emp_hire_date' => '2020-01-01',
        'salary' => 50000,
    ]);
    return "Empleado creado con éxito";
});
