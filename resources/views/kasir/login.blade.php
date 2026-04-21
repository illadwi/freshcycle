<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Kasir - FreshCycle</title>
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
    <form method="POST" action="{{ url('/kasir/login') }}" class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        @csrf

        <p class="text-center text-2xl font-semibold text-gray-800 mb-1">Sign in<br>
            <a href="/kasir/register" class="text-center text-sm text-freshblue mb-6 hover:underline">or sign up for an account</a>
        </p>

        @if($errors->any())
            <div class="mb-4 text-sm text-red-600 text-center">{{ $errors->first() }}</div>
        @endif

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email address<span class="text-red-500">*</span></label>
            <input type="email" name="email" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-1 focus:ring-freshblue" required />
        </div>

        <div class="mb-4 relative">
            <label class="block text-sm font-medium mb-1">Password<span class="text-red-500">*</span></label>
            <input type="password" id="password" name="password"
                   class="w-full border px-3 py-2 rounded pr-10 focus:outline-none focus:ring-1 focus:ring-freshblue" required />
            <button type="button" onclick="togglePassword()" class="absolute top-8 right-3">
                <svg id="icon-show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg id="icon-hide" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 hidden" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 013.292-4.419M9.88 9.88a3 3 0 104.24 4.24" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 3l18 18" />
                </svg>
            </button>
        </div>

        <div class="mb-6">
            <label class="inline-flex items-center text-sm">
                <input type="checkbox" name="remember" class="mr-2">
                Remember me
            </label>
        </div>

        <button type="submit"
                class="bg-freshblue w-full text-white py-2 rounded hover:opacity-90 transition">
            Sign in
        </button>
    </form>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const iconShow = document.getElementById('icon-show');
            const iconHide = document.getElementById('icon-hide');

            if (input.type === 'password') {
                input.type = 'text';
                iconShow.classList.add('hidden');
                iconHide.classList.remove('hidden');
            } else {
                input.type = 'password';
                iconShow.classList.remove('hidden');
                iconHide.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
