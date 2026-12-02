<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perizinan Siswa | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
    <div class="flex min-h-screen flex-col md:flex-row">
        @include('layouts.admin.sidebar')
        <main class="min-w-0 flex-1 p-5 md:p-8">
            @include('admin.perizinan._list')
        </main>
    </div>
</body>
</html>
