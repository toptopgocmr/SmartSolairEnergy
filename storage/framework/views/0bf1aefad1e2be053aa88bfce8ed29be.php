<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> · Smart Solar Energy</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" type="image/jpeg" href="<?php echo e(asset('images/logo.jpeg')); ?>">
    <style>
        :root {
            --navy: #232f3e;
            --navy-light: #2b3b4d;
            --orange: #ec7211;
            --orange-hover: #eb5f07;
            --vert: #1e7d32;
            --gris: #5f6b6d;
            --texte: #16191f;
            --bordure: #d5dbdb;
            --bg: #ffffff;
            --bg-panel: #f2f3f3;
        }
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            margin: 0;
            background: var(--bg);
            color: var(--texte);
            font-size: 14px;
        }
        .topbar {
            background: var(--navy);
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 52px;
        }
        .brand { display: flex; align-items: center; gap: 8px; font-weight: 700; color: #fff; font-size: 15px; }
        .brand img { width: 26px; height: 26px; object-fit: contain; border-radius: 4px; background: #fff; padding: 2px; }
        .brand .smart { color: #fff; }
        .brand .solar { color: var(--orange); }
        nav.main { display: flex; align-items: center; height: 100%; }
        nav.main a {
            margin-right: 4px;
            padding: 0 14px;
            height: 52px;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #d5dbdb;
            font-size: 13.5px;
            font-weight: 600;
            border-bottom: 3px solid transparent;
        }
        nav.main a.active, nav.main a:hover { color: #fff; border-bottom-color: var(--orange); background: var(--navy-light); }
        nav.main form { margin-left: 10px; }
        .wrap { max-width: 1180px; margin: 24px auto; padding: 0 20px 40px; }
        .card {
            background: #fff;
            border-radius: 4px;
            border: 1px solid var(--bordure);
            padding: 20px;
            margin-bottom: 18px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th, td { padding: 10px 10px; border-bottom: 1px solid #eaeded; text-align: left; }
        th { color: var(--gris); font-size: 11.5px; text-transform: uppercase; letter-spacing: .04em; background: var(--bg-panel); font-weight: 700; }
        tbody tr:hover { background: #fafbfb; }
        .badge {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 3px;
            font-size: 11.5px;
            font-weight: 700;
            background: #ecfdf3;
            color: #027a48;
            border: 1px solid #abefc6;
        }
        .badge.orange { background: #fff6e6; color: #b54708; border: 1px solid #fedf89; }
        .badge.rouge { background: #fef3f2; color: #b42318; border: 1px solid #fecdca; }
        .badge.gris { background: #f2f4f7; color: #475467; border: 1px solid #eaecf0; }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 3px;
            background: var(--orange);
            color: #fff;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 700;
            border: 1px solid var(--orange);
            cursor: pointer;
        }
        .btn:hover { background: var(--orange-hover); border-color: var(--orange-hover); }
        .btn.orange { background: var(--orange); border-color: var(--orange); }
        .btn.secondaire { background: #fff; color: var(--texte); border: 1px solid #879596; }
        .btn.secondaire:hover { background: #f2f3f3; }
        input, select, textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #879596;
            border-radius: 3px;
            font-size: 14px;
            font-family: inherit;
            background: #fff;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(236,114,17,0.18);
        }
        label { font-size: 12.5px; font-weight: 700; color: var(--texte); display: block; margin-bottom: 5px; }
        .grid { display: grid; gap: 14px; }
        .grid.cols-2 { grid-template-columns: 1fr 1fr; }
        .grid.cols-3 { grid-template-columns: repeat(3, 1fr); }
        .grid.cols-4 { grid-template-columns: repeat(4, 1fr); }
        .stat { text-align: center; padding: 6px 0; border-right: 1px solid #eaeded; }
        .stat:last-child { border-right: none; }
        .stat .num { font-size: 26px; font-weight: 800; color: var(--navy); }
        .stat .label { font-size: 12.5px; color: var(--gris); margin-top: 2px; }
        .alert { padding: 10px 14px; border-radius: 3px; margin-bottom: 16px; font-size: 13.5px; border: 1px solid; }
        .alert.success { background: #ecfdf3; color: #027a48; border-color: #abefc6; }
        .alert.error { background: #fef3f2; color: #b42318; border-color: #fecdca; }
        h1 { font-size: 20px; margin: 0 0 4px; color: var(--navy); }
        h2 { font-size: 15px; color: var(--navy); }
        .muted { color: var(--gris); font-size: 12.5px; }
        .section-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--navy);
            font-weight: 700;
            margin: 22px 0 10px;
            padding-bottom: 6px;
            border-bottom: 2px solid var(--orange);
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="brand">
            <img src="<?php echo e(asset('images/logo.jpeg')); ?>" alt="Smart Solar Energy" style="width:34px; height:34px;">
        </div>
        <?php if(auth()->guard()->check()): ?>
        <nav class="main">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">Tableau de bord</a>
            <a href="<?php echo e(route('admin.dossiers.index')); ?>" class="<?php echo e(request()->routeIs('admin.dossiers.*') ? 'active' : ''); ?>">Fiches terrain</a>
            <a href="<?php echo e(route('admin.devis.index')); ?>" class="<?php echo e(request()->routeIs('admin.devis.*') ? 'active' : ''); ?>">Devis</a>
            <a href="<?php echo e(route('admin.factures.index')); ?>" class="<?php echo e(request()->routeIs('admin.factures.*') ? 'active' : ''); ?>">Factures</a>
            <?php if(auth()->user()->isAdmin()): ?>
                <a href="<?php echo e(route('admin.agents.index')); ?>" class="<?php echo e(request()->routeIs('admin.agents.*') ? 'active' : ''); ?>">Agents</a>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn secondaire" style="padding:6px 14px;">Déconnexion (<?php echo e(auth()->user()->name); ?>)</button>
            </form>
        </nav>
        <?php endif; ?>
    </div>

    <div class="wrap">
        <?php if(session('success')): ?>
            <div class="alert success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert error">
                <ul style="margin:0; padding-left:18px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>
</html>
<?php /**PATH D:\SMARTSOLAIRE\smart-backend\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>