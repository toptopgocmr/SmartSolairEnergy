<?php $__env->startSection('title', 'Agents'); ?>

<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
        <div>
            <h1>Agents & administrateurs</h1>
            <p class="muted">Gérez les comptes qui accèdent à l'application terrain et à l'espace admin.</p>
        </div>
        <a href="<?php echo e(route('admin.agents.create')); ?>" class="btn">+ Nouveau compte</a>
    </div>

    <div class="card">
        <form method="GET" class="grid cols-3" style="margin-bottom:16px;">
            <input type="text" name="q" placeholder="Rechercher (nom, email)" value="<?php echo e(request('q')); ?>">
            <button class="btn secondaire" type="submit">Rechercher</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Rôle</th>
                    <th>Fiches</th>
                    <th>Statut</th>
                    <th style="width:340px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($agent->name); ?></td>
                        <td><?php echo e($agent->email); ?></td>
                        <td><?php echo e($agent->phone ?? '—'); ?></td>
                        <td><span class="badge <?php echo e($agent->role === 'admin' ? 'orange' : ''); ?>"><?php echo e($agent->role); ?></span></td>
                        <td><?php echo e($agent->dossiers_count); ?></td>
                        <td>
                            <?php if($agent->actif): ?>
                                <span class="badge">Actif</span>
                            <?php else: ?>
                                <span class="badge rouge">Bloqué</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex; flex-wrap:wrap; gap:6px; align-items:center;">
                                <a href="<?php echo e(route('admin.agents.edit', $agent)); ?>" class="btn secondaire" style="padding:5px 10px; font-size:12px;">Modifier</a>

                                <form method="POST" action="<?php echo e(route('admin.agents.toggle', $agent)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="btn secondaire" style="padding:5px 10px; font-size:12px;">
                                        <?php echo e($agent->actif ? 'Bloquer' : 'Débloquer'); ?>

                                    </button>
                                </form>

                                <form method="POST" action="<?php echo e(route('admin.agents.reset-password', $agent)); ?>" style="display:flex; gap:4px; align-items:center;">
                                    <?php echo csrf_field(); ?>
                                    <input type="password" name="password" placeholder="Nouveau mot de passe" minlength="8" required style="width:150px; padding:5px 8px; font-size:12px;">
                                    <button type="submit" class="btn secondaire" style="padding:5px 10px; font-size:12px;">Réinitialiser</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="muted">Aucun compte trouvé.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top:16px;"><?php echo e($agents->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SMARTSOLAIRE\smart-backend\resources\views/admin/agents/index.blade.php ENDPATH**/ ?>