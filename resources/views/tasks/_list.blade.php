@if($tasks->count() > 0)
    <div>
        @foreach($tasks as $task)
            <div class="task-item">
                <!-- Чекбокс -->
                <button class="task-toggle" data-id="{{ $task->id }}">
                    @if($task->completed)
                        <span style="color: #198754; font-size: 16px;">✓</span>
                    @endif
                </button>
                
                <!-- Текст задачи -->
                <div style="flex: 1; {{ $task->completed ? 'task-completed' : '' }}">
                    <div style="font-size: 16px;">{{ $task->title }}</div>
                    <div style="font-size: 12px; color: #6c757d; margin-top: 5px;">
                        {{ $task->created_at->diffForHumans() }}
                    </div>
                </div>
                
                <!-- Кнопка удаления -->
                <button class="task-delete" data-id="{{ $task->id }}">
                    🗑️
                </button>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center text-muted" style="padding: 40px 0;">
        <div style="font-size: 48px; margin-bottom: 10px;">📭</div>
        <p>No tasks found</p>
    </div>
@endif