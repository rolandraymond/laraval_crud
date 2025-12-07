@extends('layouts.app')

@section('content')
<h2 class="mb-4">Products List</h2>

<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Category</th>
        <th>Actions</th>
    </tr>

    @foreach ($products as $product)
    <tr>
        <td>{{ $product->name }}</td>
        <td>${{ $product->price }}</td>
        <td>{{ $product->category->name }}</td>
        <td>{{ $product->created_at->toDayDateTimeString() }}</td>

        <td>
            <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-info">View</a>
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <a href="{{ route('products.delete', $product->id) }}" class="btn btn-sm btn-danger">Delete</a>
        </td>
    </tr>

    @endforeach
</table>

<div class="d-flex justify-content-between align-items-center">
    <div>
        {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} results
    </div>
    <div>
        {{ $products->links() }}
    </div>
</div>
@endsection