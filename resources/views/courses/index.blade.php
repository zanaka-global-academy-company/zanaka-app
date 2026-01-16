@extends('layouts.app')

@section('title', 'Courses - ' . config('app.name'))

@push('styles')
<style>
    .page-header {
        margin-bottom: 2rem;
        text-align: center;
    }
    .page-header h1 {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        color: #2d3748;
    }
    .page-header p {
        font-size: 1.2rem;
        color: #718096;
    }
    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    .course-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }
    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .course-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 4rem;
    }
    .course-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .course-content {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .course-title {
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #2d3748;
    }
    .course-description {
        color: #718096;
        margin-bottom: 1rem;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .course-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid #e2e8f0;
        font-size: 0.9rem;
        color: #718096;
    }
    .course-instructor {
        font-weight: 500;
    }
    .course-duration {
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    .course-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }
    .btn-small {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
        flex: 1;
    }
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
    }
    .empty-state-icon {
        font-size: 5rem;
        margin-bottom: 1rem;
    }
    .empty-state h2 {
        font-size: 1.8rem;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    .empty-state p {
        color: #718096;
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Explore Our Courses</h1>
    <p>Discover quality learning experiences designed for your success</p>
</div>

@if($courses->count() > 0)
    <div class="courses-grid">
        @foreach($courses as $course)
            <div class="course-card">
                <div class="course-image">
                    @if($course->preview_image)
                        <img src="{{ asset('storage/' . $course->preview_image) }}" alt="{{ $course->title }}">
                    @else
                        📚
                    @endif
                </div>
                <div class="course-content">
                    <h2 class="course-title">{{ $course->title }}</h2>
                    <p class="course-description">
                        {{ $course->description ?? 'No description available.' }}
                    </p>
                    <div class="course-meta">
                        <span class="course-instructor">
                            👤 {{ $course->instructor ?? config('academy.default_instructor') }}
                        </span>
                        @if($course->duration_hours > 0)
                            <span class="course-duration">
                                ⏱️ {{ $course->duration_hours }}h
                            </span>
                        @endif
                    </div>
                    <div class="course-actions">
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-small">View Course</a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-small btn-secondary">Edit</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pagination">
        {{ $courses->links() }}
    </div>
@else
    <div class="empty-state">
        <div class="empty-state-icon">📚</div>
        <h2>No Courses Yet</h2>
        <p>Start building your learning platform by creating your first course!</p>
        <a href="{{ route('courses.create') }}" class="btn">Create Your First Course</a>
    </div>
@endif
@endsection
