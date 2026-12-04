@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h1 class="mb-4">
        Community Issues
    </h1>

    @forelse($issues as $issue)

        <div class="issue-card">

            <div class="issue-content">

                <div class="issue-image">

                    @if($issue->photo)

                        <img
                            src="{{ asset('storage/' . $issue->photo) }}"
                            alt="Issue Photo">

                    @else

                        <div class="no-image">
                            📷
                        </div>

                    @endif

                </div>

                <div class="issue-info">

                    <h3>{{ $issue->title }}</h3>

                    <p>
                        {{ $issue->description }}
                    </p>

                    <p>
                        {{ $issue->location }}
                    </p>

                    <p>
                        {{ $issue->category }}
                    </p>

                    <div class="issue-footer">

                        <span class="supporters">
                            {{ $issue->votes }} Supporters
                        </span>

                        <span class="status">
                            {{ $issue->status }}
                        </span>

                    </div>

                    <div class="action-buttons">

                        <form
                            action="/issues/{{ $issue->id }}/support"
                            method="POST">

                            @csrf

                            <button
                                type="submit"
                                class="btn btn-primary btn-sm">
                                Support
                            </button>

                        </form>

                        <a
                            href="/issues/{{ $issue->id }}/edit"
                            class="btn btn-warning btn-sm">
                             Edit
                        </a>

                        <form
                            action="/issues/{{ $issue->id }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm">
                                🗑 Delete
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="alert alert-info">
            No issues reported yet.
        </div>

    @endforelse

</div>
<script src="{{ asset('/js/translate.js') }}"></script>

@endsection