<h1>Edit Student</h1>

<form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $student->name }}">
    <br>

    <input type="number" name="age" value="{{ $student->age }}">
    <br>

    <select name="department_id">
        @foreach($departments as $department)
            <option value="{{ $department->id }}"
                {{ $student->department_id == $department->id ? 'selected' : '' }}>
                {{ $department->name }}
            </option>
        @endforeach
    </select>
    <br>

    <button type="submit">Update</button>
</form>