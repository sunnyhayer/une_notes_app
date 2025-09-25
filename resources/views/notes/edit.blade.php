@extends('layouts.app')

@section('content')

<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>{{ __('Edit Note') }}</h2>
            </div>
        </div>
    </div>
</div>


<div class="card-styles">
    <div class="card-style-3">
        <div class="card-content">
            <form method="POST" action="{{ route('notes.update', $note) }}">
                @csrf
                @method('PUT')
                
                <div class="input-style-1">
                    <label for="title">{{ __('Title') }} <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $note->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-style-1">
                    <label for="description">{{ __('Description') }} <span class="text-danger">*</span></label>
                    <textarea id="description" name="description" rows="8" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $note->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="input-style-1">
                            <label for="deadline">{{ __('Deadline') }} <span class="text-danger">*</span></label>
                            <input type="datetime-local" id="deadline" name="deadline" class="form-control @error('deadline') is-invalid @enderror" value="{{ old('deadline', $note->deadline ? $note->deadline->format('Y-m-d\TH:i') : '') }}" required>
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-style-1">
                            <label for="status">{{ __('Status') }}</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="Pending" {{ old('status', $note->status) == 'Pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                                <option value="Processing" {{ old('status', $note->status) == 'Processing' ? 'selected' : '' }}>{{ __('Processing') }}</option>
                                <option value="Completed" {{ old('status', $note->status) == 'Completed' ? 'selected' : '' }}>{{ __('Completed') }}</option>
                                <option value="Cancelled" {{ old('status', $note->status) == 'Cancelled' ? 'selected' : '' }}>{{ __('Cancelled') }}</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('notes.show', $note) }}" class="main-btn light-btn btn-hover">{{ __('Cancel') }}</a>
                    <button type="submit" class="main-btn primary-btn btn-hover">{{ __('Update Note') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection