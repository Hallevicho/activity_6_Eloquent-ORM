<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h1>Add New Student</h1>
    <a href="{{ route('students.index') }}">Back to List</a>

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <p>
            <label>Firstname:</label>
            <input type="text" name="firstname" value="{{ old('firstname') }}">
        </p>
        <p>
            <label>Lastname:</label>
            <input type="text" name="lastname" value="{{ old('lastname') }}">
        </p>
        <p>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </p>
        <p>
            <label>Username:</label>
            <input type="text" name="username" value="{{ old('username') }}">
        </p>
        <button type="submit">Save</button>
    </form>
</body>
</html>