@extends('common.main')

@section('title', 'Edit Post')

@section('content')

<style>
    body {
        background-color: #e9ecef;
    }

    .post-card {
        border: 1px solid #dcdcdc;
        border-radius: 6px;
        background: #f8f9fa;
        overflow: hidden;
    }

    .card-header-custom {
        background: #0d6efd;
        color: white;
        font-weight: 600;
        padding: 12px 18px;
        font-size: 18px;
    }

    .form-control,
    .form-select {
        border-radius: 6px;
    }
</style>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-6">

            <div class="post-card shadow-sm">

                <div class="card-header-custom">
                    Edit Post
                </div>

                <div class="p-4">

                    {{-- VALIDATION ERRORS --}}
                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form
                        method="POST"
                        action="{{ route('post.edit-submit', $post->id) }}"
                    >

                        @csrf

                        <!-- TITLE -->
                        <div class="mb-3">

                            <label class="form-label">
                                Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                value="{{ old('title', $post->title) }}"
                            >

                        </div>

                        <!-- DESCRIPTION -->
                        <div class="mb-3">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="5"
                            >{{ old('description', $post->description) }}</textarea>

                        </div>

                        <!-- STATUS -->
                        <div class="mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                class="form-select"
                                name="status"
                            >

                                @foreach($statuses as $status)

                                    <option
                                        value="{{ $status->id }}"
                                        {{ $post->status == $status->id ? 'selected' : '' }}
                                    >
                                        {{ $status->display_name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- BUTTON -->
                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Update Post
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection