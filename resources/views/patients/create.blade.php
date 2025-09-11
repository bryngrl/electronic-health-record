<!DOCTYPE html>
<html>
<head>
    <title>Create Patient</title>
</head>
<body>
    <h1>Register New Patient</h1>

    <form action="{{ route('patients.store') }}" method="POST">
        @csrf
        Name: <input type="text" name="name"><br>
        Age: <input type="number" name="age"><br>
        Sex: 
        <select name="sex">
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select><br>
        Address: <input type="text" name="address"><br>
        Birthplace: <input type="text" name="birthplace"><br>
        Religion: <input type="text" name="religion"><br>
        Ethnicity: <input type="text" name="ethnicity"><br>
        Chief Complaints: <textarea name="chief_complaints"></textarea><br>
        Admission Date: <input type="date" name="admission_date"><br>
        <button type="submit">Save</button>
    </form>
</body>
</html>
