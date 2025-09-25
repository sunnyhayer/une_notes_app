@extends('layouts.app')

@section('content')

<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>{{ __('My Notes') }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card-styles">
    <!-- Add Note Button -->
    <div class="card-style-3 mb-30">
        <div class="card-content">
            <div class="d-flex justify-content-between align-items-center">
                <h4>{{ __('All Notes') }}</h4>
                <a href="{{ route('notes.create') }}" class="main-btn primary-btn btn-hover">
                    <i class="lni lni-plus me-2"></i>{{ __('Add New Note') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Notes List -->
    @if($notes->count() > 0)
        <div class="row">
            @foreach($notes as $note)
            <div class="col-lg-6 col-xl-4 mb-30">
                <div class="card-style-3">
                    <div class="card-content">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title">{{ $note->title }}</h5>
                            <div class="dropdown">
                                <button class="btn btn-link" type="button" data-bs-toggle="dropdown">
                                    <i class="lni lni-more-alt"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('notes.show', $note) }}">{{ __('View') }}</a></li>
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
                        
                        <p class="card-text">{{ Str::limit($note->description, 100) }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2">
                                <span class="badge bg-{{ $note->status == 'Completed' ? 'success' : ($note->status == 'Processing' ? 'info' : ($note->status == 'Pending' ? 'warning' : 'danger')) }}">
                                    {{ $note->status }}
                                </span>
                            </div>
                            <small class="text-muted">{{ $note->created_at->diffForHumans() }}</small>
                        </div>
                        
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="lni lni-calendar"></i> {{ __('Deadline:') }} {{ $note->deadline->format('M d, Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $notes->links() }}
        </div>
    @else
        <div class="card-style-3">
            <div class="card-content text-center py-5">
                <i class="lni lni-file-empty" style="font-size: 3rem; color: #ccc;"></i>
                <h4 class="mt-3">{{ __('No notes found') }}</h4>
                <p class="text-muted">{{ __('Start by creating your first note!') }}</p>
                <a href="{{ route('notes.create') }}" class="main-btn primary-btn btn-hover">
                    <i class="lni lni-plus me-2"></i>{{ __('Create Note') }}
                </a>
            </div>
        </div>
    @endif
</div>
@endsection