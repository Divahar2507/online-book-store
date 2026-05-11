<?php $__env->startSection('styles'); ?>
<style>
    .admin-layout {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 40px;
    }

    .admin-sidebar {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: var(--shadow);
        height: fit-content;
    }

    .sidebar-link {
        display: block;
        padding: 12px 15px;
        text-decoration: none;
        color: var(--dark);
        border-radius: 10px;
        margin-bottom: 5px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .sidebar-link:hover, .sidebar-link.active {
        background: var(--primary);
        color: white;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: var(--shadow);
        text-align: center;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary);
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3 style="margin-bottom: 20px;">Admin Menu</h3>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link active">Dashboard</a>
        <a href="<?php echo e(route('admin.books.index')); ?>" class="sidebar-link">Manage Books</a>
        <a href="<?php echo e(route('admin.books.create')); ?>" class="sidebar-link">Add New Book</a>
        <hr style="margin: 20px 0; opacity: 0.1;">
        <a href="<?php echo e(route('home')); ?>" class="sidebar-link">Back to Store</a>
    </aside>

    <div class="admin-main">
        <h1 style="margin-bottom: 30px;">Admin Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo e($stats['total_books']); ?></div>
                <div style="color: var(--gray);">Total Books</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo e($stats['total_categories']); ?></div>
                <div style="color: var(--gray);">Categories</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: <?php echo e($stats['out_of_stock'] > 0 ? 'var(--secondary)' : 'var(--primary)'); ?>">
                    <?php echo e($stats['out_of_stock']); ?>

                </div>
                <div style="color: var(--gray);">Out of Stock</div>
            </div>
        </div>

        <div class="card" style="padding: 40px;">
            <h2>Welcome, Admin</h2>
            <p style="margin: 20px 0; color: var(--gray);">
                Use the sidebar to manage your store's inventory, update prices, and track book availability.
            </p>
            <div style="display: flex; gap: 15px;">
                <a href="<?php echo e(route('admin.books.index')); ?>" class="btn btn-primary">Manage Inventory</a>
                <a href="<?php echo e(route('admin.books.create')); ?>" class="btn btn-outline">Add New Item</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\divah\OneDrive\Desktop\online-book-store\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>