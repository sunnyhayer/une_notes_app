@extends('layouts.app')

@section('content')

<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>{{ $note->title }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card-styles">
    <div class="card-style-3">
        <div class="card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4>{{ $note->title }}</h4>
                    <div class="d-flex gap-2 mt-2">
                        <span class="badge bg-{{ $note->status == 'Completed' ? 'success' : ($note->status == 'Processing' ? 'info' : ($note->status == 'Pending' ? 'warning' : 'danger')) }}">
                            {{ $note->status }}
                        </span>
                    </div>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        {{ __('Actions') }}
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('notes.edit', $note) }}">{{ __('Edit') }}</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('notes.destroy', $note) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('{{ __('Are you sure you want to delete this note?') }}')">
                                    {{ __('Delete') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mb-4">
                <h6>{{ __('Description') }}</h6>
                <div class="border p-3 rounded" style="background-color: #f8f9fa;">
                    {!! nl2br(e($note->description)) !!}
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <h6>{{ __('Note Details') }}</h6>
                    <ul class="list-unstyled">
                        <li><strong>{{ __('Created:') }}</strong> {{ $note->created_at->format('M d, Y H:i') }}</li>
                        <li><strong>{{ __('Updated:') }}</strong> {{ $note->updated_at->format('M d, Y H:i') }}</li>
                        <li><strong>{{ __('Deadline:') }}</strong> {{ $note->deadline->format('M d, Y H:i') }}</li>
                    </ul>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('notes.index') }}" class="main-btn light-btn btn-hover">{{ __('Back to Notes') }}</a>
                <a href="{{ route('notes.edit', $note) }}" class="main-btn primary-btn btn-hover">{{ __('Edit Note') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection