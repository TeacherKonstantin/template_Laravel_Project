<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>new Student</title>
</head>
<body>
<form action="students" method="post">
    @csrf
    <input type="text" placeholder="ФИО студента" value="test Student" name="name">
    <input type="text"  placeholder="Группа" value="KB-24" name="group">
    <input type="email"  placeholder="email" value="test@gmail" name="email">
    <input type="number"  placeholder="Возраст" value="16" name="age">
    <input type="text"  placeholder="Специальность" value="Cyber Secure" name="specialty">
    <input type="number"  placeholder="Средний балл" value="4" name="gpa">
    <hr>
    <button type="submit">Отправить на валидацию!</button>
</form>
</body>
</html>
