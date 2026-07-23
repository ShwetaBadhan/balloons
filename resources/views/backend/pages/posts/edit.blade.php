@extends('backend.layouts.master')
@section('title', 'Edit Post')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Edit Post</h4>
                            <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm">
                                <i class="las la-arrow-left me-1"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" id="postForm">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="row">
                                        <!-- Blog Title -->
                                        <div class="col-md-8 mb-3">
                                            <label class="form-label">Blog Title <span class="text-danger">*</span></label>
                                            <input type="text" name="title" id="titleInput" class="form-control @error('title') is-invalid @enderror" 
                                                   value="{{ old('title', $post->title) }}" placeholder="Enter post's title" required>
                                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <!-- Status -->
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Status <span class="text-danger">*</span></label>
                                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                                <option value="">Choose</option>
                                                <option value="active" {{ old('status', $post->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status', $post->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                               
                                            </select>
                                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Image Upload -->
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Image</label>
                                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" 
                                                   accept="image/*" id="imageInput">
                                            <small class="text-danger">*Upload supported file (Max 2MB)</small>
                                            @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                            
                                            <!-- Current Image Display -->
                                            @if($post->image)
                                                <div class="mt-2">
                                                    <img src="{{ asset('storage/' . $post->image) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                    <small class="text-muted d-block">Current image</small>
                                                </div>
                                            @endif
                                            
                                            <!-- New Image Preview Container -->
                                            <div id="imagePreview" class="mt-2" style="display: none;">
                                                <img src="" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                                            </div>
                                        </div>

                                        <!-- Publisher -->
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Publisher <span class="text-danger">*</span></label>
                                            <input type="text" name="publisher" class="form-control @error('publisher') is-invalid @enderror" 
                                                   value="{{ old('publisher', $post->publisher) }}" placeholder="Enter publisher name" required>
                                            @error('publisher') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <!-- URL (Slug) -->
                                    <div class="mb-3">
                                        <label class="form-label">URL (Slug) <span class="text-danger">*</span></label>
                                        <input type="text" name="url" id="urlInput" class="form-control @error('url') is-invalid @enderror" 
                                               value="{{ old('url', $post->url) }}" placeholder="Auto-generated from title" required>
                                        <small class="text-muted">Auto-generated from title or enter custom slug</small>
                                        @error('url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- Content with Summernote -->
                                    <div class="mb-3">
                                        <label class="form-label">Content <span class="text-danger">*</span></label>
                                        <textarea name="content" id="contentEditor" class="form-control @error('content') is-invalid @enderror" 
                                                  required>{{ old('content', $post->content) }}</textarea>
                                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="text-end">
                                        <button type="reset" class="btn btn-light me-2">Reset</button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="las la-save me-1"></i> Update Post
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  
@endsection
@push('scripts')
      <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    
    <!-- jQuery (Required for Summernote) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize Summernote
            $('#contentEditor').summernote({
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                callbacks: {
                    onChange: function() {
                        $(this).summernote('code');
                    }
                }
            });

            // Auto-generate slug from title (only if URL is empty on load)
            var initialUrl = $('#urlInput').val();
            $('#urlInput').data('previous', initialUrl);
            
            $('#titleInput').on('keyup', function() {
                var title = $(this).val();
                if (title) {
                    var currentUrl = $('#urlInput').val();
                    var previousUrl = $('#urlInput').data('previous');
                    var autoSlug = slugify(title);
                    
                    // Only auto-update if user hasn't manually edited the URL
                    if (currentUrl === previousUrl || !currentUrl) {
                        $('#urlInput').val(autoSlug);
                        $('#urlInput').data('previous', autoSlug);
                    }
                }
            });

            // Image Preview
            document.getElementById('imageInput').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = document.getElementById('imagePreview');
                        preview.querySelector('img').src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Form validation before submit
            $('#postForm').on('submit', function(e) {
                var content = $('#contentEditor').summernote('code');
                if (!content || content === '<p><br></p>' || content === '') {
                    e.preventDefault();
                    alert('Please enter content for the post.');
                    $('#contentEditor').summernote('focus');
                    return false;
                }
            });
        });

        // Slugify function
        function slugify(text) {
            return text.toString()
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-');
        }
    </script>
@endpush