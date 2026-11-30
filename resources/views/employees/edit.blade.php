<h1>Edit Employee</h1>
<form action=" {{ route('employees.update', $employee) }}" method="POST">
	@csrf
	@method('PUT')
	<input type="text" name="name" placeholder="Name" value="{{ old('name',$employee->name) }}">
	
		<input type="email" name="email" placeholder="Email"  value="{{ old('name',$employee->email) }}">
	

	<input type="text" name="phone" placeholder="Phone"  value="{{ old('name',$employee->phone) }}">

	
	<input type="number" name="salary" placeholder="Salary"  value="{{ old('name',$employee->salary) }}">
   

	<button type="submit"> Update </button>

</form>	

