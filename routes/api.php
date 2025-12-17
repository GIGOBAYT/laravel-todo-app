<?php

use Illuminate\Support\Facades\Route;

// Простой POST для теста
Route::post("/api-test", function() {
    try {
        \Log::info("POST /api-test", request()->all());
        
        // Простая валидация
        request()->validate([
            "title" => "required|string|max:255"
        ]);
        
        // Просто возвращаем успех
        return response()->json([
            "success" => true,
            "message" => "Test API works!",
            "received" => request()->all()
        ]);
        
    } catch (Exception $e) {
        \Log::error("API Error: " . $e->getMessage());
        return response()->json([
            "error" => $e->getMessage()
        ], 500);
    }
});

// Простой GET для теста
Route::get("/api-test", function() {
    return response()->json([
        "message" => "GET works",
        "time" => now()
    ]);
});
