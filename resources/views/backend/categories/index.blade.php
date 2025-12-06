@extends('layouts.backend')
@section('title', 'Categories')
@section('backend_content')
    <div class="container py-5">
        <div class="row">

            <!-- Category Form -->
            <div class="col-md-5 mb-4">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white rounded-top-4">
                        <h5 class="mb-0 text-white">Add New Category</h5>
                    </div>

                    <div class="card-body p-4">

                        <form action="{{ route('backend.category.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Category Title -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Category Title</label>
                                <input type="text" name="title"
                                    class="form-control form-control-lg border-primary rounded-3"
                                    placeholder="e.g. Electronics" required>
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Category Icon -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Category Icon</label>
                                <input type="file" name="icon"
                                    class="form-control form-control-lg border-primary rounded-3">
                                @error('icon')
                                    <span class="text-danger m-2">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <button class="btn btn-primary btn-lg w-100 rounded-3 shadow-sm">
                                Save Category
                            </button>

                        </form>

                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-dark text-white rounded-top-4">
                        <h5 class="mb-0 text-white">Category List</h5>
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-white" width="80">SL No.</th>
                                    <th class="text-white">Category</th>
                                    <th class="text-white" width="120">Status</th>
                                    <th class="text-white" width="150">Options</th>
                                </tr>
                            </thead>
                            <tbody id="categoryTableBody">

                                <!-- Example existing categories (dynamic in real project) -->
                                @foreach ($categories as $index => $category)
                                    <tr class="align-middle category-row">

                                        <!-- SL Number -->
                                        <td class="fw-bold text-secondary">
                                            {{ $index + 1 }}
                                        </td>

                                        <!-- Category Column -->
                                        <td>
                                            <div class="d-flex align-items-center gap-3">

                                                <!-- Icon Circle -->
                                                {{-- <div class="icon-circle">
                                                    <i class="{{ $category->icon ?? "fa-solid fa-tag" }}"></i>
                                                </div> --}}

                                                {{-- <i class="{{ $category->icon ?? 'fa-solid fa-tag' }}"></i> --}}

                                                <img src="{{ asset("storage/" . $category->icon) }}" class="w-25" alt="">

                                                <!-- Title -->
                                                <div class="fw-semibold fs-6 text-dark text-large">
                                                    {{ $category->title }}
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Status -->
                                        <td>
                                            <span class=" text-black badge status-badge">{{ $category->status ? "Active" : "Not Active" }}</span>
                                        </td>

                                        <!-- Options -->
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="#" class="btn btn-sm btn-edit">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <a href="{{ route('backend.category.delete', $category) }}" class="btn btn-sm btn-delete">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
