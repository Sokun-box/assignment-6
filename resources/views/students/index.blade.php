<h1>Students List</h1>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Department</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->name }}</td>
        <td>{{ $student->age }}</td>
        <td>{{ $student->department->name }}</td>
    </tr>
    @endforeach
</table>