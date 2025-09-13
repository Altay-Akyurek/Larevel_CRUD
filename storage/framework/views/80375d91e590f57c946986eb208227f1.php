 
<?php $__env->startSection('content'); ?> 
<h4>Ürün Düzenle</h4> 

<form action="<?php echo e(route('products.update',$product->id)); ?>" method="post" enctype="multipart/form-data"> 
<?php echo csrf_field(); ?> 

    <div class="mb-3">
        <label for="">Ürün Adı:</label> 
        <input type="text" name="title" value="<?php echo e($product->title); ?>" class="form-control" required> 
    </div>

    <div class="mb-3">
        <label for="">Kategori:</label> 
        <select name="category_id" class="form-control">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <option value="<?php echo e($id); ?>"<?php echo e($product->category_id ==$id ? 'selected':' '); ?>><?php echo e($cat); ?></option> 
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="">Açıklama:</label> 
        <textarea name="description" class="form-control" cols="30" rows="10" required><?php echo e($product->description); ?></textarea> 
    </div>

    <div class="mb-3">
        <label for="">Fiyat:</label> 
        <input type="number" value="<?php echo e($product->price); ?>" step="0.01" name="price" class="form-control" required> 
    </div>

    <div class="mb-3">
        <label for="">Resim:</label> 
        <?php if($product ->image): ?>
            <img src="<?php echo e(asset('uploads/products/'.$product->image)); ?>" width="200px" height="200px"  alt="">
        <?php endif; ?>
        <input type="file" name="image" class="form-control" required> 
    </div>
    
    <button class="btn btn-primary">Güncelle</button> 
    
</form>
<?php $__env->stopSection(); ?> 

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Monster\Desktop\xamapp\htdocs\php\LARAVELCRUD\resources\views/products/edit.blade.php ENDPATH**/ ?>