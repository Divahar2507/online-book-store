<?php $__env->startSection('styles'); ?>
<style>
    .book-details {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 60px;
        background: white;
        padding: 40px;
        border-radius: 30px;
        box-shadow: var(--shadow);
    }

    .book-cover {
        background: #f8fafc;
        border-radius: 20px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 500px;
    }

    .book-meta {
        display: flex;
        flex-direction: column;
    }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .badge-primary { background: #e0e7ff; color: #4338ca; }

    .price-tag {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark);
        margin: 20px 0;
    }

    .api-section {
        margin-top: 60px;
        background: #f1f5f9;
        padding: 40px;
        border-radius: 30px;
        border: 2px dashed #cbd5e1;
    }

    .api-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="book-details">
    <div class="book-cover">
        <?php if($book->image_url): ?>
            <img src="<?php echo e($book->image_url); ?>" alt="<?php echo e($book->title); ?>" style="width: 100%; height: auto;">
        <?php else: ?>
            <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.5" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.1;"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
        <?php endif; ?>
    </div>

    <div class="book-meta">
        <span class="badge badge-primary"><?php echo e($book->category->name); ?></span>
        <h1 style="font-size: 3rem; line-height: 1.1; margin-bottom: 10px;"><?php echo e($book->title); ?></h1>
        <p style="font-size: 1.2rem; color: var(--gray);">by <span style="color: var(--dark); font-weight: 600;"><?php echo e($book->author); ?></span></p>
        
        <div class="price-tag">$<?php echo e(number_format($book->price, 2)); ?></div>
        
        <p style="margin-bottom: 30px; font-size: 1.1rem; color: #475569;">
            <?php echo e($book->description ?: 'No description available for this title.'); ?>

        </p>

        <div style="display: flex; gap: 20px;">
            <button class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">Add to Cart</button>
            <a href="<?php echo e(route('books.index')); ?>" class="btn btn-outline" style="padding: 15px 30px;">Back to Listing</a>
        </div>

        <div style="margin-top: 40px; padding-top: 40px; border-top: 1px solid #e2e8f0;">
            <p><strong>ISBN:</strong> <?php echo e($book->isbn ?: 'N/A'); ?></p>
            <p><strong>Stock:</strong> <?php echo e($book->stock); ?> units available</p>
            <p><strong>Availability:</strong> <?php echo e($book->is_available ? 'In Stock' : 'Out of Stock'); ?></p>
        </div>
    </div>
</div>

<?php if($googleData): ?>
    <div class="api-section">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <img src="https://www.google.com/images/branding/googlelogo/1x/googlelogo_color_92x30dp.png" alt="Google" height="20">
            <h2 style="font-size: 1.5rem;">Enhanced Metadata (via Google Books API)</h2>
        </div>
        
        <div style="background: white; padding: 30px; border-radius: 20px;">
            <p style="margin-bottom: 20px;"><?php echo e($googleData['description'] ?? 'No additional description from Google.'); ?></p>
            
            <div class="api-grid">
                <div>
                    <small style="color: var(--gray); display: block;">Page Count</small>
                    <strong><?php echo e($googleData['pageCount'] ?? 'Unknown'); ?> pages</strong>
                </div>
                <div>
                    <small style="color: var(--gray); display: block;">Publisher</small>
                    <strong><?php echo e($googleData['publisher'] ?? 'Unknown'); ?></strong>
                </div>
                <div>
                    <small style="color: var(--gray); display: block;">Published Date</small>
                    <strong><?php echo e($googleData['publishedDate'] ?? 'Unknown'); ?></strong>
                </div>
                <div>
                    <small style="color: var(--gray); display: block;">Rating</small>
                    <strong><?php echo e($googleData['averageRating'] ?? 'N/A'); ?> / 5</strong>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\divah\OneDrive\Desktop\online-book-store\resources\views/books/show.blade.php ENDPATH**/ ?>