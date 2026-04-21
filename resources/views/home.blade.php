<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FreshCycle</title>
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
<body class="bg-white text-gray-800">
    <!-- Header -->
    <header class="bg-white shadow-sm fixed w-full top-0 z-10">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-freshblue">
                FreshCycle
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <main class="bg-[#f3f7fa] min-h-screen flex items-center pt-32 pb-16">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-12">
            <!-- Text -->
            <div class="max-w-xl text-center md:text-left">
                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                    Selamat Datang <br />
                    <span class="text-freshblue">di FreshCycle</span>
                </h1>
                <p class="mt-4 text-gray-600 text-sm">
                    Solusi laundry cepat, bersih, dan terpercaya untuk Anda.
                </p>

                <!-- Form Dropdown Role -->
                <form action="{{ url('/pilih-role') }}" method="GET" class="mt-8 flex flex-col sm:flex-row items-center gap-4 md:justify-start justify-center">
                    <select name="role" required class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-freshblue">
                        <option value="">Pilih Peran</option>
                        <option value="admin">Admin</option>
                        <option value="kasir">Kasir</option>
                    </select>
                    <button type="submit" class="bg-freshblue text-white px-5 py-2 rounded-md text-sm hover:opacity-90 transition">
                        Lanjutkan
                    </button>
                </form>
            </div>

            <!-- Image -->
            <div>
                <img src="{{ asset('images/logo-freshcycle.jpg') }}"
                     alt="Logo FreshCycle"
                     class="w-[300px] h-[250px] object-contain rounded-md shadow-md" />
            </div>
        </div>
    </main>
</body>
</html>
