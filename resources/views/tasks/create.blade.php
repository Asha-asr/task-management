<x-app-layout>

<div class="max-w-4xl mx-auto p-6">

    <h2 class="text-2xl font-bold mb-6">
        Create Task
    </h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('tasks.store') }}">

        @csrf

        <div class="mb-4">

            <label>Title</label>

            <input type="text"
                   name="title"
                   class="border w-full p-2">

        </div>

        <div class="mb-4">

            <label>Description</label>

            <textarea name="description"
                      class="border w-full p-2">
            </textarea>

        </div>

        <div class="mb-4">

            <label>Priority</label>

            <select name="priority"
                    class="border w-full p-2">

                <option value="low">
                    Low
                </option>

                <option value="medium">
                    Medium
                </option>

                <option value="high">
                    High
                </option>

            </select>

        </div>

        <div class="mb-4">

            <label>Status</label>

            <select name="status"
                    class="border w-full p-2">

                <option value="pending">
                    Pending
                </option>

                <option value="in_progress">
                    In Progress
                </option>

                <option value="completed">
                    Completed
                </option>

            </select>

        </div>

        <div class="mb-4">

            <label>Due Date</label>

            <input type="date"
                   name="due_date"
                   class="border w-full p-2">

        </div>

        <div class="mb-4">

            <label>Assign User</label>

            <select name="assigned_to"
                    class="border w-full p-2">

                @foreach($users as $user)

                    <option value="{{ $user->id }}">
                        {{ $user->name }}
                    </option>

                @endforeach

            </select>

        </div>

       <div class="mt-4">
        <button type="submit">
            Save Task
        </button>
    </div>

    </form>

</div>

</x-app-layout>