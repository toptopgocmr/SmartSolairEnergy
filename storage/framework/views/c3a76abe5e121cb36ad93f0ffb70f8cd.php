<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin · Smart Solar Energy</title>
    <link rel="icon" type="image/jpeg" href="<?php echo e(asset('images/logo.jpeg')); ?>">
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }

        .card {
            width: 360px;
            padding: 32px 32px 28px;
            border: 1px solid #d5dbdb;
            border-radius: 4px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }

        .logo-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 16px;
        }

        .logo-wrap img {
            width: 76px;
            height: 76px;
            object-fit: contain;
        }

        .brand {
            text-align: center;
            font-weight: 700;
            font-size: 18px;
            letter-spacing: 0.01em;
            margin-bottom: 2px;
        }
        .brand .smart { color: #1e7d32; }
        .brand .solar { color: #ff9900; }

        .subtitle {
            text-align: center;
            font-size: 12px;
            color: #5f6b6d;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        hr.sep {
            border: none;
            border-top: 1px solid #eaeded;
            margin: 0 0 20px;
        }

        label {
            font-size: 13px;
            font-weight: 700;
            color: #16191f;
            display: block;
            margin: 0 0 5px;
        }

        input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #879596;
            border-radius: 3px;
            font-size: 14px;
            background: #fff;
            margin-bottom: 16px;
        }
        input:focus {
            outline: none;
            border-color: #ff9900;
            box-shadow: 0 0 0 3px rgba(255,153,0,0.25);
        }

        button {
            width: 100%;
            margin-top: 6px;
            padding: 10px;
            border: 1px solid #ec7211;
            border-radius: 3px;
            background: #ec7211;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }
        button:hover { background: #eb5f07; border-color: #eb5f07; }
        button:active { background: #d15305; }

        .alert {
            background: #fdf3f1;
            color: #d13212;
            border: 1px solid #f5b7a6;
            padding: 9px 12px;
            border-radius: 3px;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .hint {
            text-align: center;
            font-size: 12px;
            color: #5f6b6d;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo-wrap">
            <img src="<?php echo e(asset('images/logo.jpeg')); ?>" alt="Smart Solar Energy">
        </div>
        <div class="brand"><span class="smart">SMART SOLAR</span> <span class="solar">ENERGY</span></div>
        <div class="subtitle">Espace administrateur</div>
        <hr class="sep">

        <?php if($errors->any()): ?>
            <div class="alert"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.login.submit')); ?>">
            <?php echo csrf_field(); ?>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="admin@smartsolarenergyafrica.com">
            <label>Mot de passe</label>
            <input type="password" name="password" required placeholder="••••••••">
            <button type="submit">Se connecter</button>
        </form>
        <div class="hint">Réservé aux administrateurs Smart Solar Energy</div>
    </div>
</body>
</html>
<?php /**PATH D:\SMARTSOLAIRE\smart-backend\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>