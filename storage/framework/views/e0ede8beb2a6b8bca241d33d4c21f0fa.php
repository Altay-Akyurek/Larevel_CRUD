
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3">
    <h4>Ürünler</h4>
    <a href="<?php echo e(route('products.create')); ?>" class="btn btn-success">Yeni Ürün Ekle</a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>Resim</th>
            <th>Başlık</th>
            <th>Kategori</th>
            <th>Fiyat</th>
            <th>Durum</th>
            <th>İşlemler</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td>
                    <img src="<?php echo e(asset('uploads/products/'.$item->image)); ?>" width="100px" height="100px"  alt="">
                </td>
                <td><?php echo e($item->title); ?></td>
                <td><?php echo e($item->category->title); ?></td>
                <td><?php echo e($item->price); ?> TL</td>
                <td>
                    <button class="btn btn-sm toggle-status <?php echo e($item->status ? 'btn-success':'btn-secondary'); ?>" data-id="<?php echo e($item->id); ?>">
                        <?php echo e($item->status ? 'Aktif' : 'Pasif'); ?>

                    </button>
                </td>
                <td>
                    <a href="<?php echo e(route('products.edit', $item->id)); ?>" class="btn btn-warning btn-sm">Düzenle</a>
                    <a href="<?php echo e(route('products.destroy', $item->id)); ?>" onclick="return confirm('Bu ürün silinsinmi,Bu işlem geri alınamaz')" class="btn btn-danger btn-sm">Sil</a>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
    <script>
        $('.toggle-status').click(function(){
            var btn=$(this);
            var id=btn.data('id');
            
            $.post("<?php echo e(url('products/status/')); ?>/" + id,{_token:'<?php echo e(csrf_token()); ?>'}, function(res){
                if(res.status){
                    btn.removeClass('btn-secondary').addClass('btn-success').text('Aktif');
                }
                else{
                    btn.removeClass('btn-success').addClass('btn-secondary').text('Pasif');
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Monster\Desktop\xamapp\htdocs\php\LARAVELCRUD\resources\views/products/index.blade.php ENDPATH**/ ?>