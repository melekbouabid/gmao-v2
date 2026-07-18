<?php $__env->startSection('title', 'Nouvelle Installation'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Nouvelle Installation</h1>
        <p class="breadcrumb"><a href="<?php echo e(route('installations.index')); ?>">Installations</a> > Nouvelle</p>
    </div>
</div>

<form action="<?php echo e(route('installations.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>

    <div class="row">
        <div class="col-md-8">
            <div class="form-section">
                <h3><i class="fa-solid fa-circle-info me-2"></i>Informations generales</h3>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Code Installation <span class="text-danger">*</span></label>
                        <input type="text" name="code_installation" class="form-control <?php $__errorArgs = ['code_installation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('code_installation')); ?>" required>
                        <?php $__errorArgs = ['code_installation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nom de la salle <span class="text-danger">*</span></label>
                        <input type="text" name="nom" class="form-control <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('nom')); ?>" required>
                        <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Type de Profil <span class="text-danger">*</span></label>
                        <select name="type_profil" id="type_profil" class="form-select <?php $__errorArgs = ['type_profil'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <option value="">Selectionner...</option>
                            <option value="IRM" <?php echo e(old('type_profil') == 'IRM' ? 'selected' : ''); ?>>IRM</option>
                            <option value="CATHETERISME" <?php echo e(old('type_profil') == 'CATHETERISME' ? 'selected' : ''); ?>>Catheterisme</option>
                        </select>
                        <?php $__errorArgs = ['type_profil'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Statut initial <span class="text-danger">*</span></label>
                        <select name="statut" class="form-select <?php $__errorArgs = ['statut'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <?php $__currentLoopData = \App\Models\Installation::standardStatuses(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statut): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($statut); ?>" <?php echo e(old('statut', 'Brouillon') == $statut ? 'selected' : ''); ?>><?php echo e($statut); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['statut'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Criticite</label>
                        <select name="criticite" class="form-select">
                            <option value="">Selectionner...</option>
                            <?php $__currentLoopData = ['Basse', 'Moyenne', 'Haute', 'Critique']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criticite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($criticite); ?>" <?php echo e(old('criticite') == $criticite ? 'selected' : ''); ?>><?php echo e($criticite); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fa-solid fa-calendar-days me-2"></i>Planification</h3>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Debut prevu</label>
                        <input type="date" name="planned_start_date" class="form-control" value="<?php echo e(old('planned_start_date')); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fin prevue</label>
                        <input type="date" name="planned_end_date" class="form-control" value="<?php echo e(old('planned_end_date')); ?>">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Debut reel</label>
                        <input type="date" name="actual_start_date" class="form-control" value="<?php echo e(old('actual_start_date')); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fin reelle</label>
                        <input type="date" name="actual_end_date" class="form-control" value="<?php echo e(old('actual_end_date')); ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Note / action calendrier</label>
                    <textarea name="calendar_note" class="form-control" rows="2" placeholder="Ex: reception salle, tests qualite, controle radioprotection"><?php echo e(old('calendar_note')); ?></textarea>
                </div>
            </div>

            <div class="form-section" id="cathlab-fields">
                <h3><i class="fa-solid fa-heart-pulse me-2"></i>Profil Salle de Catheterisme</h3>
                <?php echo $__env->make('installations.partials.cathlab-fields', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <div class="form-section" id="irm-fields">
                <h3><i class="fa-solid fa-magnet me-2"></i>Profil specifique IRM</h3>
                <?php echo $__env->make('installations._mri_fields', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <div class="form-section">
                <h3><i class="fa-solid fa-link me-2"></i>Rattachement</h3>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Equipement principal</label>
                        <select name="equipement_principal_id" class="form-select">
                            <option value="">Aucun equipement principal</option>
                            <?php $__currentLoopData = $equipements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($equip->id); ?>" <?php echo e(old('equipement_principal_id') == $equip->id ? 'selected' : ''); ?>>
                                    <?php echo e($equip->code); ?> - <?php echo e($equip->designation); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Client / site</label>
                        <select name="client_id" class="form-select">
                            <option value="">Aucun client</option>
                            <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($client->id); ?>" <?php echo e(old('client_id') == $client->id ? 'selected' : ''); ?>><?php echo e($client->nom); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Equipements secondaires</label>
                    <select name="equipements_secondaires[]" class="form-select" multiple size="5">
                        <?php $__currentLoopData = $equipements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($equip->id); ?>" <?php if(collect(old('equipements_secondaires', []))->contains($equip->id)): echo 'selected'; endif; ?>>
                                <?php echo e($equip->code); ?> - <?php echo e($equip->designation); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-section">
                <h3><i class="fa-solid fa-users me-2"></i>Responsabilites</h3>
                <div class="mb-3">
                    <label class="form-label">Responsable interne</label>
                    <select name="proprietaire_interne_id" class="form-select">
                        <option value="">Non assigne</option>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>" <?php echo e(old('proprietaire_interne_id') == $user->id ? 'selected' : ''); ?>><?php echo e($user->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-gmao-primary btn-lg"><i class="fa-solid fa-save me-2"></i>Enregistrer</button>
                    <a href="<?php echo e(route('installations.index')); ?>" class="btn btn-gmao-secondary"><i class="fa-solid fa-times me-2"></i>Annuler</a>
                </div>
            </div>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    const typeProfil = document.getElementById('type_profil');
    const cathFields = document.getElementById('cathlab-fields');
    const irmFields = document.getElementById('irm-fields');

    function toggleProfileFields() {
        const isCath = typeProfil.value === 'CATHETERISME';
        const isIrm = typeProfil.value === 'IRM';

        cathFields.style.display = isCath ? 'block' : 'none';
        irmFields.style.display = isIrm ? 'block' : 'none';

        // Toggle required attributes for cathlab fields
        const cathInputs = cathFields.querySelectorAll('input[required], select[required], textarea[required]');
        cathInputs.forEach(input => {
            if (isCath) {
                input.setAttribute('required', 'required');
            } else {
                input.removeAttribute('required');
            }
        });

        // Toggle required attributes for IRM fields
        const irmInputs = irmFields.querySelectorAll('input[required], select[required], textarea[required]');
        irmInputs.forEach(input => {
            if (isIrm) {
                input.setAttribute('required', 'required');
            } else {
                input.removeAttribute('required');
            }
        });
    }

    typeProfil.addEventListener('change', toggleProfileFields);
    toggleProfileFields();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI\OneDrive\Desktop\project GMAO\gmao-installations-poc\resources\views/installations/create.blade.php ENDPATH**/ ?>