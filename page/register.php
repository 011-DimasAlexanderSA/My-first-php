<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up</title>
    <link rel="stylesheet" href="/My-first-php/css/register.css">
</head>
<body>
    <div class="regiscard">
        <h1>Register</h1>
        <form class="inputs" method="post" action="/My-first-php/services/auth.php">
            <input type="hidden" name="form_type" value="signup" />
            <input type="text" name="nama" placeholder="Nama"/>
            <input type="text" name="email" placeholder="Email"/>
            <input type="password" name="password" placeholder="Password"/>
            <button type="submit">Sign up</button>
            <div>
                <p>Already have an account?</p>
                <a href="/My-first-php/page/login.php">Log In</a>
            </div>
        </form>
    </div>
</body>
</html>