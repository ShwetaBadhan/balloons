<!-- ================= BLOG SECTION ================= -->
<section class="blog-section py-5">
    <div class="container">

        <div class="row mb-5 align-items-end">
            <div class="col-lg-8">
                <span class="section-tag">OUR JOURNAL</span>
                <h2 class="section-title">
                    Inspiration, Ideas &
                    <span>Design Stories</span>
                </h2>
                <p class="section-text">
                    Discover expert insights, styling inspiration, modern trends,
                    and thoughtful stories crafted to help you create beautiful spaces.
                </p>
            </div>

            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <a href="{{ route('blogs') }}" class="view-btn">
                    View All Articles →
                </a>
            </div>
        </div>

        <div class="row g-4">
            @forelse($latestPosts as $post)
            <!-- Blog -->
            <div class="col-lg-4">
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('images/blog1.jpg') }}" 
                             class="img-fluid" 
                             alt="{{ $post->title }}">

                        <span class="blog-category">
                            {{ $post->publisher ?? 'Design' }}
                        </span>
                    </div>

                    <div class="blog-content">
                        <div class="blog-meta">
                            <span>{{ $post->created_at->format('M d, Y') }}</span>
                            <span>•</span>
                            <span>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} Min Read</span>
                        </div>

                        <h3><a href="{{ route('blog-details', $post->url) }}">
                            {{ Str::limit($post->title, 60) }}</a>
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

    </div>
</section>