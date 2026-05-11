<?php $__env->startSection('styles'); ?>
<style>
    .search-section {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        padding: 60px 0;
        border-radius: 30px;
        margin-bottom: 40px;
        text-align: center;
        color: white;
    }
    .search-box {
        max-width: 600px;
        margin: 20px auto 0;
        display: flex;
        gap: 10px;
        background: white;
        padding: 8px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .search-box input {
        flex: 1;
        border: none;
        padding: 12px 20px;
        font-size: 1rem;
        outline: none;
    }
    .external-card {
        display: flex;
        gap: 20px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .external-img {
        width: 120px;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: var(--shadow);
    }
    .external-info {
        flex: 1;
    }
    .badge {
        display: inline-block;
        padding: 4px 12px;
        background: #e2e8f0;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .no-results {
        text-align: center;
        padding: 50px;
        color: var(--gray);
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="search-section">
    <h1>Explore the World Library</h1>
    <p>Can't find a book in our inventory? Search millions of titles via Google Books.</p>
    
    <form action="<?php echo e(route('books.external')); ?>" method="GET" class="search-box">
        <input type="text" name="query" placeholder="Search by title, author, or ISBN..." value="<?php echo e($query); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</div>

<?php if($query): ?>
    <div class="grid">
        <?php $__empty_1 = true; $__currentLoopData = $externalBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php 
                $info = $item['volumeInfo'] ?? [];
                $image = $info['imageLinks']['thumbnail'] ?? 'https://via.placeholder.com/150x220?text=No+Cover';
            ?>
            <div class="card external-card">
                <img src="<?php echo e($image); ?>" alt="<?php echo e($info['title'] ?? 'Unknown'); ?>" class="external-img">
                <div class="external-info">
                    <span class="badge">Global Result</span>
                    <h3><?php echo e($info['title'] ?? 'Unknown Title'); ?></h3>
                    <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 10px;">
                        By <?php echo e(isset($info['authors']) ? implode(', ', $info['authors']) : 'Unknown Author'); ?>

                    </p>
                    <p style="font-size: 0.85rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 15px;">
                        <?php echo e($info['description'] ?? 'No description available for this title.'); ?>

                    </p>
                    <a href="<?php echo e($info['infoLink'] ?? '#'); ?>" target="_blank" class="btn btn-outline" style="padding: 8px 16px; font-size: 0.8rem;">View on Google Books</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="no-results">
                <h2>No books found matching "<?php echo e($query); ?>"</h2>
                <p>Try different keywords or check your spelling.</p>
            </div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="no-results">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 20px; opacity: 0.5;">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <h3>Ready to explore?</h3>
        <p>Type a book name above to search the global library.</p>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\divah\OneDrive\Desktop\online-book-store\resources\views/books/external.blade.php ENDPATH**/ ?>