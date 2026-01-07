<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login & Register</title>
    </head>
    <body>
        <h1>Testing...</h1>
        <!-- The register form -->
        <form action="/register" method="POST">
            @csrf <!-- For security (?) -->
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" placeholder="Username">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" placeholder="Email@example.com">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password">
            <button>Register</button>
        </form>
    </body>
</html>
