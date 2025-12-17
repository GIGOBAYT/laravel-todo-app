<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

// Главная страница
Route::get("/", function () {
    return view("simple-login");
});

// Простой логин
Route::get("/login", function () {
    return view("simple-login");
});

Route::post("/login", function () {
    if (Auth::attempt(["email" => request("email"), "password" => request("password")])) {
        return redirect("/todo");
    }
    return back()->withErrors(["email" => "Invalid credentials"]);
});

// Простая регистрация
Route::get("/register", function () {
    return view("simple-register");
});

Route::post("/register", function () {
    $user = User::create([
        "name" => request("name"),
        "email" => request("email"),
        "password" => bcrypt(request("password")),
    ]);
    Auth::login($user);
    return redirect("/todo");
});

// Logout
Route::post("/logout", function () {
    Auth::logout();
    return redirect("/");
});

// To-Do страница
Route::get("/todo", function () {
    if (!auth()->check()) return redirect("/");
    return view("tasks.minimal");
});

// API для задач
Route::middleware("auth")->group(function () {
    Route::get("/tasks", function () {
        return response()->json([
            "success" => true,
            "tasks" => auth()->user()->tasks()->orderBy("created_at", "desc")->get()
        ]);
    });
    
    Route::get("/tasks/search", function () {
        $query = request("q", "");
        $tasks = auth()->user()->tasks();
        if ($query) {
            $tasks = $tasks->where("title", "like", "%" . $query . "%");
        }
        return response()->json([
            "success" => true,
            "tasks" => $tasks->orderBy("created_at", "desc")->get(),
            "count" => $tasks->count(),
            "query" => $query
        ]);
    });
    
    Route::get("/tasks/stats", function () {
        $user = auth()->user();
        return response()->json([
            "total" => $user->tasks()->count(),
            "active" => $user->tasks()->where("completed", false)->count(),
            "completed" => $user->tasks()->where("completed", true)->count()
        ]);
    });
    
    Route::post("/tasks", function () {
        request()->validate(["title" => "required|string|max:255"]);
        $taskId = DB::table("tasks")->insertGetId([
            "user_id" => auth()->id(),
            "title" => request("title"),
            "completed" => false,
            "created_at" => now(),
            "updated_at" => now()
        ]);
        return response()->json([
            "success" => true,
            "message" => "Task created",
            "task_id" => $taskId
        ]);
    });
    
    Route::put("/tasks/{id}/toggle", function ($id) {
        $task = DB::table("tasks")->where("id", $id)->where("user_id", auth()->id())->first();
        if (!$task) return response()->json(["error" => "Task not found"], 404);
        DB::table("tasks")->where("id", $id)->update([
            "completed" => !$task->completed,
            "updated_at" => now()
        ]);
        return response()->json(["success" => true, "completed" => !$task->completed]);
    });
    
    Route::delete("/tasks/{id}", function ($id) {
        $deleted = DB::table("tasks")->where("id", $id)->where("user_id", auth()->id())->delete();
        return response()->json([
            "success" => (bool)$deleted,
            "message" => $deleted ? "Task deleted" : "Task not found"
        ]);
    });
});

Route::get("/health", function () { return "OK"; });
