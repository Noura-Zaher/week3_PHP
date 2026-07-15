<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="Handlepostform.php?id=5" method="post">
    name:<input type="text" name="name" id="">
    email:<input type="text" name="email" id="">
    password: <input type="password" name="password" id="">
    age:<input type="text" name="age" id="">
    <label for="">Gender</label>
    <label for="">Male</label>
    <input type="radio" name="gender" value="male" checked>

    <label for="">Gender</label>
    <label for="">Female</label>
    <input type="radio" name="gender" value="female" checked>
    <button type="submit" name="submit">Register</button>
</form>
</body>
</html>