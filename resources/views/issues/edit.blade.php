@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="mb-4">

        <h1 class="fw-bold">
            Edit Issue
        </h1>

        <p class="text-muted">
            Update the information for this community issue.
        </p>

    </div>

    <form
        action="/issues/{{ $issue->id }}"
        method="POST"
        enctype="multipart/form-data"
        class="issue-form">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label class="form-label">
                Title
            </label>

            <input
                type="text"
                name="title"
                value="{{ $issue->title }}"
                class="form-control">

        </div>

        <div class="mb-3">

            <label class="form-label">
                Category
            </label>

            <select
                name="category"
                class="form-control">

                <option value="Traffic" {{ $issue->category == 'Traffic' ? 'selected' : '' }}>
                    Traffic
                </option>

                <option value="Safety" {{ $issue->category == 'Safety' ? 'selected' : '' }}>
                    Safety
                </option>

                <option value="Environment" {{ $issue->category == 'Environment' ? 'selected' : '' }}>
                    Environment
                </option>

                <option value="Housing" {{ $issue->category == 'Housing' ? 'selected' : '' }}>
                    Housing
                </option>

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Description
            </label>

            <textarea
                name="description"
                rows="6"
                class="form-control">{{ $issue->description }}</textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Location
            </label>

            <input
                type="text"
                name="location"
                value="{{ $issue->location }}"
                class="form-control">

        </div>

        @if($issue->photo)

            <div class="mb-4">

                <label class="form-label">
                    Current Photo
                </label>

                <div>

                    <img
                        src="{{ asset('storage/' . $issue->photo) }}"
                        class="image-preview-edit"
                        alt="Current Photo">

                </div>

            </div>

        @endif

        <div class="mb-4">

            <label class="form-label">
                Upload New Photo
            </label>

            <input
                type="file"
                name="photo"
                class="form-control">

        </div>

        <div class="d-flex gap-2">

            <button
                type="submit"
                class="btn btn-primary">
                Save Changes
            </button>

            <a
                href="/issues"
                class="btn btn-outline-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>
<script src="{{ asset('/js/translate.js') }}"></script>

@endsection