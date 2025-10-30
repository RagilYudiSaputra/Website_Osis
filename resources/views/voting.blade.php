<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Pemilihan Ketua & Wakil Ketua OSIS</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f3f8ff 0%, #ffffff 100%);
    }

    .card-radio {
      transition: all .3s ease;
      border: 2px solid transparent;
    }

    .card-radio:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 28px rgba(2,132,199,0.15);
    }

    .card-radio.selected {
      border-color: #0ea5e9;
      box-shadow: 0 16px 40px rgba(14,165,233,0.25);
      transform: translateY(-8px);
    }

    .checkmark {
      position: absolute;
      top: 12px;
      right: 12px;
      background: linear-gradient(90deg, #0ea5e9, #0284c7);
      border-radius: 50%;
      color: white;
      width: 44px;
      height: 44px;
      display: flex;
      align-items: center;
      justify-content: center;
      transform: scale(0);
      transition: all .25s ease;
      box-shadow: 0 8px 20px rgba(14,165,233,0.3);
    }

    .card-radio.selected .checkmark {
      transform: scale(1);
    }

    .modal-backdrop {
      background: rgba(15, 23, 42, 0.6);
    }

    .modal-content {
      animation: fadeUp .25s ease;
    }

    @keyframes fadeUp {
      from { transform: translateY(20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
  </style>
</head>

<body class="text-slate-800">

<main class="min-h-screen py-10 px-6 flex justify-center">
  <div class="max-w-5xl w-full">
    <!-- Header -->
    <div class="text-center mb-10">
      <h1 class="text-3xl md:text-4xl font-extrabold text-sky-600 tracking-tight">🗳️ PEMILIHAN KETUA & WAKIL KETUA OSIS</h1>
      <p class="text-slate-500 mt-3 text-sm md:text-base max-w-2xl mx-auto leading-relaxed">
        Tahun Ajaran 2025 / 2026 — SMA N 1 Bantarbolang <br>
        Pilihlah pasangan calon yang menurutmu terbaik dan memiliki visi yang membawa perubahan positif.
      </p>
    </div>

    <!-- Form Kandidat -->
    <form id="voteForm" class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Kandidat 1 -->
      <label class="card-radio relative bg-white rounded-3xl overflow-hidden shadow-md cursor-pointer" data-id="1">
        <input type="radio" name="candidate_id" value="1" hidden>

        <div class="checkmark">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 6L9 17l-5-5"/>
          </svg>
        </div>

        <div class="h-80 overflow-hidden bg-slate-100">
          <img src="{{ asset('images/paslon1.png') }}" class="w-full h-full object-cover object-top" alt="Paslon 1">
        </div>

        <div class="p-6">
          <div class="inline-flex items-center justify-center w-12 h-12 bg-sky-600 text-white font-bold rounded-xl shadow">1</div>
          <h2 class="mt-4 text-lg font-semibold text-slate-800">Asep Rahman</h2>
          <p class="text-sm text-slate-500">Wakil: Mela Sari</p>

          <button type="button"
                  class="mt-4 px-4 py-2 w-full bg-white border border-slate-200 text-slate-700 rounded-lg text-sm hover:bg-slate-50 transition btn-vision">
            📖 Lihat Visi & Misi
          </button>
        </div>
      </label>

      <!-- Kandidat 2 -->
      <label class="card-radio relative bg-white rounded-3xl overflow-hidden shadow-md cursor-pointer" data-id="2">
        <input type="radio" name="candidate_id" value="2" hidden>

        <div class="checkmark">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 6L9 17l-5-5"/>
          </svg>
        </div>

        <div class="h-80 overflow-hidden bg-slate-100">
          <img src="{{ asset('images/paslon2.png') }}" class="w-full h-full object-cover object-top" alt="Paslon 2">
        </div>

        <div class="p-6">
          <div class="inline-flex items-center justify-center w-12 h-12 bg-sky-600 text-white font-bold rounded-xl shadow">2</div>
          <h2 class="mt-4 text-lg font-semibold text-slate-800">Caca Sintia</h2>
          <p class="text-sm text-slate-500">Wakil: Rina Dewi</p>

          <button type="button"
                  class="mt-4 px-4 py-2 w-full bg-white border border-slate-200 text-slate-700 rounded-lg text-sm hover:bg-slate-50 transition btn-vision">
            📖 Lihat Visi & Misi
          </button>
        </div>
      </label>
    </form>

    <!-- Tombol Aksi -->
    <div class="mt-10 flex flex-col md:flex-row items-center justify-center gap-4">
      <a href="{{ route('pemilu') }}"
         class="px-5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium transition">
        Kembali ke Pemilu
      </a>

      <button id="confirmBtn" disabled
              class="px-6 py-2.5 rounded-xl bg-sky-600 text-white font-semibold hover:bg-sky-700 disabled:opacity-50 disabled:cursor-not-allowed text-sm shadow-md transition">
        Konfirmasi Pilihan
      </button>
    </div>
  </div>
</main>

<!-- Modal Konfirmasi -->
<div id="confirmModal" class="fixed inset-0 hidden items-center justify-center z-50">
  <div class="modal-backdrop absolute inset-0"></div>
  <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 z-50 modal-content">
    <h3 class="text-lg font-semibold text-slate-800">Konfirmasi Pilihan</h3>
    <p class="mt-2 text-slate-600 text-sm" id="confirmText">Apakah kamu yakin dengan pilihanmu?</p>
    <div class="mt-6 flex justify-end gap-3">
      <button id="cancelConfirm" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-sm">Batal</button>
      <button id="submitConfirm" class="px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 text-sm font-semibold">Ya, Konfirmasi</button>
    </div>
  </div>
</div>

<!-- Modal Visi & Misi -->
<div id="visiModal" class="fixed inset-0 hidden items-center justify-center z-50">
  <div class="modal-backdrop absolute inset-0"></div>
  <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6 z-50 modal-content">
    <h3 id="visiTitle" class="text-lg font-semibold text-slate-800 mb-3">Visi & Misi</h3>
    <div id="visiContent" class="text-slate-600 text-sm leading-relaxed space-y-2"></div>
    <div class="mt-6 text-right">
      <button id="closeVisi" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-sm">Tutup</button>
    </div>
  </div>
</div>

<script>
  const cards = document.querySelectorAll('.card-radio');
  const confirmBtn = document.getElementById('confirmBtn');
  const confirmModal = document.getElementById('confirmModal');
  const cancelConfirm = document.getElementById('cancelConfirm');
  const submitConfirm = document.getElementById('submitConfirm');
  const confirmText = document.getElementById('confirmText');
  const visiModal = document.getElementById('visiModal');
  const visiTitle = document.getElementById('visiTitle');
  const visiContent = document.getElementById('visiContent');
  const closeVisi = document.getElementById('closeVisi');

  const visiData = {
    1: {
      title: "Asep Rahman & Mela Sari",
      content: `
        <strong>Visi:</strong> Membangun OSIS yang aktif, kreatif, dan peduli lingkungan.<br>
        <strong>Misi:</strong>
        <ul class="list-disc list-inside mt-1">
          <li>Mengembangkan kegiatan sosial dan kepedulian sesama.</li>
          <li>Mendorong jiwa kepemimpinan di kalangan siswa.</li>
          <li>Menciptakan lingkungan sekolah yang bersih dan hijau.</li>
        </ul>`
    },
    2: {
      title: "Caca Sintia & Rina Dewi",
      content: `
        <strong>Visi:</strong> Menjadikan OSIS sebagai wadah aspirasi dan kreativitas siswa.<br>
        <strong>Misi:</strong>
        <ul class="list-disc list-inside mt-1">
          <li>Mendukung kegiatan inovatif dan kompetitif.</li>
          <li>Meningkatkan kedisiplinan dan prestasi belajar.</li>
          <li>Membangun solidaritas serta kebersamaan antar siswa.</li>
        </ul>`
    }
  };

  let selected = null;

  cards.forEach(card => {
    const radio = card.querySelector('input[type="radio"]');
    const visionBtn = card.querySelector('.btn-vision');

    card.addEventListener('click', e => {
      if (e.target === visionBtn) return;
      cards.forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      radio.checked = true;
      selected = card.dataset.id;
      confirmBtn.disabled = false;
    });

    visionBtn.addEventListener('click', e => {
      e.stopPropagation();
      const id = card.dataset.id;
      visiTitle.textContent = visiData[id].title;
      visiContent.innerHTML = visiData[id].content;
      visiModal.classList.remove('hidden');
    });
  });

  confirmBtn.addEventListener('click', () => {
    if (!selected) return;
    confirmText.textContent = `Apakah kamu yakin memilih pasangan calon nomor ${selected}?`;
    confirmModal.classList.remove('hidden');
  });

  cancelConfirm.addEventListener('click', () => confirmModal.classList.add('hidden'));
  closeVisi.addEventListener('click', () => visiModal.classList.add('hidden'));

  submitConfirm.addEventListener('click', () => {
    confirmModal.classList.add('hidden');
    alert(`Pilihanmu untuk calon nomor ${selected} berhasil disimpan (simulasi).`);
  });
</script>

</body>
</html>
