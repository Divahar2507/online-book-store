@extends('layouts.app')

@section('styles')
<style>
    .search-bar {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: var(--shadow);
        margin-bottom: 40px;
        display: flex;
        gap: 20px;
    }

    .search-bar input {
        flex-grow: 1;
        padding: 12px 20px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-family: inherit;
        font-size: 1rem;
    }

    .book-card {
        display: flex;
        flex-direction: column;
    }

    .book-image {
        height: 300px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-info {
        padding: 20px;
    }

    .pagination {
        margin-top: 40px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }
</style>
@endsection

@section('content')
<h1 style="margin-bottom: 30px;">Explore our Collection</h1>

<form action="{{ route('books.index') }}" method="GET" class="search-bar">
    <input type="text" name="search" placeholder="Search by title or author..." value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary">Search Books</button>
</form>

<div class="grid">
    @forelse($books as $book)
        <div class="card book-card">
            <div class="book-image">
                @if($book->image_url)
                    <img src="{{ $book->image_url }}" alt="{{ $book->title }}" style="max-height: 100%; max-width: 100%;">
                @else
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.2;"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                @endif
            </div>
            <div class="book-info">
                <div style="font-size: 0.8rem; color: var(--primary); font-weight: 600;">{{ $book->category->name }}</div>
                <h3 style="font-size: 1.1rem; margin: 5px 0;">{{ $book->title }}</h3>
                <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 15px;">{{ $book->author }}</p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 700;">${{ number_format($book->price, 2) }}</span>
                    <a href="{{ route('books.show', $book) }}" class="btn btn-outline" style="padding: 5px 15px; font-size: 0.9rem;">View</a>
                </div>
            </div>
        </div>
    @empty
        <p style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--gray);">No books found matching your search.</p>
    @endforelse
</div>

<div class="pagination">
    {{ $books->links() }}
</div>
@endsection
