<div class="table-wrap" role="region" aria-label="Task list" tabindex="0">
    <table class="task-table {{ $showCreatedAt ? 'all-tasks-table' : 'today-table' }}">
        <caption class="sr-only">{{ $showCreatedAt ? 'All tasks ordered by date' : 'Tasks scheduled for today' }}</caption>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Task Title</th>
                <th scope="col">Status</th>
                <th scope="col">{{ $showCreatedAt ? 'Task Date' : 'Date' }}</th>
                @if($showCreatedAt)
                    <th scope="col">Created At</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
                <tr>
                    <td class="id-cell">{{ $task->id }}</td>
                    <td class="title-cell">{{ $task->title }}</td>
                    <td class="status-cell">{{ ucfirst($task->status) }}</td>
                    <td class="date-cell">{{ $task->task_date->format('Y-m-d') }}</td>
                    @if($showCreatedAt)
                        <td class="date-cell">{{ $task->created_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $showCreatedAt ? 5 : 4 }}" class="empty-state">
                        {{ $showCreatedAt ? 'No tasks have been added yet.' : 'No tasks are scheduled for today.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
