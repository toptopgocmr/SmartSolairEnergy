<?php $__env->startSection('title', 'Fiches terrain'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Fiches d'expertise technique</h1>
    <p class="muted">Fiches remontées par les agents terrain.</p>

    <div class="card">
        <form method="GET" class="grid cols-3" style="margin-bottom:16px;">
            <input type="text" name="q" placeholder="Rechercher (n° dossier, client)" value="<?php echo e(request('q')); ?>">
            <select name="statut">
                <option value="">Tous les statuts</option>
                <?php $__currentLoopData = ['brouillon','soumis','valide','devis_envoye','facture_envoyee']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php if(request('statut') === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn" type="submit">Filtrer</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>N° Dossier</th>
                    <th>Client</th>
                    <th>Agent</th>
                    <th>Type de site</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $dossiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dossier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($dossier->numero_dossier); ?></td>
                        <td><?php echo e($dossier->client->nom ?? '—'); ?></td>
                        <td><?php echo e($dossier->agent->name ?? '—'); ?></td>
                        <td><?php echo e($dossier->type_site); ?></td>
                        <td><?php echo e(optional($dossier->date_intervention)->format('d/m/Y')); ?></td>
                        <td><span class="badge"><?php echo e($dossier->statut); ?></span></td>
                        <td><a href="<?php echo e(route('admin.dossiers.show', $dossier)); ?>">Voir</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="muted">Aucune fiche trouvée.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top:16px;"><?php echo e($dossiers->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SMARTSOLAIRE\smart-backend\resources\views/admin/dossiers/index.blade.php ENDPATH**/ ?>