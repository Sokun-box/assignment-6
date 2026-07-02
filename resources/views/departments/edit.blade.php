<h1>Edit Department</h1>

<form action="{{ route('departments.update', $department->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Department Name:</label>

    <input
        type="text"
        name="name"
        value="{{ $department->name }}"
    >

    <button type="submit">Update</button>
</form>