<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1,0">
    <link rel="stylesheet" href=" {{ asset('css/style.css') }}"
    <title>Edit</title>
</head>
<body>
    <h1>Edit Student</h1>
    <form method="POST" action="/students">
        @csrf
        <label for="name">Name: </label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>
        <label for="email">Email: </label>
        <input type="text" id="email" name="email" placeholder="Enter your email" required>
        <label for="course">Course: </label>
        <input type="text id="course" name="course" placeholder="Enter course" required>
        <button type="submit" class="btn-primary">Update</button>
</body>
</html>