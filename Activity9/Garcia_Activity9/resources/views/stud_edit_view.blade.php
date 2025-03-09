<html>
<head>
    <title>View Student Records</title>
</head>
<body>
    <table border="1">
        <tr>
            <td>ID</td>
            <td>Name</td>
            <td>Actions</td>
        </tr>
        @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>
                <a href="{{ url('edit/' . $user->id) }}">Edit</a> | 
                <a href="{{ url('delete/' . $user->id) }}">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
