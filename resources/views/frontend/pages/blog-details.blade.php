@extends('frontend.layouts.master')

@section('title', $post->title)

@section('content')

    <!--==============================
    Breadcrumb
    ===============================-->
    <section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <span class="breadcrumb-subtitle">
                        {{ $post->publisher ?? 'Design' }}
                    </span>

                    <h1 class="breadcrumb-title">
                        {{ $post->title }}
                    </h1>

                    <div class="blog-top-meta">
                        <span>
                            <i class="far fa-calendar"></i>
                            {{ $post->created_at->format('F d, Y') }}
                        </span>

                        <span>
                            <i class="far fa-user"></i>
                            {{ $post->publisher ?? 'Admin' }}
                        </span>

                        <span>
                            <i class="far fa-clock"></i>
                            {{ ceil(str_word_count(strip_tags($post->content)) / 200) }} Min Read
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--==============================
    Blog Details
    ===============================-->
    <section class="blog-details py-5">
        <div class="container">
            <div class="row">

                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="blog-featured-image">
                        <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('images/blog1.jpg') }}" 
                             class="img-fluid rounded-4" alt="{{ $post->title }}">
                    </div>

                    <div class="blog-content-area">
                      
                        {!! $post->content !!}
                    </div>

                    
                 
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="blog-sidebar ps-lg-4">
                        <h4 class="mb-4">Recent Posts</h4>
                        <ul class="list-unstyled">
                            @forelse($recentPosts as $recent)
                                <li class="mb-3 pb-3 border-bottom">
                                    <a href="{{ route('posts.show', $recent) }}" class="text-decoration-none text-dark d-flex align-items-center">
                                        <img src="{{ $recent->image ? asset('storage/' . $recent->image) : asset('images/blog1.jpg') }}" 
                                             class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                                        <div>
                                            <h6 class="mb-1 fw-bold">{{ Str::limit($recent->title, 50) }}</h6>
                                            <small class="text-muted">{{ $recent->created_at->format('M d, Y') }}</small>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li class="text-muted">No other posts available.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection