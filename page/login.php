<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <link rel="stylesheet" href="/My-first-php/css/login.css">
</head>
<body>
    <div class="logincard">
        <h1>Login</h1>
        <form class="inputs" method="post" action="/My-first-php/services/auth.php">
            <input type="hidden" name="form_type" value="login" />
            <input name="nama" type="text" placeholder="Nama"/>
            <input name="password" type="password" placeholder="Password" />
            <button type="submit">Login</button>
            <div>
                <p>Didn't have an account?</p>
                <a href="/My-first-php/page/register.php">Create an account</a>
            </div>
        </form>
    </div>
</body>
</html>

