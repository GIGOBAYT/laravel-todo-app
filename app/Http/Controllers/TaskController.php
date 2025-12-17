<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // Добавьте middleware через маршруты в web.php, а не здесь
    
    // Главная страница (доступна всем)
    public function index(Request $request)
    {
        // Если пользователь авторизован - показываем его задачи
        if (Auth::check()) {
            $query = Auth::user()->tasks()->latest();
            
            // Поиск
            if ($request->has('search') && $request->search) {
                $query->where('title', 'like', '%' . $request->search . '%');
            }
            
            $tasks = $query->get();
            
            // Для AJAX запроса возвращаем JSON
            if ($request->ajax()) {
                // Если запрос статистики
                if ($request->has('stats')) {
                    return response()->json([
                        'total' => Auth::user()->tasks()->count(),
                        'active' => Auth::user()->tasks()->where('completed', false)->count(),
                        'completed' => Auth::user()->tasks()->where('completed', true)->count()
                    ]);
                }
                
                // Если запрос списка задач
                return response()->json([
                    'html' => view('tasks._list', compact('tasks'))->render()
                ]);
            }
            
            // Обычный запрос - полная страница
            return view('tasks.index', compact('tasks'));
        } else {
            // Если не авторизован - показываем welcome страницу
            return view('welcome');
        }
    }
    
    // Создание задачи (AJAX) - ЗАЩИЩАЕМ В РОУТАХ
    public function store(Request $request)
    {
        // Проверка аутентификации (на всякий случай)
        if (!Auth::check()) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            return redirect()->route('login');
        }
        
        $request->validate(['title' => 'required|string|max:255']);
        
        $task = Auth::user()->tasks()->create([
            'title' => $request->title,
            'completed' => false
        ]);
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'task' => $task]);
        }
        
        return redirect()->route('tasks.index');
    }
    
    // Переключение статуса задачи (AJAX)
    public function toggle(Task $task, Request $request)
    {
        // Проверяем, что задача принадлежит пользователю
        if (!Auth::check() || $task->user_id !== Auth::id()) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            abort(403, 'Unauthorized action.');
        }
        
        $task->update(['completed' => !$task->completed]);
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->route('tasks.index');
    }
    
    // Удаление задачи (AJAX)
    public function destroy(Task $task, Request $request)
    {
        // Проверяем, что задача принадлежит пользователю
        if (!Auth::check() || $task->user_id !== Auth::id()) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            abort(403, 'Unauthorized action.');
        }
        
        $task->delete();
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->route('tasks.index');
    }
    
    // Дополнительные методы (если нужны)
    public function edit(Task $task)
    {
        // Проверяем, что задача принадлежит пользователю
        if (!Auth::check() || $task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('tasks.edit', compact('task'));
    }
    
    public function update(Request $request, Task $task)
    {
        // Проверяем, что задача принадлежит пользователю
        if (!Auth::check() || $task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
        ]);
        
        $task->update(['title' => $request->title]);
        
        return redirect()->route('tasks.index');
    }
}