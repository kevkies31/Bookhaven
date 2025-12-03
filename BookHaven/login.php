<?php
session_start();
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>BookHaven — Sign In</title>

    <link rel="stylesheet" href="style.css">

    <style>
    :root{
        --cream:#fff9ef;
        --muted:#f4f1ea;
        --accent:#2b7a0b;
        --card:#fff;
        --shadow: 0 14px 30px rgba(15,20,25,0.12);
        --radius:8px;
        font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        color:#222;
    }

    html,body{height:100%}
    body{
        margin:0;
        background: linear-gradient(180deg, #fff 0%, #fff 55%, #fbf6ec 55%);
        display:flex;
        align-items:center;
        justify-content:center;
        padding:48px;
        box-sizing:border-box;
    }

    .hero {
        width:100%;
        max-width:1100px;
        background: linear-gradient(180deg, var(--cream) 0%, #fff 40%);
        border-radius:12px;
        padding:44px;
        box-shadow:var(--shadow);
        box-sizing:border-box;
    }

    .hero .title {
        text-align:center;
        letter-spacing:10px;
        font-weight:700;
        font-size:36px;
        margin:6px 0 4px;
    }

    .hero .subtitle {
        text-align:center;
        color:#6c6a66;
        margin-top:6px;
        font-size:14px;
    }

    .card-wrap{
        display:flex;
        margin-top:32px;
        align-items:stretch;
        gap:28px;
        justify-content:center;
    }

    .left-illus{
        background:linear-gradient(180deg,#efe6d5, #f8efe0);
        padding:28px;
        border-radius:6px;
        width:420px;
        box-shadow: 0 8px 20px rgba(15,20,25,0.06);
        display:flex;
        align-items:center;
        justify-content:center;
        flex-direction:column;
    }

    .left-illus h3{
        margin:0 0 18px 0;
        font-size:20px;
        color:#264b6b;
        letter-spacing:1.2px;
    }

    .illus-img{
        width:260px;
        height:320px;
        background: url('assets/book-illustration.png') center/contain no-repeat;
        border-radius:6px;
    }

    .illus-placeholder{
        width:260px;
        height:320px;
        background:linear-gradient(135deg,#f7f1e6,#efe6d5);
        border-radius:6px;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#a07b59;
        font-weight:700;
        letter-spacing:2px;
    }

    .signin-card{
        width:360px;
        background:var(--card);
        border-radius:var(--radius);
        box-shadow: 0 10px 30px rgba(10,10,12,0.12);
        padding:22px;
        display:flex;
        flex-direction:column;
        justify-content:center;
    }

    .signin-card h4{
        margin:0 0 10px;
        font-size:18px;
        color:#333;
    }

    .signin-card p.small{
        margin:0 0 14px;
        color:#777;
        font-size:13px;
    }

    .form-group{margin-bottom:12px; display:flex; flex-direction:column; gap:6px;}
    .form-group label{font-size:13px; color:#555;}
    .form-group input{
        padding:10px 12px;
        border-radius:6px;
        border:1px solid #e2e2e2;
        font-size:14px;
        outline:none;
    }
    .form-group input:focus{box-shadow:0 0 0 4px rgba(43,122,11,0.06); border-color:#b8e1a9;}

    .btn{
        display:inline-block;
        background:var(--accent);
        color:#fff;
        border:0;
        padding:10px 14px;
        border-radius:6px;
        font-weight:600;
        cursor:pointer;
        width:100%;
        margin-top:8px;
        box-shadow: 0 6px 18px rgba(43,122,11,0.16);
    }

    .meta-row{
        display:flex;
        justify-content:space-between;
        margin-top:10px;
        font-size:13px;
        color:#666;
    }

    .meta-row a{color:#2669a6; text-decoration:none}
    .meta-row a:hover{text-decoration:underline}

    @media (max-width:920px){
        .card-wrap{flex-direction:column;align-items:center;padding:8px}
        .left-illus, .signin-card { width:100%; max-width:580px; }
        .title{font-size:30px; letter-spacing:7px}
    }

    </style>
</head>
<body>
    <main class="hero" aria-labelledby="welcome-heading">
        <header>
            <h1 id="welcome-heading" class="title">WELCOME TO BOOKHAVEN!</h1>
            <div class="subtitle">Thousands of stories waiting for you — sign in to continue reading</div>
        </header>

        <div class="card-wrap" role="region" aria-label="Sign in panel">
            <div class="left-illus" aria-hidden="true">
                <h3>BOOK HAVEN</h3>
                <div class="illus-img" role="img" aria-label="Decorative book illustration"></div>
            </div>

            <aside class="signin-card" aria-label="Sign in form">
                <h4>Sign in to continue</h4>
                <p class="small">Use your username or email to access your BookHaven library.</p>

                <form action="process_login.php" method="POST" autocomplete="on" novalidate>
                    <div class="form-group">
                        <label for="username">Username or email</label>
                        <input id="username" name="username" type="text" required placeholder="Enter your username or email">
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" required placeholder="Enter your password">
                    </div>

                    <button class="btn" type="submit">Sign In</button>

                    <div class="meta-row">
                        <small>Don't have an account? <a href="signup.php">Sign up</a></small>
                        <small><a href="forgot.php">Forgot password?</a></small>
                    </div>
                </form>
            </aside>
        </div>
    </main>
</body>
</html>