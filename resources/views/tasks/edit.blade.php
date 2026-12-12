@extends('layouts.app')

@section('title', 'Edit Task — TaskFlow')

@section('content')
<div style="max-width:620px;margin:0 auto;">
    <div style="margin-bottom:1rem;">
        <a href="{{ route('dashboard') }}" style="font-size:0.875rem;color:var(--tf-muted);display:inline-flex;align-items:center;gap:0.35rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h1 class="card-title">Edit Task</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.update', $task) }}" novalidate>
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="title" class="form-label">Title <span style="color:var(--tf-danger);">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $task->title) }}"
                        class="form-control @error('title') is-invalid @enderror"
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
                        rows="4"
                        class="form-control @error('description') is-invalid @enderror"
                    >{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected(old('status', $task->status) === $statusOption)>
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
                        value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                        class="form-control @error('due_date') is-invalid @enderror"
                    >
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex;gap:0.5rem;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
