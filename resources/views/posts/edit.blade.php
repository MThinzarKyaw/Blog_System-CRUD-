@extends('layouts.blog')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="fw-bold mb-0">Edit Post</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT') <div class="mb-3">
                                <label class="form-label small fw-bold">Post Title</label>
                                <input type="text" name="title" class="form-control"
                                    value="{{ old('title', $post->title) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Content</label>
                                <textarea name="content" class="form-control" rows="6" required>{{ old('content', $post->content) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Current Image</label>
                                <div class="mb-2">
                                    @if ($post->image)
                                        <img src="{{ asset('uploads/posts/' . $post->image) }}"
                                            class="rounded img-thumbnail" style="max-height: 200px;">
                                    @else
                                        <p class="text-muted small">No image uploaded for this post.</p>
                                    @endif
                                </div>
                                <label class="form-label small fw-bold">Change Image (Optional)</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('dashboard') }}" class="btn btn-light px-4">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4">Update Post</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
