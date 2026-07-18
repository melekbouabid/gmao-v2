<?php $__env->startSection('title', 'Liste des Équipements'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Liste des Équipements</h1>
        <p class="breadcrumb">GMAO > Équipements</p>
    </div>
    <div>
        <a href="<?php echo e(route('equipements.create')); ?>" class="btn btn-gmao-primary">
            <i class="fa-solid fa-plus me-2"></i>Nouvel Équipement
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-gmao table-hover mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Numéro</th>
                    <th>Modèle</th>
                    <th>Marque</th>
                    <th>Désignation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $equipements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($equipement->code); ?></strong></td>
                    <td><?php echo e($equipement->numero_equipement); ?></td>
                    <td><?php echo e($equipement->modele); ?></td>
                    <td><?php echo e($equipement->marque); ?></td>
                    <td><?php echo e($equipement->designation); ?></td>
                    <td>
                        <a href="<?php echo e(route('equipements.show', $equipement)); ?>" class="btn btn-action btn-view" title="Voir"><i class="fa-solid fa-eye"></i></a>
                        <a href="<?php echo e(route('equipements.edit', $equipement)); ?>" class="btn btn-action btn-edit" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                        <form action="<?php echo e(route('equipements.destroy', $equipement)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr ?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-action btn-delete" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center py-4">Aucun équipement trouvé.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI\OneDrive\Desktop\project GMAO\gmao-installations-poc\resources\views/equipements/index.blade.php ENDPATH**/ ?>