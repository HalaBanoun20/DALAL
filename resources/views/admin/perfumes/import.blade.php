@extends('layouts.admin')

@section('title', 'Import Perfumes from Excel - Dalal23')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <h1 class="page-title mb-0">Import Perfumes from Excel</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.export.perfumes') }}" class="btn btn-success">
            <i class="fas fa-file-export"></i> Export Perfumes
        </a>
        <a href="{{ route('admin.export.orders') }}" class="btn btn-info">
            <i class="fas fa-file-export"></i> Export Orders
        </a>
        <a href="{{ route('admin.perfumes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Perfumes
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h3><i class="fas fa-file-excel"></i> Upload Excel File</h3>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <strong><i class="fas fa-info-circle"></i> Instructions:</strong>
            <p class="mb-1">Upload an Excel file (.xlsx, .xls, or .csv) with the following required columns:</p>
            <ul class="mb-0">
                <li><strong>perfume_name</strong> - Name of the perfume</li>
                <li><strong>brand</strong> - Brand name (must exist in the system)</li>
                <li><strong>category</strong> - Category name (must exist in the system)</li>
                <li><strong>description</strong> - Description text</li>
                <li><strong>price</strong> - Numeric price value</li>
                <li><strong>stock</strong> - Numeric stock quantity</li>
                <li><strong>image</strong> - (Optional) URL or filename of the image</li>
            </ul>
        </div>

        <form action="{{ route('admin.import.preview') }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf

            <div class="col-md-6">
                <label for="file" class="form-label">Choose File <span class="text-danger">*</span></label>
                <input type="file" id="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".xlsx,.xls,.csv" required>
                @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-eye"></i> Preview</button>
                <button type="submit" form="importForm" class="btn btn-success"><i class="fas fa-upload"></i> Import</button>
            </div>
        </form>
    </div>
</div>

@if(session('previewData'))
<div class="card mb-4">
    <div class="card-header">
        <h3><i class="fas fa-table"></i> Preview Data (First 10 Rows)</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Perfume Name</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Image</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(session('previewData') as $index => $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row['perfume_name'] ?? 'N/A' }}</td>
                        <td>{{ $row['brand'] ?? 'N/A' }}</td>
                        <td>{{ $row['category'] ?? 'N/A' }}</td>
                        <td>{{ Str::limit($row['description'] ?? 'N/A', 50) }}</td>
                        <td>{{ $row['price'] ?? 'N/A' }}</td>
                        <td>{{ $row['stock'] ?? 'N/A' }}</td>
                        <td>{{ Str::limit($row['image'] ?? 'N/A', 30) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form id="importForm" action="{{ route('admin.import.process') }}" method="POST">
            @csrf
            <input type="hidden" name="filename" value="{{ session('importFile') }}">
            <button type="submit" class="btn btn-success"><i class="fas fa-check-circle"></i> Confirm Import</button>
        </form>
    </div>
</div>
@endif

@if(session('importResults'))
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-clipboard-list"></i> Import Results</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="stat-card text-center p-3" style="background:#e8f5e9;">
                    <span class="stat-number text-success">{{ session('importResults')['success'] ?? 0 }}</span>
                    <span class="stat-label d-block">Successfully Imported</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center p-3" style="background:#fff3e0;">
                    <span class="stat-number text-warning">{{ session('importResults')['skipped'] ?? 0 }}</span>
                    <span class="stat-label d-block">Skipped</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center p-3" style="background:#ffebee;">
                    <span class="stat-number text-danger">{{ session('importResults')['error'] ?? 0 }}</span>
                    <span class="stat-label d-block">Errors</span>
                </div>
            </div>
        </div>

        @if(!empty(session('importResults')['errors']))
        <div class="mt-3">
            <h5>Error Details:</h5>
            <ul class="text-danger">
                @foreach(session('importResults')['errors'] as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>
@endif

<div class="card mt-4">
    <div class="card-header">
        <h3><i class="fas fa-download"></i> Download Sample</h3>
    </div>
    <div class="card-body">
        <p>You can download a sample Excel template to see the expected format. The template contains the required columns: <strong>perfume_name</strong>, <strong>brand</strong>, <strong>category</strong>, <strong>description</strong>, <strong>price</strong>, <strong>stock</strong>, and <strong>image</strong>.</p>
        <p>Ensure the <strong>brand</strong> and <strong>category</strong> values match existing records in the system, otherwise those rows will be skipped.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview and Import form handling
    document.addEventListener('DOMContentLoaded', function() {
        const previewBtn = document.querySelector('button[form="previewForm"]');
        const importBtn = document.querySelector('button[form="importForm"]');
    });
</script>
@endpush
