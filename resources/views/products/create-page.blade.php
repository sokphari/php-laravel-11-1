@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">Create Product</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('store.post') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Product Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter product name">
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category" class="form-select">
                                <option value="" disabled selected>Selected Category</option>
                                <option value="drink">Drink</option>
                                <option value="food">Food</option>
                                <option value="fruit">Fruit</option>
                            </select>
                        </div>

                        <!-- Price & Quantity -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Unit Price</label>
                                <input type="number" name="unit_price" class="form-control" placeholder="0.00">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Unit Quantity</label>
                                <input type="number" name="unit_qty" class="form-control" placeholder="0">
                            </div>
                        </div>

                        <!-- Stock -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Stock</label>
                            <input type="number" name="stock" class="form-control" placeholder="Available stock">
                        </div>

                        <!-- Image -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Product Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <!-- Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg rounded-3">
                                រក្សាទុក
                            </button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection