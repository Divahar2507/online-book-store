@extends('layouts.app')

@section('styles')
<style>
    .admin-layout { display: grid; grid-template-columns: 250px 1fr; gap: 40px; }
    .admin-sidebar { background: white; padding: 30px; border-radius: 20px; box-shadow: var(--shadow); height: fit-content; }
    .sidebar-link { display: block; padding: 12px 15px; text-decoration: none; color: var(--dark); border-radius: 10px; margin-bottom: 5px; font-weight: 500; transition: all 0.2s; }
    .sidebar-link:hover, .sidebar-link.active { background: var(--primary); color: white; }
    
    .form-card { background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow); }
    .form-group { margin-bottom: 20px; }
    label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark); }
    input, select, textarea { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-family: inherit; font-size: 1rem; }
    input:focus { outline: 2px solid var(--primary); border-color: transparent; }
    .error { color: var(--secondary); font-size: 0.8rem; margin-top: 5px; }
</style>
@endsection

@section('content')
<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3 style="margin-bottom: 20px;">Admin Menu</h3>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link">Dashboard</a>
        <a href="{{ route('admin.books.index') }}" class="sidebar-link">Manage Books</a>
        <a href="{{ route('admin.books.create') }}" class="sidebar-link active">Add New Book</a>
        <hr style="margin: 20px 0; opacity: 0.1;">
        <a href="{{ route('home') }}" class="sidebar-link">Back to Store</a>
    </aside>

    <div class="admin-main">
        <h1 style="margin-bottom: 30px;">{{ isset($book) ? 'Edit Book' : 'Add New Book' }}</h1>

        <div class="form-card">
            <form action="{{ isset($book) ? route('admin.books.update', $book) : route('admin.books.store') }}" method="POST">
                @csrf
                @if(isset($book)) @method('PUT') @endif

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="title">Book Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $book->title ?? '') }}" required>
                        @error('title') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="author">Author</label>
                        <input type="text" name="author" id="author" value="{{ old('author', $book->author ?? '') }}" required>
                        @error('author') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select name="category_id" id="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $book->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price ($)</label>
                        <input type="number" name="price" id="price" step="0.01" value="{{ old('price', $book->price ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock Quantity</label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $book->stock ?? 0) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="isbn">ISBN (for Google Books API integration)</label>
                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" placeholder="e.g. 9780141036144">
                </div>

                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="url" name="image_url" id="image_url" value="{{ old('image_url', $book->image_url ?? '') }}" placeholder="https://example.com/cover.jpg">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" rows="5">{{ old('description', $book->description ?? '') }}</textarea>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">{{ isset($book) ? 'Update Book' : 'Save Book' }}</button>
                    <a href="{{ route('admin.books.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
