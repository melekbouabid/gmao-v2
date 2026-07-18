<?php $__env->startSection('title', 'Liste des Sous-Équipements'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div><h1>Sous-Équipements</h1></div>
    <a href="<?php echo e(route('sous-equipements.create')); ?>" class="btn btn-gmao-primary">Nouveau</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-gmao">
            <thead>
                <tr>
                    <th>Identifiant</th>
                    <th>Désignation</th>
                    <th>Équipement Parent</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $sousEquipements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $se): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($se->identifiant); ?></td>
                    <td><?php echo e($se->designation); ?></td>
                    <td><?php echo e($se->equipement->code ?? 'N/A'); ?></td>
                    <td>
                        <a href="<?php echo e(route('sous-equipements.show', $se)); ?>" class="btn btn-action btn-view" title="Voir"><i class="fa-solid fa-eye"></i></a>
                        <a href="<?php echo e(route('sous-equipements.edit', $se)); ?>" class="btn btn-action btn-edit" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI\OneDrive\Desktop\project GMAO\gmao-installations-poc\resources\views/sous-equipements/index.blade.php ENDPATH**/ ?>