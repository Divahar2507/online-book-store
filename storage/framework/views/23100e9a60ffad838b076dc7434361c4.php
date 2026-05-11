<?php $__env->startSection('styles'); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3 style="margin-bottom: 20px;">Admin Menu</h3>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link">Dashboard</a>
        <a href="<?php echo e(route('admin.books.index')); ?>" class="sidebar-link">Manage Books</a>
        <a href="<?php echo e(route('admin.books.create')); ?>" class="sidebar-link active">Add New Book</a>
        <hr style="margin: 20px 0; opacity: 0.1;">
        <a href="<?php echo e(route('home')); ?>" class="sidebar-link">Back to Store</a>
    </aside>

    <div class="admin-main">
        <h1 style="margin-bottom: 30px;"><?php echo e(isset($book) ? 'Edit Book' : 'Add New Book'); ?></h1>

        <div class="form-card">
            <form action="<?php echo e(isset($book) ? route('admin.books.update', $book) : route('admin.books.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php if(isset($book)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="title">Book Title</label>
                        <input type="text" name="title" id="title" value="<?php echo e(old('title', $book->title ?? '')); ?>" required>
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label for="author">Author</label>
                        <input type="text" name="author" id="author" value="<?php echo e(old('author', $book->author ?? '')); ?>" required>
                        <?php $__errorArgs = ['author'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select name="category_id" id="category_id" required>
                            <option value="">Select Category</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e(old('category_id', $book->category_id ?? '') == $category->id ? 'selected' : ''); ?>>
                                    <?php echo e($category->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price ($)</label>
                        <input type="number" name="price" id="price" step="0.01" value="<?php echo e(old('price', $book->price ?? '')); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock Quantity</label>
                        <input type="number" name="stock" id="stock" value="<?php echo e(old('stock', $book->stock ?? 0)); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="isbn">ISBN (for Google Books API integration)</label>
                    <input type="text" name="isbn" id="isbn" value="<?php echo e(old('isbn', $book->isbn ?? '')); ?>" placeholder="e.g. 9780141036144">
                </div>

                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="url" name="image_url" id="image_url" value="<?php echo e(old('image_url', $book->image_url ?? '')); ?>" placeholder="https://example.com/cover.jpg">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" rows="5"><?php echo e(old('description', $book->description ?? '')); ?></textarea>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary"><?php echo e(isset($book) ? 'Update Book' : 'Save Book'); ?></button>
                    <a href="<?php echo e(route('admin.books.index')); ?>" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\divah\OneDrive\Desktop\online-book-store\resources\views/admin/books/create.blade.php ENDPATH**/ ?>