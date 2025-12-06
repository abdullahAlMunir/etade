@extends('backend.dashboard');
@section('title', 'Create a new Product.')
@section('backend_content')

    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> --}}


    <div class="container py-4">

        <div class="row justify-content-center">
            <div class="col-lg-11">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-primary text-white py-3 text-center">
                        <h4 class="fw-bold mb-0">Add New Product</h4>
                    </div>

                    <div class="card-body p-4">

                        <form action="" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-4">

                                <!-- LEFT COLUMN -->
                                <div class="col-md-6">

                                    <!-- Product Title -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Product Title</label>
                                        <input type="text" name="title"
                                            class="form-control @error('title') is-invalid @enderror"
                                            value="{{ old('title') }}" placeholder="Enter product title">
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Brand -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Brand</label>
                                        <input type="text" name="brand"
                                            class="form-control @error('brand') is-invalid @enderror"
                                            value="{{ old('brand') }}" placeholder="Enter brand name">
                                        @error('brand')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- SKU -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">SKU</label>
                                        <input type="text" name="sku"
                                            class="form-control @error('sku') is-invalid @enderror"
                                            value="{{ old('sku') }}" placeholder="Enter SKU">
                                        @error('sku')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Short Details -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Short Details</label>
                                        <textarea name="short_details" class="form-control @error('short_details') is-invalid @enderror" rows="4"
                                            placeholder="Write short details">{{ old('short_details') }}</textarea>
                                        @error('short_details')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Featured Image -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Featured Image</label>
                                        <input type="file" name="featured_image"
                                            class="form-control @error('featured_image') is-invalid @enderror"
                                            accept="image/*">
                                        @error('featured_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                <!-- RIGHT COLUMN -->
                                <div class="col-md-6">

                                    <!-- Price -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Price</label>
                                        <input type="number" name="price"
                                            class="form-control @error('price') is-invalid @enderror"
                                            value="{{ old('price') }}" placeholder="Enter price">
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Selling Price -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Selling Price</label>
                                        <input type="number" name="selling_price"
                                            class="form-control @error('selling_price') is-invalid @enderror"
                                            value="{{ old('selling_price') }}" placeholder="Enter selling price">
                                        @error('selling_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Category -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Select Category</label>
                                        <select name="category_id"
                                            class="form-select @error('category_id') is-invalid @enderror">
                                            <option value="">-- Choose Category --</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Features -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Features</label>
                                        <textarea name="features" class="form-control @error('features') is-invalid @enderror" rows="4"
                                            placeholder="Write features list">{{ old('features') }}</textarea>
                                        @error('features')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Gallery Images -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Gallery Images</label>
                                        <input type="file" name="gallery_images[]"
                                            class="form-control @error('gallery_images') is-invalid @enderror"
                                            accept="image/*" multiple>
                                        <small class="text-muted">You can upload multiple images.</small>
                                        @error('gallery_images')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                            </div> <!-- end row -->

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                    Save Product
                                </button>
                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>

    </div>



@endsection
