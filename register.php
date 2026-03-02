<?php
include 'server.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register</title>
        <!-- Tailwind + Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            .card-dark{background:linear-gradient(180deg,#0b1220,#0f172a);border:1px solid rgba(255,255,255,0.04);color:#e6eef8}
            .input-dark{background:transparent;border:1px solid rgba(255,255,255,0.06);color:inherit}
        </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-700">
    <div class="max-w-md w-full p-6">
        <div class="card card-dark rounded-xl shadow-lg p-6">
            <div class="text-center mb-4">
                <h1 class="h4 font-weight-bold">Create an account</h1>
                <p class="text-muted">Register to start managing users</p>
            </div>

            <form action="server.php" method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control input-dark" placeholder="Choose a username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control input-dark" placeholder="Your full name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" id="reg-password" name="password" class="form-control input-dark" placeholder="Create a password" required>
                        <button type="button" class="btn btn-outline-secondary" id="toggleRegPass">Show</button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <input type="submit" name="Submit" class="btn btn-primary px-4" value="Create">
                    </div>
                    <div>
                        <a href="login.php" class="btn btn-outline-light">Back to login</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('toggleRegPass').addEventListener('click', function(){
            var p = document.getElementById('reg-password');
            if(p.type === 'password'){ p.type = 'text'; this.textContent='Hide'; }
            else { p.type = 'password'; this.textContent='Show'; }
        });
    </script>
</body>
</html>