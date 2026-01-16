@extends('layouts.app')

@section('title', $course->title . ' - ' . config('app.name'))

@push('styles')
<style>
    .course-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 3rem 0;
        border-radius: 12px;
        margin-bottom: 2rem;
    }
    .course-header-content {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .course-header h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    .course-header-meta {
        display: flex;
        gap: 2rem;
        font-size: 1.1rem;
        opacity: 0.9;
    }
    .course-preview {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        margin-bottom: 2rem;
    }
    .course-preview-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 8rem;
    }
    .course-preview-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .course-body {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }
    .course-main {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
    }
    .course-main h2 {
        font-size: 1.8rem;
        margin-bottom: 1rem;
        color: #2d3748;
    }
    .course-description {
        color: #4a5568;
        line-height: 1.8;
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }
    .course-sidebar {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        height: fit-content;
    }
    .course-sidebar h3 {
        font-size: 1.3rem;
        margin-bottom: 1rem;
        color: #2d3748;
    }
    .course-info-item {
        padding: 0.75rem 0;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .course-info-item:last-child {
        border-bottom: none;
    }
    .course-info-label {
        color: #718096;
        font-weight: 500;
    }
    .course-info-value {
        color: #2d3748;
        font-weight: 600;
    }
    .course-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    .course-actions .btn {
        flex: 1;
    }
    .lessons-section {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        margin-top: 2rem;
    }
    .lessons-section h2 {
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
        color: #2d3748;
    }
    .lesson-item {
        padding: 1rem;
        background: #f7fafc;
        border-radius: 8px;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .lesson-order {
        background: #667eea;
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    .lesson-info {
        flex-grow: 1;
    }
    .lesson-title {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.25rem;
    }
    .lesson-duration {
        font-size: 0.9rem;
        color: #718096;
    }
    .no-lessons {
        text-align: center;
        padding: 2rem;
        color: #718096;
    }
    @media (max-width: 768px) {
        .course-body {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="course-header">
    <div class="course-header-content">
        <h1>{{ $course->title }}</h1>
        <div class="course-header-meta">
            <span>👤 {{ $course->instructor ?? config('academy.default_instructor') }}</span>
            @if($course->duration_hours > 0)
                <span>⏱️ {{ $course->duration_hours }} Hours</span>
            @endif
            <span>📚 {{ $course->lessons->count() }} Lessons</span>
        </div>
    </div>
</div>

<div class="course-preview">
    <div class="course-preview-image">
        @if($course->preview_image)
            <img src="{{ asset('storage/' . $course->preview_image) }}" alt="{{ $course->title }}">
        @else
            📚
        @endif
    </div>
</div>

<div class="course-body">
    <div class="course-main">
        <h2>About This Course</h2>
        <div class="course-description">
            {{ $course->description ?? 'No description available for this course yet.' }}
        </div>

        <div class="course-actions">
            <a href="{{ route('courses.edit', $course) }}" class="btn">Edit Course</a>
            <form action="{{ route('courses.destroy', $course) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Are you sure you want to delete this course?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" style="width: 100%;">Delete Course</button>
            </form>
        </div>
    </div>

    <div class="course-sidebar">
        <h3>Course Information</h3>
        <div class="course-info-item">
            <span class="course-info-label">Status</span>
            <span class="course-info-value">
                {{ $course->is_published ? '✅ Published' : '⏸️ Draft' }}
            </span>
        </div>
        <div class="course-info-item">
            <span class="course-info-label">Lessons</span>
            <span class="course-info-value">{{ $course->lessons->count() }}</span>
        </div>
        <div class="course-info-item">
            <span class="course-info-label">Duration</span>
            <span class="course-info-value">{{ $course->duration_hours }}h</span>
        </div>
        <div class="course-info-item">
            <span class="course-info-label">Created</span>
            <span class="course-info-value">{{ $course->created_at->format('M d, Y') }}</span>
        </div>
    </div>
</div>

<div class="lessons-section">
    <h2>Course Lessons</h2>
    @if($course->lessons->count() > 0)
        @foreach($course->lessons as $lesson)
            <div class="lesson-item">
                <div class="lesson-order">{{ $lesson->order }}</div>
                <div class="lesson-info">
                    <div class="lesson-title">{{ $lesson->title }}</div>
                    @if($lesson->duration_minutes > 0)
                        <div class="lesson-duration">⏱️ {{ $lesson->duration_minutes }} minutes</div>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <div class="no-lessons">
            <p>No lessons have been added to this course yet.</p>
        </div>
    @endif
</div>
@endsection
