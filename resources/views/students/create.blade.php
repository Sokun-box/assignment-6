<h1>Add Student</h1>

<form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="name" placeholder="Name">
    <br>

    <input type="number" name="age" placeholder="Age">
    <br>

    <select name="department_id">
        @foreach($departments as $department)
            <option value="{{ $department->id }}">
                {{ $department->name }}
            </option>
        @endforeach
    </select>
    <br>

    <input type="file" name="image">
    <br>

    <button type="submit">Save</button>
</form>