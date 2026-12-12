@extends('layouts.app')

@section('title', 'Dashboard — TaskFlow')

@section('content')
@php
    $completionRate = $stats['total'] > 0 ? round(($stats['completed'] / $stats['total']) * 100) : 0;
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Welcome back, {{ auth()->user()->name }}</h1>
        <p class="page-subtitle">Here is what's happening with your tasks today.</p>
    </div>
    <div>
        <a href="#create-task-card" class="btn btn-primary" onclick="document.getElementById('title')?.focus();">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Add Task</span>
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-alert-close aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Please fix the following errors:</strong>
        <ul style="margin:0.35rem 0 0 1.25rem;padding:0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-alert-close aria-label="Close"></button>
    </div>
@endif

{{-- Statistics Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
        </div>
        <span class="stat-icon total">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        </span>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Pending</div>
            <div class="stat-value" style="color:var(--tf-warning);">{{ $stats['pending'] }}</div>
        </div>
        <span class="stat-icon pending">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </span>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">In Progress</div>
            <div class="stat-value" style="color:var(--tf-primary);">{{ $stats['in_progress'] }}</div>
        </div>
        <span class="stat-icon progress">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
        </span>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Completed</div>
            <div class="stat-value" style="color:var(--tf-success);">{{ $stats['completed'] }}</div>
        </div>
        <span class="stat-icon completed">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </span>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Overdue</div>
            <div class="stat-value" style="color:var(--tf-danger);">{{ $stats['overdue'] }}</div>
        </div>
        <span class="stat-icon overdue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </span>
    </div>
</div>

{{-- Completion Progress --}}
<div class="progress-card">
    <div class="progress-header">
        <span>Task Completion Progress</span>
        <span style="color:var(--tf-primary);">{{ $completionRate }}% ({{ $stats['completed'] }} of {{ $stats['total'] }})</span>
    </div>
    <div class="progress-track">
        <div class="progress-fill" style="width: {{ $completionRate }}%;"></div>
    </div>
</div>

{{-- Main Workspace --}}
<div class="workspace-grid">
    {{-- Create Task Card --}}
    <div class="card" id="create-task-card">
        <div class="card-header">
            <h2 class="card-title">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--tf-primary)" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                <span>Create New Task</span>
            </h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.store') }}" novalidate>
                @csrf

                <div class="form-group">
                    <label for="title" class="form-label">Title <span style="color:var(--tf-danger);">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="e.g., Prepare sprint demo"
                        maxlength="255"
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Optional details..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected(old('status', 'Pending') === $statusOption)>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input
                        type="date"
                        id="due_date"
                        name="due_date"
                        value="{{ old('due_date') }}"
                        class="form-control @error('due_date') is-invalid @enderror"
                    >
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-block">Add Task</button>
            </form>
        </div>
    </div>

    {{-- Task Overview & Table --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title-row">
                <h2 class="card-title">Task Overview</h2>
                <span class="badge badge-neutral">{{ $tasks->total() }} matching</span>
            </div>

            <form method="GET" action="{{ route('dashboard') }}" class="filter-bar">
                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] }}"
                    class="form-control"
                    placeholder="Search by title or description..."
                    aria-label="Search tasks"
                >
                <select name="status" class="form-select" aria-label="Filter by status">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $statusOption)
                        <option value="{{ $statusOption }}" @selected($filters['status'] === $statusOption)>
                            {{ $statusOption }}
                        </option>
                    @endforeach
                </select>
                <div style="display:flex;gap:0.35rem;">
                    <button type="submit" class="btn btn-primary btn-sm" style="flex:1;">Filter</button>
                    @if ($filters['search'] !== '' || $filters['status'] !== '')
                        <a href="{{ route('dashboard') }}" class="btn btn-outline btn-sm" title="Reset filters" aria-label="Reset filters">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($tasks->isEmpty())
            <div class="empty-state">
                <div style="margin:0 auto 1rem;width:88px;height:68px;">
                    <svg width="88" height="68" viewBox="0 0 88 68" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="8" y="10" width="72" height="50" rx="10" fill="#EEF2FF" stroke="#C7D2FE" stroke-width="1.5"/>
                        <rect x="18" y="22" width="32" height="6" rx="3" fill="#818CF8"/>
                        <rect x="18" y="34" width="52" height="5" rx="2.5" fill="#CBD5E1"/>
                        <rect x="18" y="44" width="38" height="5" rx="2.5" fill="#CBD5E1"/>
                        <circle cx="70" cy="18" r="10" fill="#4F46E5"/>
                        <path d="M66 18L69 21L74 15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <p style="font-weight:700;font-size:1rem;margin:0 0 0.3rem;">No tasks found</p>
                <p style="color:var(--tf-muted);font-size:0.875rem;margin:0;">Create a new task on the left or adjust your search and status filters.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="task-table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            @php
                                $badgeClass = match ($task->status) {
                                    'Completed' => 'badge-completed',
                                    'In Progress' => 'badge-progress',
                                    default => 'badge-pending',
                                };
                                $isOverdue = $task->status !== 'Completed' && $task->due_date && $task->due_date->isPast() && ! $task->due_date->isToday();
                            @endphp
                            <tr class="{{ $isOverdue ? 'task-row-overdue' : '' }}">
                                <td>
                                    <a href="{{ route('tasks.show', $task) }}" class="task-title-link">
                                        {{ $task->title }}
                                    </a>
                                    @if ($task->description)
                                        <div class="task-desc-preview">{{ $task->description }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">{{ $task->status }}</span>
                                </td>
                                <td class="{{ $isOverdue ? 'due-overdue' : 'due-normal' }}" style="font-size:0.84rem;white-space:nowrap;">
                                    {{ $task->due_date ? $task->due_date->format('M d, Y') : '—' }}
                                    @if ($isOverdue)
                                        <span style="font-size:0.72rem;display:block;">Overdue</span>
                                    @endif
                                </td>
                                <td style="text-align:right;white-space:nowrap;">
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline" title="Edit task" aria-label="Edit {{ $task->title }}">
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-danger-outline"
                                        title="Delete task"
                                        aria-label="Delete {{ $task->title }}"
                                        data-delete-trigger
                                        data-delete-url="{{ route('tasks.destroy', $task) }}"
                                        data-task-title="{{ $task->title }}"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($tasks->hasPages())
                <div class="card-footer">
                    {{ $tasks->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
