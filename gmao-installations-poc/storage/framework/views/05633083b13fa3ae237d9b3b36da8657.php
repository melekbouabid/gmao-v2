<?php $__env->startSection('title', 'Liste des Documents'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Documents</h1>
        <p class="breadcrumb">GMAO > Documents</p>
    </div>
    <div>
        <a href="<?php echo e(route('documents.create')); ?>" class="btn btn-gmao-primary">Nouveau Document</a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-gmao table-hover mb-0">
            <thead>
                <tr>
                    <th>Installation</th>
                    <th>Categorie</th>
                    <th>Type rapport</th>
                    <th>Profil</th>
                    <th>Version</th>
                    <th>Statut</th>
                    <th>Reference</th>
                    <th>Fichier</th>
                    <th>Actif</th>
                    <th>Bloquant</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($doc->installation->code_installation); ?></td>
                    <td><?php echo e($doc->categorie); ?></td>
                    <td><?php echo e($doc->type_rapport ?? '-'); ?></td>
                    <td><?php echo e($doc->profil_concerne); ?></td>
                    <td><?php echo e($doc->version); ?></td>
                    <td><?php echo e($doc->statut); ?></td>
                    <td><?php echo e($doc->reference_dms ?? $doc->reference_fichier ?? '-'); ?></td>
                    <td>
                        <?php if($doc->fichier_path): ?>
                            <a href="<?php echo e(\Illuminate\Support\Facades\Storage::url($doc->fichier_path)); ?>" target="_blank"><?php echo e($doc->fichier_original_name ?? 'Ouvrir'); ?></a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($doc->est_version_active ? 'Oui' : 'Non'); ?></td>
                    <td><?php echo e($doc->est_bloquant ? 'Oui' : 'Non'); ?></td>
                    <td>
                        <a href="<?php echo e(route('documents.show', $doc)); ?>" class="btn btn-action btn-view">Voir</a>
                        <a href="<?php echo e(route('documents.edit', $doc)); ?>" class="btn btn-action btn-edit">Editer</a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="11" class="text-center py-4">Aucun document trouve.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI\OneDrive\Desktop\project GMAO\gmao-installations-poc\resources\views/documents/index.blade.php ENDPATH**/ ?>