@extends('layouts.blog')

@section('content')
    <div class="row">
        @if (session('success'))
            <div class="col-12">
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="col-md-4">
            <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Create New Post</h5>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small border-0">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Post Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Title"
                                value="{{ old('title') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">What's on your mind?</label>
                            <textarea name="content" class="form-control" rows="5" placeholder="Content" required>{{ old('content') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Upload Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Publish Post</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <h5 class="fw-bold mb-3">Recent Posts</h5>
            @forelse ($posts as $post)
                <div class="card mb-4 shadow-sm border-0 position-relative">

                    @if (auth()->id() === $post->user_id)
                        <div class="dropdown position-absolute" style="top: 15px; right: 15px; z-index: 10;">
                            <button class="btn btn-light btn-sm rounded-circle shadow-sm border-0" type="button"
                                data-bs-toggle="dropdown"
                                style="width: 32px; height: 32px; background: rgba(255,255,255,0.9);">
                                &#8942;
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li>
                                    <a class="dropdown-item small" href="{{ route('posts.edit', $post->id) }}">
                                        Edit Post
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure to delete?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger small">Delete Post</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endif

                    @if ($post->image)
                        <img src="{{ asset('uploads/posts/' . $post->image) }}" class="card-img-top"
                            style="max-height: 400px; object-fit: cover;">
                    @endif

                    <div class="card-body">
                        <h2 class="card-title h5 fw-bold">{{ $post->title }}</h2>

                        <p class="text-muted small d-flex align-items-center mb-3">
                            @if ($post->user->profile_image)
                                <img src="{{ asset('uploads/profiles/' . $post->user->profile_image) }}"
                                    class="rounded-circle me-2"
                                    style="width: 32px; height: 32px; object-fit: cover; border: 1px solid #ddd;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random&color=fff"
                                    class="rounded-circle me-2" style="width: 32px; height: 32px;">
                            @endif
                            <span>
                                By <strong>{{ $post->user->name }}</strong> | {{ $post->created_at->diffForHumans() }}
                            </span>
                        </p>

                        <p class="card-text text-dark">{{ $post->content }}</p>

                        <hr class="text-muted">

                        <div class="mt-3 p-3 bg-light rounded shadow-xs">
                            <h6 class="fw-bold mb-3 small text-uppercase">Comments</h6>
                            @foreach ($post->comments as $comment)
                                <div class="d-flex justify-content-between align-items-start mb-2 border-bottom pb-2">
                                    <div>
                                        <span class="fw-bold small text-primary">{{ $comment->user->name }}:</span>
                                        <span class="small ms-1 text-dark">{{ $comment->comment_text }}</span>
                                    </div>

                                    @if (auth()->id() === $comment->user_id)
                                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm p-0 text-danger border-0"
                                                title="Delete">&times;</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach

                            <form action="{{ route('comments.store') }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="post_id" value="{{ $post->id }}">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="content" class="form-control border-0 shadow-none"
                                        placeholder="Write a comment..." required>
                                    <button class="btn btn-primary px-3" type="submit">Reply</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm p-5 text-center">
                    <p class="text-muted mb-0">No posts yet. Start sharing your mind!</p>
                </div>
            @endforelse

            <div class="d-flex justify-content-center mt-4">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
@endsection
