<?php $__env->startSection('title', 'Tableau de bord Installations'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Tableau de bord Installations</h1>
        <p class="breadcrumb">GMAO > KPIs Installations</p>
    </div>
    <?php if($currentUser->canManageInstallations()): ?>
        <a href="<?php echo e(route('installations.create')); ?>" class="btn btn-gmao-primary">
            <i class="fa-solid fa-plus me-2"></i>Nouvelle Installation
        </a>
    <?php endif; ?>
</div>

<div class="alert alert-info alert-gmao">
    <i class="fa-solid fa-user-shield me-2"></i>
    <strong>Rôle actif: <?php echo e(ucfirst($currentUser->role)); ?>.</strong>
    <?php echo e($currentUser->installationPermissionSummary()); ?>

</div>

<?php if($canViewStrategicKpis): ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 text-primary">KPIs stratégiques</h5>
        <span class="badge bg-primary">Visible Admin / Manager</span>
    </div>
    <div class="row mb-4">
        <?php $__currentLoopData = $strategicKpis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kpi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid <?php echo e($kpi['icon']); ?>"></i></div>
                    <div class="stat-value"><?php echo e($kpi['value']); ?></div>
                    <div class="stat-label"><?php echo e($kpi['label']); ?></div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 text-primary">Budget par devise</h5>
        <span class="badge bg-primary">EUR / TND</span>
    </div>
    <div class="row mb-4">
        <?php $__currentLoopData = $budgetByCurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency => $totals): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><?php echo e($currency === 'TND' ? 'Dinar tunisien' : 'Euro'); ?></span>
                        <span class="badge bg-secondary"><?php echo e($currency); ?></span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="text-muted small">Budget prevu</div>
                                <strong><?php echo e(number_format($totals['budget_prevu'], 2)); ?> <?php echo e($currency); ?></strong>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small">Total frais</div>
                                <strong><?php echo e(number_format($totals['total_frais'], 2)); ?> <?php echo e($currency); ?></strong>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small">Penalites</div>
                                <strong><?php echo e(number_format($totals['total_penalites'], 2)); ?> <?php echo e($currency); ?></strong>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small">Total final</div>
                                <strong><?php echo e(number_format($totals['total_final'], 2)); ?> <?php echo e($currency); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <div class="alert alert-warning alert-gmao">
        <i class="fa-solid fa-eye-slash me-2"></i>
        Les KPIs stratégiques globaux sont masqués pour le rôle biomédical. Les indicateurs ci-dessous restent orientés action terrain.
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 text-primary">KPIs opérationnels</h5>
    <span class="badge bg-secondary">Visible rôles internes</span>
</div>
<div class="row mb-4">
    <?php $__currentLoopData = $operationalKpis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kpi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid <?php echo e($kpi['icon']); ?>"></i></div>
                <div class="stat-value"><?php echo e($kpi['value']); ?></div>
                <div class="stat-label"><?php echo e($kpi['label']); ?></div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row">
    <?php if($canViewStrategicKpis): ?>
        <div class="col-md-5 mb-4">
            <div class="card">
                <div class="card-header">Répartition par statut</div>
                <div class="card-body p-0">
                    <table class="table table-gmao mb-0">
                        <thead>
                            <tr>
                                <th>Statut</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $statusCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statut => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($statut); ?></td>
                                    <td><strong><?php echo e($total); ?></strong></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="2" class="text-center">Aucune installation disponible.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="<?php echo e($canViewStrategicKpis ? 'col-md-7' : 'col-md-12'); ?> mb-4">
        <div class="card">
            <div class="card-header">Installations récentes</div>
            <div class="card-body p-0">
                <table class="table table-gmao mb-0">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom</th>
                            <th>Profil</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentInstallations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $installation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><strong><?php echo e($installation->code_installation); ?></strong></td>
                                <td><?php echo e($installation->nom); ?></td>
                                <td><?php echo e($installation->type_profil); ?></td>
                                <td><?php echo e($installation->statut); ?></td>
                                <td>
                                    <a href="<?php echo e(route('installations.show', $installation)); ?>" class="btn btn-action btn-view">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center">Aucune installation disponible.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI\OneDrive\Desktop\project GMAO\gmao-installations-poc\resources\views/dashboard.blade.php ENDPATH**/ ?>