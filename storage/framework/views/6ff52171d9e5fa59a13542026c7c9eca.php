<?php $__env->startSection('title', 'Nouveau compte'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Nouveau compte</h1>
    <p class="muted">Créer un accès agent terrain (app mobile) ou administrateur (espace web).</p>

    <form method="POST" action="<?php echo e(route('admin.agents.store')); ?>" class="card" style="max-width:520px;">
        <?php echo csrf_field(); ?>

        <label>Nom complet</label>
        <input type="text" name="name" value="<?php echo e(old('name')); ?>" required style="margin-bottom:14px;">

        <label>Email</label>
        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required style="margin-bottom:14px;">

        <label>Téléphone</label>
        <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" style="margin-bottom:14px;">

        <label>Rôle</label>
        <select name="role" style="margin-bottom:14px;">
            <option value="agent" <?php if(old('role', 'agent') === 'agent'): echo 'selected'; endif; ?>>Agent terrain</option>
            <option value="admin" <?php if(old('role') === 'admin'): echo 'selected'; endif; ?>>Administrateur</option>
        </select>

        <label>Mot de passe</label>
        <input type="password" name="password" minlength="8" required style="margin-bottom:14px;">

        <div style="margin-top:10px;">
            <button type="submit" class="btn">Créer le compte</button>
            <a href="<?php echo e(route('admin.agents.index')); ?>" class="btn secondaire">Annuler</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SMARTSOLAIRE\smart-backend\resources\views/admin/agents/create.blade.php ENDPATH**/ ?>