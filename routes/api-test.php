<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

// Упрощенный POST /tasks для отладки
Route::post("/tasks-test", function() {
    try {
        // Логи
        \Log::info("POST /tasks-test called", request()->all());
        
        // Проверим авторизацию
        $user = User::first();
        if (!$user) {
            $user = User::create([
                "name" => "Test User",
                "email" => "test@example.com",
                "password" => bcrypt("password"),
            ]);
        }
        
        // Авторизуем если не авторизован
        if (!auth()->check()) {
            auth()->login($user);
        }
        
        // Валидация
        $validated = request()->validate([
            "title" => "required|string|max:255"
        ]);
        
        \Log::info("Validation passed", $validated);
        
        // Создаем задачу через DB facade (без Eloquent)
        $taskId = \Illuminate\Support\Facades\DB::table("tasks")->insertGetId([
            "user_id" => $user->id,
            "title" => $validated["title"],
            "completed" => false,
            "created_at" => now(),
            "updated_at" => now()
        ]);
        
        \Log::info("Task created with ID: " . $taskId);
        
        return response()->json([
            "success" => true,
            "message" => "Task created",
            "task_id" => $taskId
        ]);
        
    } catch (\Exception $e) {
        \Log::error("Error in /tasks-test: " . $e->getMessage(), [
            "trace" => $e->getTraceAsString()
        ]);
        
        return response()->json([
            "error" => $e->getMessage(),
            "file" => $e->getFile(),
            "line" => $e->getLine(),
            "trace" => $e->getTraceAsString()
        ], 500);
    }
});

// GET для проверки
Route::get("/tasks-test", function() {
    $tasks = \Illuminate\Support\Facades\DB::table("tasks")->get();
    return response()->json($tasks);
});
