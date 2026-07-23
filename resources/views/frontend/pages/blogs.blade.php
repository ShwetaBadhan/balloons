@extends('frontend.layouts.master')
@section('title','Our Blogs')
@section('content')
<!--==============================
Breadcrumb
===============================-->
<section class="breadcrumb-area">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-8">
                <span class="breadcrumb-subtitle">
                    OUR JOURNAL
                </span>

                <h1 class="breadcrumb-title">
                    Our Blogs
                </h1>

                <p class="breadcrumb-text">
                    Explore our latest articles, design inspiration, expert tips,
                    and creative ideas to help you build beautiful spaces.
                </p>
            </div>

         
        </div>
    </div>
</section>

<!-- ================= BLOG SECTION ================= -->
<section class="blog-section py-5">
    <div class="container">

       
        <div class="row g-4">
            @forelse($allPosts as $post)
                <!-- Blog -->
                <div class="col-lg-4">
                    <div class="blog-card">
                        <div class="blog-image">
                            <!-- Safe image check -->
                            <img src="{{ !empty($post->image) ? asset('storage/' . $post->image) : asset('images/blog1.jpg') }}"
                                class="img-fluid" alt="{{ $post->title }}">

                            <span class="blog-category">
                                {{ $post->publisher ?? 'Design' }}
                            </span>
                        </div>

                        <div class="blog-content">
                            <div class="blog-meta">
                                <span>{{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}</span>
                                <span>•</span>
                                <span>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} Min Read</span>
                            </div>

                            <h3>
                                <a href="{{ route('blog-details', $post->url) }}">
                                    {{ Str::limit($post->title, 60) }}
                                </a>
                            </h3>

                           

                            <a href="{{ route('blog-details', $post->url) }}">
    Read Article →
</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No blog posts available yet.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Links -->
        @if(isset($allPosts) && method_exists($allPosts, 'links'))
        <div class="row mt-5">
            <div class="col-12 d-flex justify-content-center">
                {{ $allPosts->links() }}
            </div>
        </div>
        @endif

    </div>
</section>

@endsection