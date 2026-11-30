<h1>Employees</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<a href="{{ route('employees.create') }}">
    Add Employee
</a>

<table border="1px solid" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Salary</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->phone }}</td>
                <td>{{ $employee->salary }}</td>

             <td>
                 <a href="{{ route('employees.edit', $employee) }}">
                    Edit Employee
                </a>
                
                    <form
                        action="{{ route('employees.destroy', $employee) }}"
                        method="POST"
                        style="display:inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Delete
                        </button>
                    </form>

             </td>
            </tr>
        @endforeach
    </tbody>
</table>