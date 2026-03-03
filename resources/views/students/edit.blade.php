<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    <a href="{{ route('students.index') }}">Back to List</a>

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
        <p>
            <label>Firstname:</label>
            <input type="text" name="firstname" value="{{ old('firstname', $student->firstname) }}">
        </p>
        <p>
            <label>Lastname:</label>
            <input type="text" name="lastname" value="{{ old('lastname', $student->lastname) }}">
        </p>
        <p>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email', $student->email) }}">
        </p>
        <p>
            <label>Username:</label>
            <input type="text" name="username" value="{{ old('username', $student->username) }}">
        </p>
        <button type="submit">Update</button>
    </form>
</body>
</html>