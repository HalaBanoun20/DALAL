@extends('layouts.admin')

@section('title', 'Manage Perfumes - Dalal23')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <h1 class="page-title mb-0">Manage Perfumes</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.perfumes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Perfume
        </a>
        <a href="{{ route('admin.import.form') }}" class="btn btn-success">
            <i class="fas fa-file-import"></i> Import from Excel
        </a>
        <a href="{{ route('admin.export.perfumes') }}" class="btn btn-warning">
            <i class="fas fa-file-export"></i> Export to Excel
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.perfumes.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name or brand..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
                <a href="{{ route('admin.perfumes.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perfumes as $perfume)
                    <tr>
                        <td>
                            @if($perfume->image)
                                <img src="{{ asset('storage/' . $perfume->image) }}" alt="{{ $perfume->name }}" class="thumbnail">
                            @else
                                <div class="thumbnail thumbnail-placeholder"><i class="fas fa-spray-can"></i></div>
                            @endif
                        </td>
                        <td><strong>{{ $perfume->name }}</strong></td>
                        <td>{{ $perfume->brand->name ?? 'N/A' }}</td>
                        <td>{{ $perfume->category->name ?? 'N/A' }}</td>
                        <td>{{ number_format($perfume->price, 2) }}</td>
                        <td>{{ $perfume->stock }}</td>
                        <td>
                            <span class="badge badge-{{ $perfume->is_active ? 'active' : 'inactive' }}">
                                {{ $perfume->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.perfumes.edit', $perfume->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.perfumes.destroy', $perfume->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this perfume?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No perfumes found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $perfumes->links() }}
        </div>
    </div>
</div>
@endsection
