<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Kasir</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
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
    <h2 class="text-2xl font-semibold text-gray-800">Data Pelanggan</h2>
    @if(session('success'))
    <div class="bg-[#7EACB5] text-white px-4 py-2 rounded mb-4 shadow">
        {{ session('success') }}
    </div>
@endif




    <!-- Form Tambah Pelanggan -->
    <div class="bg-white p-8 rounded-xl shadow">
  <h3 class="text-lg font-semibold text-gray-800 mb-6">Tambah Pelanggan Baru</h3>

  <form action="{{ route('kasir.pelanggan.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @csrf

    <div class="col-span-1 md:col-span-2">
      <label for="nama_pelanggan" class="block text-sm font-medium text-gray-700 mb-1">Nama Pelanggan</label>
      <input type="text" name="nama_pelanggan" id="nama_pelanggan"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue"
             required>
    </div>

    <div>
      <label for="hp_pelanggan" class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
      <input type="text" name="hp_pelanggan" id="hp_pelanggan"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue"
             required>
    </div>

    <div>
      <label for="alamat_pelanggan" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
      <textarea name="alamat_pelanggan" id="alamat_pelanggan" rows="3"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-freshblue"
                required></textarea>
    </div>

    <div class="col-span-1 md:col-span-2">
      <button type="submit"
              class="w-full md:w-auto bg-freshblue text-white px-6 py-2 rounded-lg hover:bg-freshblue/80 transition">
        Simpan Pelanggan
      </button>
    </div>
  </form>
  </div>

    <!-- Tabel Data Pelanggan -->
  <div class="bg-white p-8 rounded-xl shadow">
  <h3 class="text-lg font-semibold text-gray-800 mb-6">Daftar Pelanggan</h3>

  <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-bordergray text-sm">
      <thead class="bg-freshblue text-white">
        <tr>
          <th class="px-4 py-3 text-left font-medium tracking-wide">No</th>
          <th class="px-4 py-3 text-left font-medium tracking-wide">Nama</th>
          <th class="px-4 py-3 text-left font-medium tracking-wide">No. HP</th>
          <th class="px-4 py-3 text-left font-medium tracking-wide">Alamat</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 text-gray-700">
        @forelse($pelanggans as $pelanggan)
        <tr class="hover:bg-gray-50 transition">
          <td class="px-4 py-3">{{ $loop->iteration }}</td>
          <td class="px-4 py-3">{{ $pelanggan->nama_pelanggan }}</td>
          <td class="px-4 py-3">{{ $pelanggan->hp_pelanggan }}</td>
          <td class="px-4 py-3">{{ $pelanggan->alamat_pelanggan }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="4" class="text-center px-4 py-6 text-gray-500">Belum ada pelanggan.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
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
</script>

</body>
</html>
