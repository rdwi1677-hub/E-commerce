<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tombol Login/Register Dasar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    
    <h3>Welcome</h3>
    
    <a href="{{ route('login') }}" class="btn btn-primary me-2">
        Login
    </a>

    <a href="{{ route('register') }}" class="btn btn-success">
        Register 
    </a>
    
</div>
</body>
</html>