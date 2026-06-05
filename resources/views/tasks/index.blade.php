<x-app-layout>

    <div class="p-6">

        <h2 class="text-2xl font-bold mb-4">
            Tasks
        </h2>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('tasks.create') }}">
            Create New Task
        </a>

        <br><br>

         <form method="GET" action="{{ route('tasks.index') }}">

            <input type="text"
                name="search"
                placeholder="Search Title"
                value="{{ request('search') }}">

            <select name="status">
                <option value="">All Status</option>
                <option value="pending"
                    {{ request('status') == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="completed"
                    {{ request('status') == 'completed' ? 'selected' : '' }}>
                    Completed
                </option>
                <option value="in_progress"
                    {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                    In Progress
                </option>
            </select>

            <select name="priority">
                <option value="">All Priority</option>
                <option value="high"
                    {{ request('priority') == 'high' ? 'selected' : '' }}>
                    High
                </option>
                <option value="medium"
                    {{ request('priority') == 'medium' ? 'selected' : '' }}>
                    Medium
                </option>
                <option value="low"
                    {{ request('priority') == 'low' ? 'selected' : '' }}>
                    Low
                </option>
            </select>

            <button type="submit">
                Search
            </button>

        </form>

        <br>
        <table border="1" cellpadding="10">

            <tr>
            <th>#</th>
            <th>Title</th>
            <th>Assigned User</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Actions</th>
            <th>AI Summary</th>
        </tr>

        @foreach($tasks as $task)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                <a href="{{ route('tasks.show', $task->id) }}">
                    {{ $task->title }}
                </a>
            </td>
            <td>{{ $task->assignedUser->name ?? 'N/A' }}</td>
            <td>{{ $task->priority }}</td>
            <td>{{ $task->status }}</td>
            <td>
                @can('update', $task)
                <a href="{{ route('tasks.edit', $task->id) }}">
                    Edit
                </a>
                @endcan

            @can('delete', $task)
                <form action="{{ route('tasks.destroy', $task->id) }}"
                    method="POST"
                    style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            onclick="return confirm('Delete this task?')">
                        Delete
                    </button>

                </form>
            @endcan            
        </td>
            <td>{{ $task->ai_summary }}</td>
        </tr>

        @endforeach

        </table>
        {{ $tasks->links() }}
    </div>

</x-app-layout>