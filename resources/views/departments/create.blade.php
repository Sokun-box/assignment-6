<h1>Create Department</h1>

<form action="{{ route('departments.store') }}" method="POST">
    @csrf

    <label>Department Name:</label>
    <input type="text" name="name">

    <button type="submit">Save</button>
</form>