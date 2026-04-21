<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Kasir - FreshCycle</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            freshblue: '#7EACB5',
            sidebar: '#FFFFFF',
            lightgray: '#F9FAFB',
            softtext: '#6B7280',
            bordergray: '#E5E7EB'
          }
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="bg-lightgray flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-sidebar text-gray-800 border-r border-bordergray flex flex-col justify-between px-6 py-8">
    <div>
      <h1 class="text-2xl font-bold mb-10 text-freshblue">FreshCycle</h1>
      <nav class="space-y-2 text-sm font-medium">
        <a href="/kasir/dashboard" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-freshblue hover:text-white {{ request()->is('kasir/dashboard') ? 'bg-freshblue text-white' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M3 6h18M3 18h18"/>
          </svg>
          Dashboard
        </a>
        <a href="/kasir/transaksi" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-freshblue hover:text-white {{ request()->is('kasir/transaksi') ? 'bg-freshblue text-white' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
          </svg>
          Transaksi
        </a>
        <a href="/kasir/pelanggan" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-freshblue hover:text-white {{ request()->is('kasir/pelanggan') ? 'bg-freshblue text-white' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 12c2.761 0 5-2.239 5-5s-2.239-5-5-5-5 2.239-5 5 2.239 5 5 5zm0 2c-3.866 0-7 3.134-7 7h2c0-2.761 2.239-5 5-5s5 2.239 5 5h2c0-3.866-3.134-7-7-7z"/>
          </svg>
          Pelanggan
        </a>
        <a href="/kasir/layanan" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-freshblue hover:text-white {{ request()->is('kasir/layanan') ? 'bg-freshblue text-white' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 6h18M3 14h18M3 18h18" />
          </svg>
          Layanan
        </a>
      </nav>
    </div>
    <button onclick="logoutConfirm()" class="text-sm text-red-600 hover:text-red-800 mt-8">Logout</button>
    <form id="logoutForm" method="POST" action="{{ url('/logout') }}" style="display: none;">
      @csrf
    </form>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-10 space-y-8">
    <!-- Header Box -->
    <div class="bg-white p-6 rounded-xl shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center">
      <div>
        <h2 class="text-xl font-semibold text-gray-800">Selamat datang, Kasir FreshCycle</h2>
        <p class="text-softtext text-sm mt-1">Pantau ringkasan transaksi dan data pelanggan harian.</p>
      </div>
      <div class="mt-4 md:mt-0 text-sm text-gray-500">
        Hari ini: <span id="today" class="font-medium"></span>
      </div>
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="bg-white rounded-xl shadow-md p-5">
        <div class="text-softtext text-sm font-medium mb-2">Total Transaksi</div>
        <div class="text-3xl font-bold text-gray-800">{{ $totalTransaksi ?? 0 }}</div>
        <a href="/kasir/transaksi" class="text-sm text-cardblue hover:underline mt-2 inline-block">Lihat Transaksi</a>
      </div>

      <div class="bg-white rounded-xl shadow-md p-5">
        <div class="text-softtext text-sm font-medium mb-2">Total Pelanggan</div>
        <div class="text-3xl font-bold text-gray-800">{{ $totalPelanggan ?? 0 }}</div>
        <a href="/kasir/pelanggan" class="text-sm text-cardblue hover:underline mt-2 inline-block">Lihat Pelanggan</a>
      </div>

      <div class="bg-white rounded-xl shadow-md p-5">
        <div class="text-softtext text-sm font-medium mb-2">Jumlah Layanan</div>
        <div class="text-3xl font-bold text-gray-800">{{ $jumlahLayanan ?? 0 }}</div>
        <a href="/kasir/layanan" class="text-sm text-cardblue hover:underline mt-2 inline-block">Lihat Layanan</a>
      </div>
    </div>
  </main>

  <script>
    function logoutConfirm() {
    Swal.fire({
      title: 'Konfirmasi Logout',
      text: 'Apakah Anda yakin ingin logout?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#7EACB5',     // warna freshblue
      cancelButtonColor: '#6B7280',      // soft gray
      confirmButtonText: 'Ya',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('logoutForm').submit();
      }
    });
  }

    document.addEventListener('DOMContentLoaded', () => {
      const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
      const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
      const now = new Date();
      const dayName = days[now.getDay()];
      const date = now.getDate();
      const monthName = months[now.getMonth()];
      const year = now.getFullYear();
      document.getElementById('today').textContent = `${dayName}, ${date} ${monthName} ${year}`;
    });
  </script>
</body>
</html>
