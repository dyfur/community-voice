@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h1 class="mb-4">
        Report an Issue
    </h1>

    <form class="issue-form" action="/issues" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text"
                   name="title"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Category</label>

            <select name="category"
                    class="form-control">

                <option>Traffic</option>
                <option>Safety</option>
                <option>Environment</option>
                <option>Housing</option>

            </select>

        </div>

        <div class="mb-3">
            <label>Description</label>

            <textarea
                name="description"
                rows="5"
                class="form-control"></textarea>

        </div>

        <div class="mb-3">
            <label>Location</label>

            <input
                type="text"
                name="location"
                class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">
                Photo
            </label>
            <input
                type="file"
                name="photo"
                id="photo"
                class="form-control">
            <img
                id="preview"
                class="image-preview"
                src="">
            </div>

        <button class="btn btn-primary">
            Submit Issue
        </button>

    </form>

</div>
<script src="{{ asset('/js/translate.js') }}"></script>

@endsection