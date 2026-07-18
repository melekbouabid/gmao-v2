<?php $__env->startSection('title', 'Liste des Installations'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1>Liste des Installations</h1>
        <p class="breadcrumb">GMAO > Installations</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo e(route('installations.graph')); ?>" class="btn btn-gmao-secondary">
            <i class="fa-solid fa-network-wired me-2"></i>Graphe Installation
        </a>
        <a href="<?php echo e(route('installations.index', array_merge($filters, ['export' => 1]))); ?>" class="btn btn-gmao-secondary">
            <i class="fa-solid fa-file-export me-2"></i>Exporter la liste
        </a>
        <a href="<?php echo e(route('installations.calendar')); ?>" class="btn btn-gmao-secondary">
            <i class="fa-solid fa-calendar-days me-2"></i>Calendrier
        </a>
        <a href="<?php echo e(route('installations.create')); ?>" class="btn btn-gmao-primary">
            <i class="fa-solid fa-plus me-2"></i>Nouvelle Installation
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('installations.index')); ?>" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Recherche</label>
                <input type="text" name="search" class="form-control" value="<?php echo e($filters['search'] ?? ''); ?>" placeholder="Code ou nom">
            </div>
            <div class="col-md-2">
                <label class="form-label">Profil</label>
                <select name="type_profil" class="form-select">
                    <option value="">Tous</option>
                    <option value="IRM" <?php if(($filters['type_profil'] ?? '') === 'IRM'): echo 'selected'; endif; ?>>IRM</option>
                    <option value="CATHETERISME" <?php if(($filters['type_profil'] ?? '') === 'CATHETERISME'): echo 'selected'; endif; ?>>Catheterisme</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select">
                    <option value="">Tous</option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statut): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($statut); ?>" <?php if(($filters['statut'] ?? '') === $statut): echo 'selected'; endif; ?>><?php echo e($statut); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Client / site</label>
                <select name="client_id" class="form-select">
                    <option value="">Tous</option>
                    <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($client->id); ?>" <?php if(($filters['client_id'] ?? '') == $client->id): echo 'selected'; endif; ?>><?php echo e($client->nom); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="documents_manquants" value="1" id="documents_manquants" <?php if(!empty($filters['documents_manquants'])): echo 'checked'; endif; ?>>
                    <label class="form-check-label" for="documents_manquants">Docs requis manquants</label>
                </div>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-gmao-primary">Filtrer</button>
                <a href="<?php echo e(route('installations.index')); ?>" class="btn btn-gmao-secondary">Reinitialiser</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-gmao table-hover mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Profil</th>
                    <th>Client / site</th>
                    <th>Equipement principal</th>
                    <th>Statut</th>
                    <th>Criticite</th>
                    <th>Budget prevu</th>
                    <th>Total final</th>
                    <th>Debut prevu</th>
                    <th>Docs manquants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $installations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $installation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($installation->code_installation); ?></strong></td>
                    <td><?php echo e($installation->nom); ?></td>
                    <td>
                        <?php if($installation->type_profil === 'IRM'): ?>
                            <span class="badge badge-profil-irm">IRM</span>
                        <?php else: ?>
                            <span class="badge badge-profil-cathlab">CATHETERISME</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($installation->client?->nom ?? '-'); ?></td>
                    <td><?php echo e($installation->equipementPrincipal?->code ?? '-'); ?></td>
                    <td><span class="badge bg-secondary"><?php echo e($installation->statut); ?></span></td>
                    <td><?php echo e($installation->criticite ?? 'N/A'); ?></td>
                    <td>
                        <?php if($installation->budget): ?>
                            <?php echo e(number_format($installation->budget->budget_prevu ?? 0, 2)); ?> <?php echo e($installation->budget->devise); ?>

                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($installation->budget): ?>
                            <?php echo e(number_format($installation->budget->total_final ?? 0, 2)); ?> <?php echo e($installation->budget->devise); ?>

                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?php echo e(optional($installation->planned_start_date)->format('d/m/Y') ?? '-'); ?></td>
                    <td>
                        <?php ($missingCount = count($installation->missingRequiredDocumentCategories())); ?>
                        <?php if($missingCount): ?>
                            <span class="badge bg-danger" title="<?php echo e(implode(', ', $installation->missingRequiredDocumentCategories())); ?>">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i><?php echo e($missingCount); ?> manquant(s)
                            </span>
                        <?php else: ?>
                            <span class="badge bg-success" title="Tous les documents requis sont presents">
                                <i class="fa-solid fa-check me-1"></i>Complet
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('installations.show', $installation)); ?>" class="btn btn-action btn-view" title="Voir"><i class="fa-solid fa-eye"></i></a>
                        <a href="<?php echo e(route('installations.budget', $installation)); ?>" class="btn btn-action btn-view" title="Budget"><i class="fa-solid fa-calculator"></i></a>
                        <a href="<?php echo e(route('installations.edit', $installation)); ?>" class="btn btn-action btn-edit" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                        <form action="<?php echo e(route('installations.destroy', $installation)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette installation ?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-action btn-delete" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="12" class="text-center py-4">Aucune installation trouvee.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI\OneDrive\Desktop\project GMAO\gmao-installations-poc\resources\views/installations/index.blade.php ENDPATH**/ ?>