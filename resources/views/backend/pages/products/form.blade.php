@extends('backend.layouts.master')
@section('title', isset($product) ? 'Edit Product' : 'Add Product')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">{{ isset($product) ? 'Edit Product' : 'Add New Product' }}</h4>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}" 
                                  method="POST" 
                                  enctype="multipart/form-data">
                                @csrf
                                @if(isset($product))
                                    @method('PUT')
                                @endif

                                <div class="mb-3">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" name="name" class="form-control" 
                                           value="{{ old('name', $product->name ?? '') }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Product Image</label>
                                    @if(isset($product) && $product->image)
                                        <div class="mb-2">
                                            <img src="{{ $product->image_url }}" alt="Current image" 
                                                 class="rounded" style="max-width: 200px;">
                                        </div>
                                    @endif
                                    <input type="file" name="image" class="form-control" 
                                           {{ isset($product) ? '' : 'required' }} 
                                           accept="image/*">
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Product Brand</label>
                                            <input type="text" name="brand" class="form-control" 
                                                   value="{{ old('brand', $product->brand ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Product Price</label>
                                            <input type="number" name="price" class="form-control" step="0.01"
                                                   value="{{ old('price', $product->price ?? '') }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Category</label>
                                            <select name="category_id" class="form-select" required>
                                                <option value="">Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" 
                                                        {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Badge</label>
                                            <select name="badge" class="form-select">
                                                <option value="">None</option>
                                                <option value="popular" {{ old('badge', $product->badge ?? '') == 'popular' ? 'selected' : '' }}>Popular</option>
                                                <option value="premium" {{ old('badge', $product->badge ?? '') == 'premium' ? 'selected' : '' }}>Premium</option>
                                                <option value="new" {{ old('badge', $product->badge ?? '') == 'new' ? 'selected' : '' }}>New</option>
                                                <option value="rent" {{ old('badge', $product->badge ?? '') == 'rent' ? 'selected' : '' }}>On Rent</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Badge Text</label>
                                    <input type="text" name="badge_text" class="form-control" 
                                           value="{{ old('badge_text', $product->badge_text ?? '') }}"
                                           placeholder="e.g., Best Seller, Fan Favourite">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Product Description</label>
                                    <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_featured" class="form-check-input" id="is_featured"
                                               {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_featured">
                                            Featured Product
                                        </label>
                                    </div>
                                </div>
<!-- Add this before the is_featured checkbox -->
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="active" {{ old('status', $product->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
        <option value="inactive" {{ old('status', $product->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
    </select>
</div>
                                <div class="hstack gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        {{ isset($product) ? 'Update' : 'Save' }}
                                    </button>
                                    <a href="{{ route('products.index') }}" class="btn btn-light">Cancel</a>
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