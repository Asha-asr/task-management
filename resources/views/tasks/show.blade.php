<x-app-layout>

<div class="p-6">

    <h2>{{ $task->title }}</h2>

    <p>
        <strong>Description:</strong>
        {{ $task->description }}
    </p>

    <p>
        <strong>Priority:</strong>
        {{ $task->priority }}
    </p>

    <p>
        <strong>Status:</strong>
        {{ $task->status }}
    </p>

    <p>
        <strong>AI Summary:</strong>
        {{ $task->ai_summary }}
    </p>

    <p>
        <strong>AI Priority:</strong>
        {{ $task->ai_priority }}
    </p>

</div>

</x-app-layout>