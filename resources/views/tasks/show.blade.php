@extends('layouts.app')

@section('title', $task->title . ' — TaskFlow')

@section('content')
<div style="max-width:760px;margin:0 auto;">
    <div style="margin-bottom:1rem;">
        <a href="{{ route('dashboard') }}" style="font-size:0.875rem;color:var(--tf-muted);display:inline-flex;align-items:center;gap:0.35rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @php
                $badgeClass = match ($task->status) {
                    'Completed' => 'badge-completed',
                    'In Progress' => 'badge-progress',
                    default => 'badge-pending',
                };
            @endphp

            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;margin-bottom:0.75rem;">
                <h1 style="margin:0;font-size:1.35rem;font-weight:700;">{{ $task->title }}</h1>
                <span class="badge {{ $badgeClass }}">{{ $task->status }}</span>
            </div>

            <div style="color:var(--tf-muted);font-size:0.85rem;margin-bottom:1.5rem;">
                Due Date: {{ $task->due_date ? $task->due_date->format('M d, Y') : 'Not set' }}
            </div>

            <div style="margin-bottom:1.5rem;">
                <h2 style="font-size:0.78rem;text-transform:uppercase;letter-spacing:0.04em;color:var(--tf-muted);margin:0 0 0.35rem;">Description</h2>
                <p style="margin:0;white-space:pre-line;">{{ $task->description ?: 'No description provided.' }}</p>
            </div>

            <div style="display:flex;gap:0.5rem;">
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-primary">Edit Task</a>
                <button
                    type="button"
                    class="btn btn-sm btn-danger-outline"
                    data-delete-trigger
                    data-delete-url="{{ route('tasks.destroy', $task) }}"
                    data-task-title="{{ $task->title }}"
                >
                    Delete Task
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
