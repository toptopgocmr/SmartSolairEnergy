<?php $__env->startSection('title', 'Factures'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Factures</h1>
    <p class="muted">Toutes les factures émises, tous dossiers confondus.</p>

    <div class="card">
        <form method="GET" class="grid cols-3" style="margin-bottom:16px;">
            <input type="text" name="q" placeholder="Rechercher (n° facture, client)" value="<?php echo e(request('q')); ?>">
            <select name="statut">
                <option value="">Tous les statuts</option>
                <?php $__currentLoopData = ['brouillon','envoyee','payee_partiel','payee','annulee']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php if(request('statut') === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn secondaire" type="submit">Filtrer</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>N° Facture</th>
                    <th>Client</th>
                    <th>Dossier</th>
                    <th>Date</th>
                    <th>Total TTC</th>
                    <th>Payé</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $factures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($f->numero_facture); ?></td>
                        <td><?php echo e($f->client->nom ?? '—'); ?></td>
                        <td><a href="<?php echo e(route('admin.dossiers.show', $f->dossier)); ?>"><?php echo e($f->dossier->numero_dossier ?? '—'); ?></a></td>
                        <td><?php echo e(optional($f->date_facture)->format('d/m/Y')); ?></td>
                        <td><?php echo e(number_format($f->total_ttc, 0, ',', ' ')); ?> FCFA</td>
                        <td><?php echo e(number_format($f->montant_paye, 0, ',', ' ')); ?> FCFA</td>
                        <td>
                            <?php
                                $couleur = match($f->statut) { 'payee' => '', 'payee_partiel', 'envoyee' => 'orange', 'annulee' => 'rouge', default => 'gris' };
                            ?>
                            <span class="badge <?php echo e($couleur); ?>"><?php echo e($f->statut); ?></span>
                        </td>
                        <td><a href="<?php echo e(route('admin.factures.show', $f)); ?>">Voir</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="muted">Aucune facture pour le moment.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top:16px;"><?php echo e($factures->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SMARTSOLAIRE\smart-backend\resources\views/admin/factures/index.blade.php ENDPATH**/ ?>