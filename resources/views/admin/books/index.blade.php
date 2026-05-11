@extends('layouts.app')

@section('styles')
<style>
    .admin-layout { display: grid; grid-template-columns: 250px 1fr; gap: 40px; }
    .admin-sidebar { background: white; padding: 30px; border-radius: 20px; box-shadow: var(--shadow); height: fit-content; }
    .sidebar-link { display: block; padding: 12px 15px; text-decoration: none; color: var(--dark); border-radius: 10px; margin-bottom: 5px; font-weight: 500; transition: all 0.2s; }
    .sidebar-link:hover, .sidebar-link.active { background: var(--primary); color: white; }
    
    table { width: 100%; border-collapse: collapse; background: white; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow); }
    th { background: #f8fafc; text-align: left; padding: 20px; color: var(--gray); font-weight: 600; border-bottom: 1px solid #e2e8f0; }
    td { padding: 20px; border-bottom: 1px solid #f1f5f9; }
    .actions { display: flex; gap: 10px; }
</style>
@endsection

@section('content')
<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3 style="margin-bottom: 20px;">Admin Menu</h3>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link">Dashboard</a>
        <a href="{{ route('admin.books.index') }}" class="sidebar-link active">Manage Books</a>
        <a href="{{ route('admin.books.create') }}" class="sidebar-link">Add New Book</a>
        <hr style="margin: 20px 0; opacity: 0.1;">
        <a href="{{ route('home') }}" class="sidebar-link">Back to Store</a>
    </aside>

    <div class="admin-main">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1>Manage Books</h1>
            <a href="{{ route('admin.books.create') }}" class="btn btn-primary">Add New Book</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Book Info</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td>
                        <div style="font-weight: 600;">{{ $book->title }}</div>
                        <div style="font-size: 0.8rem; color: var(--gray);">{{ $book->author }}</div>
                    </td>
                    <td>{{ $book->category->name }}</td>
                    <td>${{ number_format($book->price, 2) }}</td>
                    <td>
                        <span style="color: {{ $book->stock == 0 ? 'var(--secondary)' : 'inherit' }}">
                            {{ $book->stock }} units
                        </span>
                    </td>
                    <td class="actions">
                        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-outline" style="padding: 5px 12px; font-size: 0.8rem;">Edit</a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline" style="padding: 5px 12px; font-size: 0.8rem; color: var(--secondary); border-color: var(--secondary);">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 30px;">
            {{ $books->links() }}
        </div>
    </div>
</div>
@endsection
