<h3>Create User</h3>
<form action="/admin/users" method="POST">
    @csrf
    <input type="text" name="employee_id" placeholder="Employee ID (e.g. EMP5001)"><br><br>
    <input type="text" name="full_name" placeholder="Full Name"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <select name="role_id">
        <option value="1">Requester</option>
        <option value="2">Manager</option>
        <option value="3">Translator</option>
        <option value="4">Admin</option>
    </select><br><br>
    <button type="submit">Create User</button>
</form>

<hr>

<h3>Delete User</h3>
<form action="/admin/users/EMP5001" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Delete EMP5001</button>
</form>