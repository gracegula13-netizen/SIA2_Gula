<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>
    <h1>Students List</h1>

    @foreach($students as $student)
        <p>{{ $student->student_no }} - {{ $student->name }}</p>
    @endforeach

</body>
</html>