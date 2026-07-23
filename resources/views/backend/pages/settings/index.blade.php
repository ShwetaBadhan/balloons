@extends('backend.layouts.master')
@section('title', 'Site Settings')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Site Settings</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <!-- Branding Section -->
                                    <div class="card border-0 mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="card-title mb-0">Branding</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <!-- Logo -->
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Logo</label>
                                                    <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" 
                                                           accept="image/*">
                                                    @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    
                                                    <div class="mt-3">
                                                        <img src="{{ $settings->logo_url }}" 
                                                             alt="Current Logo" 
                                                             class="img-thumbnail rounded"
                                                             style="max-height: 150px; object-fit: contain;">
                                                        <small class="text-muted d-block mt-2">Recommended size: 200x60px</small>
                                                    </div>
                                                </div>

                                                <!-- Favicon -->
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Favicon</label>
                                                    <input type="file" name="favicon" class="form-control @error('favicon') is-invalid @enderror" 
                                                           accept="image/*,.ico">
                                                    @error('favicon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    
                                                    <div class="mt-3">
                                                        <img src="{{ $settings->favicon_url }}" 
                                                             alt="Current Favicon" 
                                                             class="img-thumbnail rounded"
                                                             style="max-height: 64px; object-fit: contain;">
                                                        <small class="text-muted d-block mt-2">Recommended size: 32x32px or 64x64px (PNG or ICO)</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Contact Information Section -->
                                    <div class="card border-0 mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="card-title mb-0">Contact Information</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            <i class="las la-phone me-1"></i> Phone Number
                                                        </label>
                                                        <input type="text" name="phone" 
                                                               class="form-control @error('phone') is-invalid @enderror"
                                                               value="{{ old('phone', $settings->phone) }}"
                                                               placeholder="+1 (555) 123-4567">
                                                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            <i class="las la-envelope me-1"></i> Email Address
                                                        </label>
                                                        <input type="email" name="email" 
                                                               class="form-control @error('email') is-invalid @enderror"
                                                               value="{{ old('email', $settings->email) }}"
                                                               placeholder="info@yourcompany.com">
                                                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            <i class="las la-map-marker-alt me-1"></i> Address
                                                        </label>
                                                        <input type="text" name="address" 
                                                               class="form-control @error('address') is-invalid @enderror"
                                                               value="{{ old('address', $settings->address) }}"
                                                               placeholder="123 Main Street, City, Country">
                                                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Copyright Section -->
                                    <div class="card border-0 mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="card-title mb-0">Copyright</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label">Copyright Text <span class="text-danger">*</span></label>
                                                <input type="text" name="copyright_text" 
                                                       class="form-control @error('copyright_text') is-invalid @enderror" 
                                                       value="{{ old('copyright_text', $settings->copyright_text) }}" 
                                                       required>
                                                @error('copyright_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                <small class="text-muted">Use {year} for dynamic year (e.g., "© {year} Your Company")</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Social Media Section -->
                                    <div class="card border-0 mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="card-title mb-0">Social Media Links</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                @foreach([
                                                    ['name' => 'facebook_url', 'label' => 'Facebook', 'icon' => 'fab fa-facebook-f'],
                                                    ['name' => 'twitter_url', 'label' => 'Twitter', 'icon' => 'fab fa-twitter'],
                                                    ['name' => 'instagram_url', 'label' => 'Instagram', 'icon' => 'fab fa-instagram'],
                                                    ['name' => 'youtube_url', 'label' => 'YouTube', 'icon' => 'fab fa-youtube'],
                                                    ['name' => 'pinterest_url', 'label' => 'Pinterest', 'icon' => 'fab fa-pinterest-p'],
                                                    ['name' => 'linkedin_url', 'label' => 'LinkedIn', 'icon' => 'fab fa-linkedin-in']
                                                ] as $social)
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">{{ $social['label'] }} URL</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text"><i class="{{ $social['icon'] }}"></i></span>
                                                                <input type="url" name="{{ $social['name'] }}" 
                                                                       class="form-control @error($social['name']) is-invalid @enderror"
                                                                       value="{{ old($social['name'], $settings->{$social['name']}) }}"
                                                                       placeholder="https://{{ $social['label'] }}.com/yourprofile">
                                                                @error($social['name']) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Buttons -->
                                    <div class="text-end mt-4">
                                        <button type="reset" class="btn btn-light me-2">Reset</button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="las la-save me-1"></i> Save Settings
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