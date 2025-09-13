
<?php $__env->startSection('content'); ?>
<h4>Yeni Ürün Ekle</h4> 
<form action="<?php echo e(route('products.store')); ?>" method="post" enctype="multipart/form-data">
<?php echo csrf_field(); ?>

    <div class="mb-3">
        <label for="">Ürün Adı:</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="">Kategori:</label>
        <select name="category_id" class="form-control">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($id); ?>"><?php echo e($cat); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="">Açıklama:</label>
        <textarea name="description" class="form-control" cols="30" rows="10" required></textarea>
    </div>

    <div class="mb-3">
        <label for="">Fiyat:</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="">Resim:</label>
        <input type="file" name="image" class="form-control" required>
    </div>
    
    <button class="btn btn-primary">Kaydet</button>
    
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Monster\Desktop\xamapp\htdocs\php\LARAVELCRUD\resources\views/products/create.blade.php ENDPATH**/ ?>