<x-app-layout>

<div class="max-w-4xl mx-auto p-6">

    <h2 class="text-2xl font-bold mb-6">
        Edit Task
    </h2>

    
<form method="POST"
      action="{{ route('tasks.update', $task->id) }}">
      @method('PUT')
        @csrf

        <div class="mb-4">

            <label>Title</label>

            <input type="text"
                   name="title"
                   class="border w-full p-2" value="{{ $task->title }}">

        </div>

        <div class="mb-4">

            <label>Description</label>

            <textarea name="description"
                      class="border w-full p-2">
            {{ $task->description }}</textarea>

        </div>

        <div class="mb-4">

            <label>Priority</label>

            <select name="priority"
                    class="border w-full p-2">

                <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>
                    Low
                </option>

                <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>
                    Medium
                </option>

                <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>
                    High
                </option>

            </select>

        </div>

        <div class="mb-4">

            <label>Status</label>

            <select name="status"
                    class="border w-full p-2">

                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>
                    In Progress
                </option>

                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>
                    Completed
                </option>

            </select>

        </div>

        <div class="mb-4">

            <label>Due Date</label>

            <input type="date"
                   name="due_date"
                   class="border w-full p-2" value="{{ $task->due_date }}">

        </div>

        <div class="mb-4">

            <label>Assign User</label>

            <select name="assigned_to"
                    class="border w-full p-2">

                @foreach($users as $user)

                    <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>

                @endforeach

            </select>

        </div>

       <div class="mt-4">
        <button type="submit">
            Update Task
        </button>
    </div>

    </form>

</div>

</x-app-layout>