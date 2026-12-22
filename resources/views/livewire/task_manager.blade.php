<div class="container" style="max-width: 700px;">
    
    <!-- ترويسة التطبيق -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary mb-2"> Task Management System</h2>
        <p class="text-muted">Make your life easier by organizing your tasks</p>
    </div>

    <!--  إضافة مهمة -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-4">
            <h5 class="fw-bold text-dark mb-3"> Add a new task</h5>
            
            <form wire:submit.prevent="addTask">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Task title</label>
                    <input type="text" wire:model="title" class="form-control rounded-3 border-light-subtle bg-light py-2" placeholder="ما الذي ترغب بإنجازه اليوم؟">
                    @error('title') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">description(optional)</label>
                    <textarea wire:model="description" class="form-control rounded-3 border-light-subtle bg-light py-2" rows="2" placeholder="أضف تفاصيل إضافية..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold shadow-sm">
                    Add task to the list
                </button>
            </form>
        </div>
    </div>

    <!-- قائمة المهام -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-body p-4">
            <h5 class="fw-bold text-dark mb-3"> Current tasks</h5>

            @if(count($tasks) > 0)
                <div class="d-flex flex-column gap-3">
                    @foreach($tasks as $task)
                        @php
                            
                            $taskId = is_array($task) ? $task['id'] : $task->id;
                            $taskTitle = is_array($task) ? $task['title'] : $task->title;
                            $taskCompleted = is_array($task) ? ($task['completed'] ?? false) : ($task->is_completed ?? false);
                            $taskDesc = is_array($task) ? ($task['description'] ?? null) : ($task->description ?? null);
                        @endphp

                        <div class="p-3 border rounded-3 bg-light d-flex justify-content-between align-items-center shadow-sm">
                            <div>
                                <h6 class="fw-bold mb-1 {{ $taskCompleted ? 'text-decoration-line-through text-muted' : 'text-dark' }}">
                                    {{ $taskTitle }}
                                </h6>
                                @if($taskDesc)
                                    <p class="text-muted small mb-0">{{ $taskDesc }}</p>
                                @endif
                            </div>

                            <div class="d-flex gap-2">
                                <button wire:click="toggleComplete({{ $taskId }})" class="btn btn-sm {{ $taskCompleted ? 'btn-secondary' : 'btn-success' }} rounded-pill px-3">
                                    {{ $taskCompleted ?'unCompleted' : 'Completed' }}
                                </button>

                                <button wire:click="deleteTask({{ $taskId }})" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                   delete
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <p class="mb-0">There are no current tasks. Add your first task above</p>
                </div>
            @endif
        </div>
    </div>

</div>