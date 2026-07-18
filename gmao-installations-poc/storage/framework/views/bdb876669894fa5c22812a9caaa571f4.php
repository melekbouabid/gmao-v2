<?php $__env->startSection('title', 'Budget - ' . $installation->code_installation); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Budget - <?php echo e($installation->code_installation); ?></h1>
        <p class="breadcrumb"><a href="<?php echo e(route('installations.index')); ?>">Installations</a> > <a href="<?php echo e(route('installations.show', $installation)); ?>"><?php echo e($installation->nom); ?></a> > Budget</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo e(route('installations.budget.export', $installation)); ?>" class="btn btn-gmao-secondary">
            <i class="fa-solid fa-file-export me-2"></i>Exporter budget
        </a>
        <a href="<?php echo e(route('installations.show', $installation)); ?>" class="btn btn-gmao-secondary">Retour</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Table budget installation</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-gmao mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Profil</th>
                    <th>Client / site</th>
                    <th>Statut</th>
                    <th>Budget prevu</th>
                    <th>Total frais</th>
                    <th>Penalites</th>
                    <th>Total final</th>
                    <th>Devise</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong><?php echo e($installation->code_installation); ?></strong></td>
                    <td><?php echo e($installation->nom); ?></td>
                    <td><?php echo e($installation->type_profil); ?></td>
                    <td><?php echo e($installation->client?->nom ?? '-'); ?></td>
                    <td><span class="badge bg-secondary"><?php echo e($installation->statut); ?></span></td>
                    <td><?php echo e(number_format($summary['budget_prevu'] ?? 0, 2)); ?></td>
                    <td><?php echo e(number_format($summary['total_frais'], 2)); ?></td>
                    <td><?php echo e(number_format($summary['total_penalites'], 2)); ?></td>
                    <td><strong><?php echo e(number_format($summary['total_final'], 2)); ?></strong></td>
                    <td><?php echo e($budget->devise ?? 'EUR'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Coverage Status Badge -->
<div class="alert alert-info mb-4">
    <div class="d-flex align-items-center">
        <i class="fa-solid fa-shield-halved fa-2x me-3"></i>
        <div>
            <strong>Régime de prise en charge:</strong> 
            <span class="badge bg-<?php echo e($summary['regime_prise_en_charge'] === 'garantie' ? 'success' : ($summary['regime_prise_en_charge'] === 'contrat_renouvelable' ? 'warning' : 'danger')); ?>">
                <?php echo e($summary['regime_prise_en_charge'] === 'garantie' ? 'Sous garantie ST IET/Philips' : ($summary['regime_prise_en_charge'] === 'contrat_renouvelable' ? 'Contrat renouvelable' : 'Hors contrat')); ?>

            </span>
            <br>
            <strong>Statut couverture:</strong> 
            <span class="badge bg-<?php echo e($summary['statut_couverture'] === 'garantie' ? 'success' : 'warning'); ?>">
                <?php echo e($summary['statut_couverture'] === 'garantie' ? 'Garantie active' : ($summary['statut_couverture'] === 'contrat_renouvelable' ? 'Contrat renouvelable' : 'À vérifier')); ?>

            </span>
            <?php if($summary['reference_contrat']): ?>
                <br><strong>Référence contrat:</strong> <?php echo e($summary['reference_contrat']); ?>

            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Budget Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Budget Prévu</h6>
                <h3 class="text-primary"><?php echo e(number_format($summary['budget_prevu'] ?? 0, 2)); ?> <?php echo e($budget->devise ?? 'EUR'); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Total Frais</h6>
                <h3 class="text-info"><?php echo e(number_format($summary['total_frais'], 2)); ?> <?php echo e($budget->devise ?? 'EUR'); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Pénalités</h6>
                <h3 class="text-danger"><?php echo e(number_format($summary['total_penalites'], 2)); ?> <?php echo e($budget->devise ?? 'EUR'); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Total Final</h6>
                <h3 class="text-success"><?php echo e(number_format($summary['total_final'], 2)); ?> <?php echo e($budget->devise ?? 'EUR'); ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Budget Configuration Form -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Configuration Budget</h5>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('installations.budget.update', $installation)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('POST'); ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label">Régime de prise en charge</label>
                        <select name="regime_prise_en_charge" class="form-select" required>
                            <option value="garantie" <?php echo e($budget && $budget->regime_prise_en_charge === 'garantie' ? 'selected' : ''); ?>>Garantie ST IET/Philips</option>
                            <option value="contrat_renouvelable" <?php echo e($budget && $budget->regime_prise_en_charge === 'contrat_renouvelable' ? 'selected' : ''); ?>>Contrat renouvelable</option>
                            <option value="hors_contrat" <?php echo e($budget && $budget->regime_prise_en_charge === 'hors_contrat' ? 'selected' : ''); ?>>Hors contrat</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label">Budget prévu</label>
                        <input type="number" name="budget_prevu" class="form-control" step="0.01" value="<?php echo e($budget->budget_prevu ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label">Devise</label>
                        <select name="devise" class="form-select" required>
                            <option value="EUR" <?php echo e(($budget->devise ?? 'EUR') === 'EUR' ? 'selected' : ''); ?>>EUR - Euro</option>
                            <option value="TND" <?php echo e(($budget->devise ?? 'EUR') === 'TND' ? 'selected' : ''); ?>>TND - Dinar tunisien</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label">Référence contrat</label>
                        <input type="text" name="reference_contrat" class="form-control" value="<?php echo e($budget->reference_contrat ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label">Statut validation</label>
                        <select name="statut_validation" class="form-select" required>
                            <option value="brouillon" <?php echo e($budget && $budget->statut_validation === 'brouillon' ? 'selected' : ''); ?>>Brouillon</option>
                            <option value="en_cours" <?php echo e($budget && $budget->statut_validation === 'en_cours' ? 'selected' : ''); ?>>En cours</option>
                            <option value="valide" <?php echo e($budget && $budget->statut_validation === 'valide' ? 'selected' : ''); ?>>Validé</option>
                            <option value="rejete" <?php echo e($budget && $budget->statut_validation === 'rejete' ? 'selected' : ''); ?>>Rejeté</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-3">
                        <label class="form-label">Notes finance</label>
                        <textarea name="notes_finance" class="form-control" rows="2"><?php echo e($budget->notes_finance ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-gmao-primary">
                <i class="fa-solid fa-save me-1"></i> Enregistrer
            </button>
        </form>
    </div>
</div>

<!-- Time Penalty Configuration -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Pénalités de Temps</h5>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('installations.time-penalty.update', $installation)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('POST'); ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label">Date limite contractuelle</label>
                        <input type="date" name="date_limite_contractuelle" class="form-control" value="<?php echo e($timePenalty->date_limite_contractuelle ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label">Pénalité par jour</label>
                        <input type="number" name="penalite_par_jour" class="form-control" step="0.01" value="<?php echo e($timePenalty->penalite_par_jour ?? 0); ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label">Payeur</label>
                        <input type="text" name="payeur" class="form-control" value="<?php echo e($timePenalty->payeur ?? 'ST_IET'); ?>" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label class="form-label">Raison retard</label>
                        <input type="text" name="raison_retard" class="form-control" value="<?php echo e($timePenalty->raison_retard ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label class="form-label">Applicable</label>
                        <div class="form-check mt-2">
                            <input type="checkbox" name="applicable" class="form-check-input" value="1" <?php echo e($timePenalty && $timePenalty->applicable ? 'checked' : ''); ?>>
                            <label class="form-check-label">Appliquer pénalité</label>
                        </div>
                    </div>
                </div>
            </div>
            <?php if($timePenalty && $timePenalty->jours_retard > 0): ?>
            <div class="alert alert-warning">
                <strong>Jours de retard:</strong> <?php echo e($timePenalty->jours_retard); ?> | 
                <strong>Montant pénalité:</strong> <?php echo e(number_format($timePenalty->montant_penalite, 2)); ?> <?php echo e($budget->devise ?? 'EUR'); ?>

            </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-gmao-primary">
                <i class="fa-solid fa-save me-1"></i> Enregistrer
            </button>
        </form>
    </div>
</div>

<!-- Expenses Section -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Dépenses</h5>
        <button type="button" class="btn btn-gmao-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            <i class="fa-solid fa-plus me-1"></i> Ajouter Dépense
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-gmao table-hover">
                <thead>
                    <tr>
                        <th>Type Depense</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Fournisseur</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                        <th>Montant Total</th>
                        <th>TVA</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <span class="badge bg-secondary">
                                <?php echo e($expense->type_depense === 'transport_aller' ? 'Transport aller' : 
                                   ($expense->type_depense === 'transport_retour' ? 'Transport retour' : 
                                   ($expense->type_depense === 'hotel' ? 'Hôtel' : 
                                   ($expense->type_depense === 'repas' ? 'Repas' : 
                                   ($expense->type_depense === 'piece_equipement' ? 'Pièce équipement' : 'Autre frais'))))); ?>

                            </span>
                        </td>
                        <td><?php echo e($expense->date_depense->format('d/m/Y')); ?></td>
                        <td><?php echo e($expense->description); ?></td>
                        <td><?php echo e($expense->fournisseur ?? '-'); ?></td>
                        <td><?php echo e($expense->quantite); ?></td>
                        <td><?php echo e(number_format($expense->montant_unitaire, 2)); ?></td>
                        <td><strong><?php echo e(number_format($expense->montant_total, 2)); ?></strong></td>
                        <td><?php echo e(number_format($expense->tva, 2)); ?></td>
                        <td>
                            <form action="<?php echo e(route('installations.expenses.destroy', [$installation, $expense])); ?>" method="POST" onsubmit="return confirm('Supprimer cette dépense?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-action btn-delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4">Aucune dépense enregistrée.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-end"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($expenses->sum('montant_total'), 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($expenses->sum('tva'), 2)); ?></strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Add Expense Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter une Dépense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('installations.expenses.store', $installation)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Type de dépense</label>
                        <select name="type_depense" class="form-select" required>
                            <option value="transport_aller">Transport aller</option>
                            <option value="transport_retour">Transport retour</option>
                            <option value="hotel">Hôtel</option>
                            <option value="repas">Repas</option>
                            <option value="piece_equipement">Pièce équipement</option>
                            <option value="autre_frais">Autre frais</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date_depense" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Fournisseur</label>
                        <input type="text" name="fournisseur" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Quantité</label>
                                <input type="number" name="quantite" class="form-control" step="0.01" value="1" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Prix unitaire</label>
                                <input type="number" name="montant_unitaire" class="form-control" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label">TVA</label>
                                <input type="number" name="tva" class="form-control" step="0.01" value="0">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-gmao-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI\OneDrive\Desktop\project GMAO\gmao-installations-poc\resources\views/installations/budget.blade.php ENDPATH**/ ?>