
<!DOCTYPE html>
<html>
<head>
<title>System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">
<div style="width:250px;background:#111;color:white;padding:20px;min-height:100vh;">
<h4>🎓 System</h4>
<a href="/dashboard" class="text-white d-block">Dashboard</a>
<a href="/students" class="text-white d-block">Students</a>
<a href="/courses" class="text-white d-block">Courses</a>
<a href="/enrollments" class="text-white d-block">Enroll</a>
<a href="/schedule" class="text-white d-block">Schedule</a>
<a href="/report" class="text-white d-block">Report</a>
</div>

<div class="p-4 w-100">
@yield('content')
</div>
</div>

</body>
</html>
