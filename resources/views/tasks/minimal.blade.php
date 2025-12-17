<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>To-Do List</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-logout { background: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; }
        .card { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; max-width: 600px; }
        .form-control { padding: 10px; width: 100%; box-sizing: border-box; margin-bottom: 10px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .error { color: #dc3545; margin-top: 5px; }
        .stats { display: flex; gap: 20px; margin-bottom: 20px; color: #6c757d; }
        .task-item { padding: 10px; border-bottom: 1px solid #eee; display: flex; align-items: center; gap: 10px; }
        .task-title { flex-grow: 1; }
        .task-completed { text-decoration: line-through; color: #888; }
        .delete-btn { color: #dc3545; background: none; border: none; cursor: pointer; font-size: 1.2em; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📝 To-Do List</h1>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Logout ({{ auth()->user()->name }})</button>
        </form>
    </div>
    
    <div class="card">
        <form id="addTaskForm">
            <input type="text" id="taskInput" class="form-control" 
                   placeholder="What needs to be done?" required>
            <button type="submit" class="btn">Add Task</button>
        </form>
        <div id="formError" class="error"></div>
    </div>

    <div class="card">
        <input type="text" id="searchInput" class="form-control" 
               placeholder="🔍 Search tasks..." 
               oninput="searchTasks(this.value)">
        <div id="searchError" class="error"></div>
    </div>

    <div class="stats">
        <div>Total: <span id="totalTasks">0</span></div>
        <div>Active: <span id="activeTasks">0</span></div>
        <div>Completed: <span id="completedTasks">0</span></div>
    </div>

    <div id="tasksContainer">
        <div style="text-align: center; color: #6c757d; padding: 40px 0;">
            <div style="font-size: 48px; margin-bottom: 10px;">📋</div>
            <p>No tasks yet. Add your first task!</p>
        </div>
    </div>

    <script>
    const csrfToken = document.querySelector("meta[name=\"csrf-token\"]").content;
    
    // Добавление задачи
    document.getElementById("addTaskForm").addEventListener("submit", async function(e) {
        e.preventDefault();
        const input = document.getElementById("taskInput");
        const errorDiv = document.getElementById("formError");
        
        if (!input.value.trim()) {
            errorDiv.textContent = "Please enter a task";
            return;
        }
        
        errorDiv.textContent = "";
        
        try {
            const response = await fetch("/tasks", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ title: input.value })
            });
            
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const result = await response.json();
            
            if (result.success) {
                input.value = "";
                loadTasks();
                loadStats();
                alert("✅ Task added successfully!");
            } else {
                errorDiv.textContent = result.error || "Unknown error";
            }
            
        } catch (error) {
            console.error("Error adding task:", error);
            errorDiv.textContent = "Error: " + error.message;
        }
    });
    
    // Загрузка задач
    async function loadTasks() {
        try {
            const response = await fetch("/tasks");
            const data = await response.json();
            
            if (data.success && data.tasks && data.tasks.length > 0) {
                let html = "";
                data.tasks.forEach(task => {
                    html += `
                    <div class="task-item" id="task-${task.id}">
                        <input type="checkbox" ${task.completed ? "checked" : ""} 
                               onchange="toggleTask(${task.id}, this.checked)">
                        <span class="task-title ${task.completed ? "task-completed" : ""}">
                            ${task.title}
                        </span>
                        <button onclick="deleteTask(${task.id})" class="delete-btn">
                            🗑️
                        </button>
                    </div>`;
                });
                document.getElementById("tasksContainer").innerHTML = html;
            } else {
                document.getElementById("tasksContainer").innerHTML = `
                    <div style="text-align: center; color: #6c757d; padding: 40px 0;">
                        <div style="font-size: 48px; margin-bottom: 10px;">📋</div>
                        <p>No tasks yet. Add your first task!</p>
                    </div>`;
            }
        } catch (error) {
            console.error("Error loading tasks:", error);
        }
    }
    
    // Статистика
    async function loadStats() {
        try {
            const response = await fetch("/tasks/stats");
            const stats = await response.json();
            
            if (!stats.error) {
                document.getElementById("totalTasks").textContent = stats.total || 0;
                document.getElementById("activeTasks").textContent = stats.active || 0;
                document.getElementById("completedTasks").textContent = stats.completed || 0;
            }
        } catch (error) {
            console.error("Error loading stats:", error);
        }
    }
    
    // Переключение статуса
    async function toggleTask(taskId, completed) {
        try {
            const response = await fetch(`/tasks/${taskId}/toggle`, {
                method: "PUT",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ completed: completed })
            });
            
            const result = await response.json();
            
            if (result.success) {
                const taskElement = document.getElementById(`task-${taskId}`);
                const titleSpan = taskElement.querySelector(".task-title");
                
                if (completed) {
                    titleSpan.classList.add("task-completed");
                } else {
                    titleSpan.classList.remove("task-completed");
                }
                
                loadStats();
            }
        } catch (error) {
            console.error("Error toggling task:", error);
        }
    }
    
    // Удаление задачи
    async function deleteTask(taskId) {
        if (!confirm("Are you sure you want to delete this task?")) return;
        
        try {
            const response = await fetch(`/tasks/${taskId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                document.getElementById(`task-${taskId}`).remove();
                loadStats();
                
                if (!document.querySelector(".task-item")) {
                    document.getElementById("tasksContainer").innerHTML = `
                        <div style="text-align: center; color: #6c757d; padding: 40px 0;">
                            <div style="font-size: 48px; margin-bottom: 10px;">📋</div>
                            <p>No tasks yet. Add your first task!</p>
                        </div>`;
                }
            }
        } catch (error) {
            console.error("Error deleting task:", error);
        }
    }
    
    // Поиск
    async function searchTasks(query) {
        const searchError = document.getElementById("searchError");
        searchError.textContent = "";
        
        if (!query || query.trim() === "") {
            loadTasks();
            return;
        }
        
        const searchQuery = query.trim();
        
        try {
            const encodedQuery = encodeURIComponent(searchQuery);
            const response = await fetch(`/tasks/search?q=${encodedQuery}`);
            
            if (response.ok) {
                const data = await response.json();
                
                if (data.success && data.tasks && data.tasks.length > 0) {
                    let html = "";
                    data.tasks.forEach(task => {
                        const completed = task.completed ? true : false;
                        html += `
                        <div class="task-item" id="task-${task.id}">
                            <input type="checkbox" ${completed ? "checked" : ""} 
                                   onchange="toggleTask(${task.id}, this.checked)">
                            <span class="task-title ${completed ? "task-completed" : ""}">
                                ${task.title}
                            </span>
                            <button onclick="deleteTask(${task.id})" class="delete-btn">
                                🗑️
                            </button>
                        </div>`;
                    });
                    document.getElementById("tasksContainer").innerHTML = html;
                    
                    searchError.textContent = `Found ${data.tasks.length} task(s)`;
                    searchError.style.color = "#28a745";
                } else {
                    document.getElementById("tasksContainer").innerHTML = `
                        <div style="text-align: center; color: #6c757d; padding: 40px 0;">
                            <div style="font-size: 48px; margin-bottom: 10px;">🔍</div>
                            <p>No tasks found for "${searchQuery}"</p>
                        </div>`;
                    
                    searchError.textContent = "No tasks found";
                    searchError.style.color = "#6c757d";
                }
            } else {
                throw new Error(`HTTP ${response.status}`);
            }
        } catch (error) {
            console.error("Search error:", error);
            searchError.textContent = "Search error: " + error.message;
            searchError.style.color = "#dc3545";
        }
    }
    
    // Инициализация
    loadTasks();
    loadStats();
    </script>
</body>
</html>
