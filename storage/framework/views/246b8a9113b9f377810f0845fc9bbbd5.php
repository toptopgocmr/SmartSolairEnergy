<?php $__env->startSection('title', 'Devis'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Devis</h1>
    <p class="muted">Tous les devis émis, tous dossiers confondus.</p>

    <div class="card">
        <form method="GET" class="grid cols-3" style="margin-bottom:16px;">
            <input type="text" name="q" placeholder="Rechercher (n° devis, client)" value="<?php echo e(request('q')); ?>">
            <select name="statut">
                <option value="">Tous les statuts</option>
                <?php $__currentLoopData = ['brouillon','envoye','accepte','refuse']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php if(request('statut') === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn secondaire" type="submit">Filtrer</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>N° Devis</th>
                    <th>Client</th>
                    <th>Dossier</th>
                    <th>Date</th>
                    <th>Total TTC</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $devis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($d->numero_devis); ?></td>
                        <td><?php echo e($d->client->nom ?? '—'); ?></td>
                        <td><a href="<?php echo e(route('admin.dossiers.show', $d->dossier)); ?>"><?php echo e($d->dossier->numero_dossier ?? '—'); ?></a></td>
                        <td><?php echo e(optional($d->date_devis)->format('d/m/Y')); ?></td>
                        <td><?php echo e(number_format($d->total_ttc, 0, ',', ' ')); ?> FCFA</td>
                        <td>
                            <?php
                                $couleur = match($d->statut) { 'accepte' => '', 'envoye' => 'orange', 'refuse' => 'rouge', default => 'gris' };
                            ?>
                            <span class="badge <?php echo e($couleur); ?>"><?php echo e($d->statut); ?></span>
                        </td>
                        <td><a href="<?php echo e(route('admin.devis.show', $d)); ?>">Voir</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="muted">Aucun devis pour le moment.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top:16px;"><?php echo e($devis->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SMARTSOLAIRE\smart-backend\resources\views/admin/devis/index.blade.php ENDPATH**/ ?>