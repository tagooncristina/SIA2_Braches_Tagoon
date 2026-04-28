<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>
    @if($students->isEmpty())
        <p>No students found.</p>
    @else
        <ul>
           @foreach($students as $student)
    <p>
        {{ $student->student_no }} - {{ $student->first_name }} {{ $student->last_name }}
    </p>
            @endforeach
        </ul>
    @endif
</body>
</html>
