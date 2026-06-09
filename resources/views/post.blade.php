@extends('common.main')
@section('title', 'Posts Page')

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

    .form-control {
        border-radius: 6px;
    }

    .table thead th {
        background-color: #212529;
        color: white;
        text-align: center;
    }

    .table tbody td {
        vertical-align: middle;
        text-align: center;
    }

    .empty-row {
        text-align: center;
        color: #6c757d;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center g-4">
        <!-- CREATE POST -->
        <div class="col-lg-7 col-md-7">
            <div class="post-card shadow-sm">
                <div class="card-header-custom">
                    Create New Post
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

                    <form method="POST" action="/post">
                        @csrf
                        <!-- TITLE -->
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                value="{{ old('title') }}"
                            >
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea
                                name="description"
                                class="form-control"
                                rows="5"
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class= "form-select" name="status">
                                <option value = ""></option>
                                @foreach($statuses as $status)
                                    <option value = "{{ $status->id }}">{{ $status->display_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- BUTTON -->
                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Submit Post
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- POSTS LIST -->
        <div class="col-lg-9 col-md-7">
            <div class="post-card shadow-sm">

                <div class="card-header-custom">
                    Posts List
                </div>
        
                <!-- SEARCH BAR -->
                <div class="p-3 border-bottom">
                        <form class="d-flex" action="{{ route('post.search') }}" method="GET">
                            <div class="input-group">
                                <input class="form-control form-control-lg" 
                                type="search" 
                                name="search" 
                                placeholder="Search" 
                                aria-label="Search" 
                                value="{{request('search')}}">
                                <button class="btn btn-primary px-4" type="submit">
                                        <i class="bi bi-search"></i>
                                    </button>
                            </div>
                        </form>
                </div>
                
                <div class="p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                    <th>Status</th>
                                    <th>Created Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($allPosts && $allPosts->count() > 0)
                                    @foreach($allPosts as $p)
                                        <tr>
                                            <td>{{ $p->title }}</td>
                                            <td>{{ $p->description }}</td>
                                            <td>{{ $p->created_by }}</td>
                                            <td>{{ $p->status_display_name }}</td>
                                            <td>{{ $p->created_at }}</td>
                                            <td class="d-flex gap-2 justify-content-center">
            
                                                @if($p->status_name != 'published')
                                                    <a href = "{{ route('post.edit-form', $p->id) }}" class = "bi bi-pencil-square"></a> 
                                                    <form action = "{{ route('post.delete', $p->id) }}" 
                                                    method='post'>
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                        class="btn btn-link p-0"
                                                        style="color: red;">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="empty-row">
                                            No posts yet
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection