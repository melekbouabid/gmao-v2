<?php $__env->startSection('title', 'Detail Equipement'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><?php echo e($equipement->designation); ?> (<?php echo e($equipement->code); ?>)</h1>
        <p class="breadcrumb"><a href="<?php echo e(route('equipements.index')); ?>">Equipements</a> > Detail</p>
    </div>
    <div>
        <a href="<?php echo e(route('equipements.edit', $equipement)); ?>" class="btn btn-gmao-warning me-2">Modifier</a>
        <a href="<?php echo e(route('equipements.index')); ?>" class="btn btn-gmao-secondary">Retour</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h4 class="mb-3 text-primary">Details Techniques</h4>
        <ul class="detail-list">
            <li><span class="detail-label">Numero</span><span class="detail-value"><?php echo e($equipement->numero_equipement); ?></span></li>
            <li><span class="detail-label">Marque</span><span class="detail-value"><?php echo e($equipement->marque); ?></span></li>
            <li><span class="detail-label">Modele</span><span class="detail-value"><?php echo e($equipement->modele); ?></span></li>
            <li><span class="detail-label">Numero Serie</span><span class="detail-value"><?php echo e($equipement->numero_serie); ?></span></li>
            <li><span class="detail-label">Client ID</span><span class="detail-value"><?php echo e($equipement->client_id); ?></span></li>
        </ul>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h4 class="mb-3 text-primary">Code QR</h4>
        <div class="text-center">
            <img src="<?php echo e($equipement->getQrCodeUrl(200)); ?>" alt="QR Code" class="img-fluid" style="max-width: 200px;">
            <p class="mt-2 text-muted small">Scannez ce code pour accéder aux informations de l'équipement</p>
            <a href="<?php echo e(route('equipements.scan', $equipement)); ?>" target="_blank" class="btn btn-gmao-primary btn-sm mt-2">
                <i class="fa-solid fa-qrcode me-1"></i> Voir page mobile
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
            <h4 class="mb-0 text-primary">Sous-equipements</h4>
            <a href="<?php echo e(route('sous-equipements.create')); ?>" class="btn btn-gmao-primary btn-sm">Ajouter</a>
        </div>
        <table class="table table-gmao table-hover mb-0">
            <thead>
                <tr>
                    <th>Identifiant</th>
                    <th>Designation</th>
                    <th>Marque</th>
                    <th>Modele</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $equipement->sousEquipements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sousEquipement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($sousEquipement->identifiant); ?></td>
                        <td><?php echo e($sousEquipement->designation); ?></td>
                        <td><?php echo e($sousEquipement->marque); ?></td>
                        <td><?php echo e($sousEquipement->modele); ?></td>
                        <td>
                            <a href="<?php echo e(route('sous-equipements.show', $sousEquipement)); ?>" class="btn btn-action btn-view" title="Voir">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="<?php echo e(route('sous-equipements.edit', $sousEquipement)); ?>" class="btn btn-action btn-edit" title="Modifier">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">Aucun sous-equipement rattache.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI\OneDrive\Desktop\project GMAO\gmao-installations-poc\resources\views/equipements/show.blade.php ENDPATH**/ ?>