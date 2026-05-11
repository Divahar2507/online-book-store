@extends('layouts.app')

@section('styles')
<style>
    .hero {
        padding: 80px 0;
        text-align: center;
        background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
        color: white;
        border-radius: 30px;
        margin-bottom: 60px;
    }

    .hero h1 {
        font-size: 3.5rem;
        margin-bottom: 20px;
    }

    .hero p {
        font-size: 1.2rem;
        opacity: 0.9;
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 2rem;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .book-card {
        display: flex;
        flex-direction: column;
    }

    .book-image {
        height: 350px;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .book-image img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
    }

    .book-info {
        padding: 20px;
        flex-grow: 1;
    }

    .book-category {
        font-size: 0.8rem;
        color: var(--primary);
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .book-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 5px;
        color: var(--dark);
    }

    .book-author {
        color: var(--gray);
        font-size: 0.9rem;
        margin-bottom: 15px;
    }

    .book-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--dark);
    }
</style>
@endsection

@section('content')
<section class="hero">
    <h1>Your Next Adventure Awaits</h1>
    <p>Discover thousands of books, from classics to modern masterpieces.</p>
    <a href="{{ route('books.index') }}" class="btn btn-primary" style="background: white; color: var(--primary);">Browse Collection</a>
</section>

<section>
    <div class="section-title">
        <h2>Featured Books</h2>
        <a href="{{ route('books.index') }}" class="btn btn-outline">View All</a>
    </div>

    <div class="grid">
        @forelse($featuredBooks as $book)
            <div class="card book-card">
                <div class="book-image">
                    @if($book->image_url)
                        <img src="{{ $book->image_url }}" alt="{{ $book->title }}">
                    @else
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.3;"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                    @endif
                </div>
                <div class="book-info">
                    <div class="book-category">{{ $book->category->name }}</div>
                    <h3 class="book-title">{{ $book->title }}</h3>
                    <p class="book-author">by {{ $book->author }}</p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="book-price">${{ number_format($book->price, 2) }}</span>
                        <a href="{{ route('books.show', $book) }}" class="btn btn-primary">Details</a>
                    </div>
                </div>
            </div>
        @empty
            <p style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--gray);">No books found. Visit admin to add some!</p>
        @endforelse
    </div>
</section>
@endsection
