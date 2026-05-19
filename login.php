<!DOCTYPE html>
<html>
<head>

<title>Login Rekam Medis</title>

<link rel="stylesheet" href="assets/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="login-page">

    <div class="login-box">

        <h2>
            <i class="fa-solid fa-hospital"></i>
            LOGIN ADMIN
        </h2>

        <form action="proses_login.php"
        method="POST">

            <div class="input-group">

                <label>Username</label>

                <input type="text"
                name="username"
                placeholder="Masukkan username">

            </div>

            <div class="input-group">

                <label>Password</label>

                <input type="password"
                name="password"
                placeholder="Masukkan password">

            </div>

            <button type="submit">
                <i class="fa-solid fa-right-to-bracket"></i>
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>