<?php

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Routes
Route::get('/', function () {
    return redirect()->route('tasks.list');
});
Route::get('/tasks', function ()  {
    return view('tasksList' , [
        // Query Builder.
        'tasks' => Task::select('id', 'title')->get(),
    ]);
})->name('tasks.list');

Route::view('/tasks/create' , 'create')->name('tasks.create');

Route::post('/tasks' , function (Request $request) {

    $data = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:255',
        'long_description' => 'nullable|string|max:1000',
    ]);

    $task = new Task();
    $task->title = $data['title'];
    $task->description = $data['description'];
    $task->long_description = $data['long_description'] ?? null;
    $task->save();

    return redirect()->route('tasks.show', ['id' => $task->id])
    ->with('success', 'Task created successfully!');
})->name('tasks.store');

Route::get('/tasks/{id}' , function ($id) {
    return view('taskDetails' , ['task' => Task::findorFail($id)]);
})->name('tasks.show');

Route::get('/tasks/{id}/edit' , function ($id) {
    return view('taskEdit' , ['task' => Task::findorFail($id)]);
})->name('tasks.edit');

Route::put('/tasks/{id}' , function (Request $request, $id) {

    $data = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:255',
        'long_description' => 'nullable|string|max:1000',
    ]);

    $task = Task::findOrFail($id);
    $task->title = $data['title'];
    $task->description = $data['description'];
    $task->long_description = $data['long_description'] ?? null;
    $task->save();

    return redirect()->route('tasks.show', ['id' => $task->id])
    ->with('success', 'Task updated successfully!');
})->name('tasks.update');

Route::get('/learn', function () {
    return "Learn PHP and Laravel";
})->name("learning");

Route::get("/apply", function () {
    return "Apply Practical on PHP";
});

Route::get('/still-learn' , function () {
    // redirect by route name
    return redirect()->route('learning');
});

// handle routes with params
Route::get('/getTaskDetails/{itemId}' , function ($id) {
    return "Task Details and it's Id is ". $id;
});

Route::get('/learn-params/{itemId}' , function ($id) {
    return view('itemDetails' , ['id' => $id]);
});

// handle route not found
Route::fallback(function () {
    return "No Such a Route";
});