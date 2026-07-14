<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f6f3ee;
            font-family:'Poppins', sans-serif;
        }

        .login-wrap{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        /* 🔥 CARD DIPERBESAR */
        .login-card{
            width:100%;
            max-width:500px;
            border:none;
            border-radius:16px;
            box-shadow:0 8px 22px rgba(0,0,0,0.10);
            background:#fff;
            padding:40px;
        }

        h3{
            text-align:center;
            font-weight:700;
            color:#3f4a3c;
            margin-bottom:10px;
        }

        .subtitle{
            text-align:center;
            font-size:13px;
            color:#777;
            margin-bottom:25px;
        }

        label{
            font-size:13px;
            color:#3f4a3c;
            margin-bottom:6px;
        }

        .form-control{
            border-radius:10px;
            font-size:13px;
        }

        .form-control:focus{
            border-color:#3f4a3c !important;
            box-shadow:0 0 0 0.15rem rgba(63,74,60,0.25) !important;
        }

        .btn-login{
            width:100%;
            background:#3f4a3c;
            color:#f5f1e8;
            border-radius:10px;
            padding:12px;
            font-size:14px;
            border:none;
            transition:0.15s;
        }

        .btn-login:hover{
            transform:translateY(-2px);
            box-shadow:0 6px 14px rgba(0,0,0,0.12);
        }

        .btn-login:active{
            transform:scale(0.92);
        }

        .alert{
            font-size:13px;
        }
    </style>
</head>

<body>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success text-center m-3">
        <?= session()->getFlashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="login-wrap">

    <div class="login-card">

        <!-- 🔥 DIGANTI LEBIH NETRAL -->
        <h3>Semarang Food Explorer</h3>

        <div class="subtitle">
            Sign in to continue
        </div>

        <form action="/process-login" method="post">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn-login">
                Sign In
            </button>
        </form>

    </div>

</div>

</body>
</html>