<?php $__env->startSection('title', 'Tableau de bord'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Tableau de bord</h1>
    <p class="muted">Vue d'ensemble de l'activité terrain, devis et facturation.</p>

    <div class="card grid cols-4">
        <div class="stat">
            <div class="num"><?php echo e($stats['dossiers_total']); ?></div>
            <div class="label">Fiches terrain</div>
        </div>
        <div class="stat">
            <div class="num"><?php echo e($stats['dossiers_soumis']); ?></div>
            <div class="label">Fiches à traiter</div>
        </div>
        <div class="stat">
            <div class="num"><?php echo e($stats['devis_en_attente']); ?></div>
            <div class="label">Devis en attente</div>
        </div>
        <div class="stat">
            <div class="num"><?php echo e($stats['factures_impayees']); ?></div>
            <div class="label">Factures impayées</div>
        </div>
    </div>

    <div class="card">
        <h2>Dernières fiches d'expertise</h2>
        <table>
            <thead>
                <tr>
                    <th>N° Dossier</th>
                    <th>Client</th>
                    <th>Agent</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $derniersDossiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dossier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($dossier->numero_dossier); ?></td>
                        <td><?php echo e($dossier->client->nom ?? '—'); ?></td>
                        <td><?php echo e($dossier->agent->name ?? '—'); ?></td>
                        <td><?php echo e(optional($dossier->date_intervention)->format('d/m/Y')); ?></td>
                        <td><span class="badge"><?php echo e($dossier->statut); ?></span></td>
                        <td><a href="<?php echo e(route('admin.dossiers.show', $dossier)); ?>">Voir</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="muted">Aucune fiche pour le moment.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SMARTSOLAIRE\smart-backend\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>