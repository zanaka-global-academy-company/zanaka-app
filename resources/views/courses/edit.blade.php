@extends('layouts.app')

@section('title', 'Edit Course - ' . config('app.name'))

@push('styles')
<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
    }
    .form-header {
        margin-bottom: 2rem;
    }
    .form-header h1 {
        font-size: 2rem;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-group label {
        display: block;
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: #2d3748;
    }
    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group input[type="file"],
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }
    .form-group .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .form-group input[type="checkbox"] {
        width: auto;
        cursor: pointer;
    }
    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    .form-actions .btn {
        flex: 1;
    }
    .error {
        color: #e53e3e;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    .preview-container {
        margin-top: 1rem;
        border: 2px dashed #cbd5e0;
        border-radius: 8px;
        padding: 1rem;
        text-align: center;
    }
    .preview-image {
        max-width: 100%;
        max-height: 300px;
        border-radius: 8px;
        margin-top: 1rem;
    }
    .current-image {
        margin-top: 1rem;
    }
    .current-image img {
        max-width: 100%;
        max-height: 200px;
        border-radius: 8px;
    }
</style>
@endpush

@section('content')
<div class="form-container">
    <div class="form-header">
        <h1>Edit Course</h1>
        <p style="color: #718096;">Update the course details</p>
    </div>

    <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data" id="courseForm">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Course Title *</label>
            <input type="text" id="title" name="title" value="{{ old('title', $course->title) }}" required>
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Course Description</label>
            <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="instructor">Instructor Name</label>
            <input type="text" id="instructor" name="instructor" value="{{ old('instructor', $course->instructor) }}">
            @error('instructor')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="duration_hours">Duration (Hours)</label>
            <input type="number" id="duration_hours" name="duration_hours" value="{{ old('duration_hours', $course->duration_hours) }}" min="0">
            @error('duration_hours')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="preview_image">Course Preview Image</label>
            @if($course->preview_image)
                <div class="current-image">
                    <p style="color: #718096; margin-bottom: 0.5rem;">Current Image:</p>
                    <img src="{{ asset('storage/' . $course->preview_image) }}" alt="{{ $course->title }}">
                </div>
            @endif
            <input type="file" id="preview_image" name="preview_image" accept="image/*" onchange="previewImage(this)" style="margin-top: 1rem;">
            <div id="imagePreview" class="preview-container" style="display: none;">
                <p style="color: #718096; margin-bottom: 0.5rem;">New Image Preview:</p>
                <img id="previewImg" class="preview-image" alt="Preview">
            </div>
            @error('preview_image')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="checkbox-wrapper">
                <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $course->is_published) ? 'checked' : '' }}>
                <label for="is_published" style="margin: 0;">Publish this course</label>
            </div>
            @error('is_published')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn">Update Course</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }
</script>
@endpush
@endsection
