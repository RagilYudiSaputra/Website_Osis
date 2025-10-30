<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informasi Pemilu OSIS</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #f0f5ff, #ffffff);
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center py-10 px-5">

  <!-- Container -->
  <div class="w-full max-w-3xl bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-100">

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-blue-500 py-8 text-center text-white px-6">
      <h1 class="text-3xl font-bold tracking-tight mb-2">Informasi Pemilu</h1>
      <p class="text-blue-100 text-sm md:text-base max-w-2xl mx-auto leading-relaxed">
        Pemilihan Ketua dan Wakil Ketua OSIS SMA N 1 Bantarbolang dilaksanakan sebagai bentuk pembelajaran demokrasi di lingkungan sekolah.<br>
        Gunakan hak suaramu dengan bijak untuk memilih pemimpin yang berintegritas dan bertanggung jawab.
      </p>
    </div>

    <!-- Content -->
    <div class="p-8 bg-gradient-to-br from-white to-blue-50/20">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="bg-white border border-blue-100 p-5 rounded-xl shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-300">
          <div class="text-4xl mb-2">📅</div>
          <h3 class="font-semibold text-blue-700 text-base mb-1">Tanggal Pemilihan</h3>
          <p class="text-gray-600 text-sm">20 Oktober 2025</p>
        </div>

        <div class="bg-white border border-blue-100 p-5 rounded-xl shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-300">
          <div class="text-4xl mb-2">🕒</div>
          <h3 class="font-semibold text-blue-700 text-base mb-1">Waktu Pelaksanaan</h3>
          <p class="text-gray-600 text-sm">08.00 - 12.00 WIB</p>
        </div>

        <div class="bg-white border border-blue-100 p-5 rounded-xl shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-300">
          <div class="text-4xl mb-2">📍</div>
          <h3 class="font-semibold text-blue-700 text-base mb-1">Tempat</h3>
          <p class="text-gray-600 text-sm">Aula SMA N 1 Bantarbolang</p>
        </div>

        <div class="bg-white border border-blue-100 p-5 rounded-xl shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-300">
          <div class="text-4xl mb-2">🧑‍🎓</div>
          <h3 class="font-semibold text-blue-700 text-base mb-1">Peserta</h3>
          <p class="text-gray-600 text-sm">Seluruh siswa aktif</p>
        </div>

      </div>

      <!-- Button -->
      <div class="text-center pt-8">
        <a href="{{ route('pemilu') }}">
          <button class="px-7 py-2.5 bg-blue-700 text-white text-sm font-semibold rounded-lg shadow hover:bg-blue-800 hover:scale-105 transition-all duration-300">
            Kembali ke Halaman Pemilu
          </button>
        </a>
      </div>
    </div>
  </div>

</body>
</html>
