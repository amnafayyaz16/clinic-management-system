<!DOCTYPE html>

<html>
<head>
    <title>Patients</title>
</head>
<body>

```
<h1>Patients List</h1>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Phone</th>
    </tr>

    @foreach($patients as $patient)
    <tr>
        <td>{{ $patient->id }}</td>
        <td>{{ $patient->name }}</td>
        <td>{{ $patient->gender }}</td>
        <td>{{ $patient->phone }}</td>
    </tr>
    @endforeach

</table>
```

</body>
</html>
