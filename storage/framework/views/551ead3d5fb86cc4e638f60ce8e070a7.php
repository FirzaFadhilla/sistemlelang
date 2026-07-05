<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
    <div class="container">
        <i style="--clr: #0e64ce;"></i>
        <i style="--clr: #ffffff;"></i>
        <i style="--clr: #b50e0e;"></i>

        <div class="login">
            <h2>Login Form</h2>

            
            <form method="POST" action="<?php echo e(route('backend.login')); ?>">
                <?php echo csrf_field(); ?> 

                <div class="input-box">
                    <input type="text" name="email" placeholder="Username" required autofocus>
                </div>

                <div class="input-box">
                    <input type="password" name="password" placeholder="Enter Password" id="password" required>
                </div>

                <div class="input-box">
                    <input type="submit" value="Sign In">
                </div>
            </form>
        </div>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\peternakan baru banget_2\resources\views/backend/v_login/login.blade.php ENDPATH**/ ?>