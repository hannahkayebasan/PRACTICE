<!DOCTYPE html>
<html lang=""en'>
<head>
    <meta charset= "UTF-8">
    <meta name= "viewport" content="width=device-width, initial-scale=1,0">
    <link rel="stylesheet" href=" {{ asset('css/style.css') }}"
    <title>Dashboard</title>
</head>
<body>
     <h1>Create Student</h1>
    <form method="POST" action="/students">
        @csrf
        <label for="name">Name: </label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>
        <label for="email">Email: </label>
        <input type="text" id="email" name="email" placeholder="Enter your email" required>
        <label for="course">Course: </label>
        <input type="text id="course" name="course" placeholder="Enter course" required>
        <button type="submit" class="btn-primary">Submit</button>
    </form>

    <h2>Student List</h2>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->course }}</td>
            <td>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-primary">Edit</a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    <br>
    <a href="{{ route('students.export') }}" >Download CSV</a>
</body>
</html>