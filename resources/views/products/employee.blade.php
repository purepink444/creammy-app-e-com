<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee in COMP....</title>
</head>
<body>
    <table class="table table-bordered">
        <thead>
        <tr class="bg-primary text-white">
        <th>ID</th>
        <th>Fullname</th>
        <th>Gender</th>
        <th>Email</th>
        <th>Tel</th>
        <th>Age</th>
        <th>Address</th>
        <th>Status</th>
        </tr>
        </thead>
        <tbody>
        @foreach($employees as $key => $emp)
        <tr>
        <td>{{ $key+1 }}</td>
        <td>{{ $emp->fullname }}</td>
        <td>{{ $emp->gender }}</td>
        <td>{{ $emp->email }}</td>
        <td>{{ $emp->tel }}</td>
        <td>{{ $emp->age }}</td>
        <td>{{ $emp->address }}</td>
        <td>{{ $emp->status }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>