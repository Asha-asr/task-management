<x-app-layout>

<div class="p-6">

    <h2 class="text-2xl font-bold mb-4">
        Dashboard
    </h2>

    <div class="mb-6">
        <a href="{{ route('tasks.index') }}"
           class="px-4 py-2 bg-blue-500 text-white rounded">
            View All Tasks
        </a>

        <a href="{{ route('tasks.create') }}"
           class="px-4 py-2 bg-green-500 text-white rounded ml-2">
            Create Task
        </a>
    </div>


    <div>
       
        <h3>Total Tasks: {{ $totalTasks }}</h3>
        <h3>Pending Tasks: {{ $pendingTasks }}</h3>
        <h3>Completed Tasks: {{ $completedTasks }}</h3>
        <h3>High Priority Tasks: {{ $highPriorityTasks }}</h3>
    </div>

</div>

</x-app-layout>