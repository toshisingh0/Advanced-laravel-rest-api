<h1>Add Employee</h1>
<form action=" {{ route('employees.store') }}" method="POST">
	@csrf
	<input type="text" name="name" placeholder="Name" value="{{ old('name') }}">
	@error('name')
	  <p>{{ $message }}</p>
	@enderror
		<input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
		@error('email')
	  <p>{{ $message }}</p>
	@enderror

	<input type="text" name="phone" placeholder="Phone" value="{{ old('phone') }}">

	@error('phone')
	  <p>{{ $message }}</p>
	@enderror
	<input type="number" name="salary" placeholder="Salary" value="{{ old('salary') }}">
     @error('salary')
	  <p>{{ $message }}</p>
	@enderror

	<button type="submit"> save </button>

</form>	

