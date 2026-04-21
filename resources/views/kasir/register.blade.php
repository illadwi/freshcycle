<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register Kasir - FreshCycle</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        freshblue: '#7EACB5',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <form method="POST" action="{{ url('/kasir/register') }}" class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        @csrf

        
        <p class="text-center text-2xl font-semibold text-gray-800 mb-1">Sign up<br>
            <a href="/kasir/login" class="text-center text-sm text-freshblue mb-6 hover:underline">or sign in to your account</a>
        </p>

        @if($errors->any())
            <div class="mb-4 text-sm text-red-600 text-center">{{ $errors->first() }}</div>
        @endif

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Name<span class="text-red-500">*</span></label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-1 focus:ring-freshblue" required />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email address<span class="text-red-500">*</span></label>
            <input type="email" name="email" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-1 focus:ring-freshblue" required />
        </div>

        <div class="mb-4 relative">
            <label class="block text-sm font-medium mb-1">Password<span class="text-red-500">*</span></label>
            <input type="password" id="password" name="password"
                   class="w-full border px-3 py-2 rounded pr-10 focus:outline-none focus:ring-1 focus:ring-freshblue" required />
        </div>

        <div class="mb-6 relative">
            <label class="block text-sm font-medium mb-1">Confirm password<span class="text-red-500">*</span></label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="w-full border px-3 py-2 rounded pr-10 focus:outline-none focus:ring-1 focus:ring-freshblue" required />
        </div>

        <button type="submit"
                class="bg-freshblue w-full text-white py-2 rounded hover:opacity-90 transition">
            Sign up
        </button>
    </form>
</body>
</html>
