@extends('layouts.app')

@section('content')
<h2 class="mb-4">Product Details</h2>

<div class="card p-3 shadow-sm">

    <h4>{{ $product->name }}</h4>

    <p class="mt-3">
        <strong>Price:</strong>
        ${{ $product->price }}
    </p>

    <p>
        <strong>Category:</strong>
        {{ $product->category->name }}
    </p>
    <p><strong>Created At:</strong> {{ $product->created_at->toFormattedDateString() }}</p>

    <a href="{{ route('products.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection