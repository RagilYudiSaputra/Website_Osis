<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>OSIS SMA N 1 BANTARBOLANG</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Poppins', sans-serif; }
    h1,h2,h3,.font-title { font-family: 'Montserrat', sans-serif; }

    .menu-link { position: relative; transition: color .18s ease, transform .18s cubic-bezier(.2,.9,.3,1); }
    .menu-link::after { content: ""; position: absolute; left: 0; bottom: -8px; height: 4px; width: 0%; background: #fcca1b; border-radius: 3px; transition: width .26s cubic-bezier(.2,.9,.3,1); box-shadow: 0 6px 18px rgba(252,202,59,0.12); }
    .menu-link:hover::after, .menu-link.active::after { width: 100%; }
    .menu-link:hover { transform: translateY(-4px); color: #fcca1b !important; }
    .menu-link.active { color: #fcca1b !important; transform: translateY(-4px); }

    /* subtle glow for active */
    .menu-link.active::before{
      content: "";
      position: absolute;
      left: 0;
      right: 0;
      bottom: -14px;
      height: 6px;
      border-radius: 6px;
      filter: blur(8px);
      background: linear-gradient(90deg, rgba(252,202,59,0.18), rgba(252,202,59,0.06));
      opacity: 1;
      transform: translateY(0);
    }

    #navbar { z-index: 999; }
  </style>

  <!-- lucide icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR -->
<nav id="navbar" class="fixed top-0 left-0 right-0 bg-transparent z-50 transition-all duration-300">
  <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-3">
    <a id="brandLink" href="{{ route('home') }}" class="flex items-center gap-3">
      <img src="/images/logoosis.png" alt="Logo OSIS" class="h-10 w-10 object-contain">
      <span id="brandName" class="text-xl font-extrabold text-white tracking-wide">OSIS SMAN 1 BANTARBOLANG</span>
    </a>

    <!-- Desktop Menu -->
    <ul id="menuList" class="hidden md:flex items-center gap-8 text-base font-semibold">
      <li><a href="{{ route('home') }}" class="menu-link text-white relative">Home</a></li>
      <li><a href="{{ route('event.index') }}" class="menu-link text-white relative">Event</a></li>

      <!-- Divisi Dropdown (only bidang1 uses real route) -->
      <li class="relative group">
        <a href="#divisi" class="menu-link text-white relative flex items-center gap-1">Divisi
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </a>

        <ul class="absolute left-0 mt-2 w-48 bg-white shadow-lg rounded-lg
                   opacity-0 scale-y-95 pointer-events-none
                   group-hover:opacity-100 group-hover:scale-y-100 group-hover:pointer-events-auto
                   transition-all duration-300 ease-in-out delay-200 z-50 origin-top">
          <!-- REAL route only for bidang1 -->
          <li><a href="{{ route('bidang1') }}" class="block px-4 py-2 hover:bg-gray-100">Bidang 1</a></li>

          <!-- Placeholder anchors for other items (no route defined yet) -->
          <li><a href="#divisi2" class="block px-4 py-2 hover:bg-gray-100">Bidang 2</a></li>
          <li><a href="#divisi3" class="block px-4 py-2 hover:bg-gray-100">Bidang 3</a></li>
          <li><a href="#divisi4" class="block px-4 py-2 hover:bg-gray-100">Bidang 4</a></li>
          <li><a href="#divisi5" class="block px-4 py-2 hover:bg-gray-100">Bidang 5</a></li>
          <li><a href="#divisi6" class="block px-4 py-2 hover:bg-gray-100">Bidang 6</a></li>
          <li><a href="#divisi7" class="block px-4 py-2 hover:bg-gray-100">Bidang 7</a></li>
          <li><a href="#divisi8" class="block px-4 py-2 hover:bg-gray-100">Bidang 8</a></li>
        </ul>
      </li>

      <li><a href="#kontak" class="menu-link text-white relative">Kontak</a></li>

      <!-- Lainnya -->
      <li class="relative group">
        <a href="#lainnya" class="menu-link text-white relative flex items-center gap-1">Lainnya
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </a>

        <div class="absolute right-0 mt-2 w-44 bg-white shadow-lg rounded-lg
                    opacity-0 translate-y-1 pointer-events-none
                    group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto
                    transition-all duration-200 z-50 origin-top-right">
          <div class="p-2">
            <!-- Struktur OSIS has real route -->
            <a href="{{ route('strukturkepengurusan') }}" class="block px-3 py-2 rounded hover:bg-gray-100 text-sm text-slate-700">Struktur OSIS</a>
            <!-- Pemilu page (real route or replace with route if you have it) -->
            <a href="{{ route('pemilu') }}" class="block px-3 py-2 rounded hover:bg-gray-100 text-sm text-slate-700">Pemilu</a>
          </div>
        </div>
      </li>
    </ul>

    <a id="loginBtn" href="/login" class="hidden md:inline-block px-5 py-2.5 rounded-full bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-base font-bold shadow hover:scale-105 transition">Login</a>

    <button id="mobileBtn" class="md:hidden text-white focus:outline-none" aria-label="Toggle menu">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
  </div>
</nav>

<!-- MOBILE NAV -->
<div id="mobileNav" class="hidden md:hidden bg-white/95 backdrop-blur-sm border-t shadow-md mt-14">
  <ul class="flex flex-col items-center gap-4 py-6 text-base font-semibold text-gray-800">
    <li><a href="{{ route('home') }}" class="mobile-link px-4 py-2 w-full text-center hover:text-orange-500">Home</a></li>
    <li><a href="{{ route('event.index') }}" class="mobile-link px-4 py-2 w-full text-center hover:text-orange-500">Event</a></li>

    <li class="w-full">
      <details class="w-full">
        <summary class="px-4 py-2 cursor-pointer text-center hover:text-orange-500">Divisi</summary>
        <ul class="mt-2 space-y-2">
          <li><a href="{{ route('bidang1') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Bidang 1</a></li>
          <li><a href="#divisi2" class="block px-4 py-2 text-sm hover:bg-gray-100">Bidang 2</a></li>
          <li><a href="#divisi3" class="block px-4 py-2 text-sm hover:bg-gray-100">Bidang 3</a></li>
          <!-- ... -->
        </ul>
      </details>
    </li>

    <li><a href="#kontak" class="mobile-link px-4 py-2 w-full text-center hover:text-orange-500">Kontak</a></li>

    <li class="w-full">
      <details class="w-full">
        <summary class="px-4 py-2 cursor-pointer text-center hover:text-orange-500">Lainnya</summary>
        <div class="px-4 py-2">
          <ul class="text-sm space-y-2">
            <li><a href="{{ route('strukturkepengurusan') }}" class="block px-4 py-2 rounded hover:bg-gray-100 w-full text-center">Struktur OSIS</a></li>
            <li><a href="{{ route('pemilu') }}" class="block px-4 py-2 rounded hover:bg-gray-100 w-full text-center">Pemilu</a></li>
          </ul>
        </div>
      </details>
    </li>

    <li><a href="/login" class="mt-2 px-6 py-2 rounded-full bg-gradient-to-r from-yellow-400 to-orange-500 text-white font-bold">Login</a></li>
  </ul>
</div>

<!-- SCRIPTS -->
<script>
  // mobile toggle
  const mobileBtn = document.getElementById('mobileBtn');
  const mobileNav = document.getElementById('mobileNav');
  if (mobileBtn && mobileNav) mobileBtn.addEventListener('click', () => mobileNav.classList.toggle('hidden'));

  // header behavior
  const navbar = document.getElementById('navbar');
  const brandName = document.getElementById('brandName');
  const menuLinks = document.querySelectorAll('.menu-link');
  const loginBtn = document.getElementById('loginBtn');

  function onScroll() {
    if (window.scrollY > 50) {
      navbar.classList.remove('bg-transparent'); navbar.classList.add('bg-white','shadow-md');
      brandName.classList.remove('text-white'); brandName.classList.add('text-blue-700');
      menuLinks.forEach(a => { a.classList.remove('text-white'); a.classList.add('text-blue-700'); });
      if (loginBtn) { loginBtn.classList.remove('from-yellow-400','to-orange-500'); loginBtn.classList.add('from-blue-600','to-blue-700'); }
    } else {
      navbar.classList.add('bg-transparent'); navbar.classList.remove('bg-white','shadow-md');
      brandName.classList.remove('text-blue-700'); brandName.classList.add('text-white');
      menuLinks.forEach(a => { a.classList.remove('text-blue-700'); a.classList.add('text-white'); });
      if (loginBtn) { loginBtn.classList.remove('from-blue-600','to-blue-700'); loginBtn.classList.add('from-yellow-400','to-orange-500'); }
    }
  }
  window.addEventListener('scroll', onScroll);
  document.addEventListener('DOMContentLoaded', onScroll);

  // normalize and active link logic
  function normalizePath(p){
    if(!p) return '/';
    try {
      const u = new URL(p, window.location.origin);
      p = u.pathname + (u.search||'');
    } catch(e){}
    if(p.length > 1 && p.endsWith('/')) p = p.slice(0, -1);
    return p;
  }

  function setActiveLinks(){
    const currentPath = normalizePath(window.location.pathname + window.location.search);
    const currentHash = window.location.hash || '#home';

    function linkMatches(hrefRaw){
      if(!hrefRaw) return false;
      if(hrefRaw.startsWith('#')) return hrefRaw === currentHash;
      const linkPath = normalizePath(hrefRaw);
      if(linkPath === currentPath) return true;
      if(linkPath !== '/' && currentPath.startsWith(linkPath + '/')) return true;
      if(linkPath !== '/' && currentPath.startsWith(linkPath)) return true;
      return false;
    }

    // desktop: top-level link or parent if child matches
    document.querySelectorAll('.menu-link').forEach(a => {
      let isActive = false;
      const hrefRaw = a.getAttribute('href') || '';
      if(linkMatches(hrefRaw)) isActive = true;
      const li = a.closest('li');
      if(li && !isActive){
        const childAnchors = Array.from(li.querySelectorAll('a')).filter(x => x !== a);
        for(const ca of childAnchors){
          const hrefChild = ca.getAttribute('href') || '';
          if(linkMatches(hrefChild)){
            isActive = true;
            break;
          }
        }
      }
      a.classList.toggle('active', isActive);
    });

    // mobile
    document.querySelectorAll('.mobile-link').forEach(a => {
      const hrefRaw = a.getAttribute('href') || '';
      a.classList.toggle('text-orange-500', linkMatches(hrefRaw));
    });
  }

  // run at start and when history/hash changes
  setActiveLinks();
  window.addEventListener('popstate', setActiveLinks);
  window.addEventListener('hashchange', setActiveLinks);
  window.addEventListener('locationchange', setActiveLinks);
</script>

</body>
</html>


</body>
</html>


  <!-- HERO (full-screen) -->
<section id="home" class="relative h-screen flex items-center justify-center text-center bg-cover bg-center" style="background-image:url('/images/cover1.jpg')">
  <!-- Overlay -->
  <div class="absolute inset-0 bg-black/50"></div>

  <!-- Content -->
  <div class="relative z-10 px-6 text-white font-sans text-center">
  <br><br><br><br><br>
  <h1 class="text-3xl md:text-5xl font-extrabold mb-5 tracking-wide font-[Poppins]">
    Ketakwaan Kepada Tuhan Yang Maha Esa<BR>
  <p class="text-base md:text-lg font-light font-[Roboto]">
  </p>
</div>
</section>

<!-- Tambahkan di <head> untuk font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">


<!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
    h1, h2, h3, .font-title { font-family: 'Montserrat', sans-serif; }
  </style>

  <!-- lucide -->
  <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-50 text-gray-800 font-sans">

  <!-- ===================================== -->
  <!-- KOORDINATOR & TUGAS UMUM SECTION -->
  <!-- ===================================== -->

  <section id="koordinator-divisi" class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">

      <!-- Judul Section -->
      <h2 class="text-2xl font-bold text-indigo-700 mb-8">Koordinator Bidang 1</h2>

      <!-- Grid Koordinator + Tugas -->
      <div class="grid lg:grid-cols-12 gap-10 items-start">

        <!-- Card Koordinator -->
        <div class="lg:col-span-4 flex justify-center">
          <div class="w-full max-w-sm">
            <div class="relative rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition">

              <!-- Foto -->
              <div class="w-full h-80 overflow-hidden bg-gray-100 rounded-t-2xl">
                <img src="/images/koor1.png" alt="Koordinator Bidang 1"
                     class="w-full h-full object-cover transition-transform duration-500 transform hover:scale-105">
              </div>

              <!-- Info card -->
              <div class="bg-white rounded-lg shadow-md p-5 -mt-8 mx-4 relative z-10 text-center">
                <h3 class="text-lg font-semibold text-slate-800">Kartika Anindita</h3>
                <p class="text-sm text-slate-500 italic mt-1">Koordinator Bidang 1</p>

                <div class="h-px bg-slate-200 my-3"></div>

                <!-- Media sosial -->
                <div class="flex items-center justify-center gap-3 text-slate-500">
                  <a href="#" class="p-2 rounded-full hover:bg-pink-50 hover:text-pink-600 transition">
                    <i data-lucide="instagram" class="w-4 h-4"></i>
                  </a>
                  <a href="#" class="p-2 rounded-full hover:bg-sky-50 hover:text-sky-600 transition">
                    <i data-lucide="linkedin" class="w-4 h-4"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Tugas Umum -->
        <div class="lg:col-span-8 bg-white rounded-2xl shadow-md p-8">
          <h3 class="text-xl font-semibold text-indigo-700 mb-4">Tugas Umum Divisi</h3>
          <ul class="list-disc pl-6 space-y-2 text-gray-700 leading-relaxed text-base">
            <li>Menjalankan kegiatan keagamaan yang rutin dan terjadwal di sekolah.</li>
            <li>Menjadi penggerak kegiatan sosial dan pembinaan karakter rohani siswa.</li>
            <li>Mendukung kegiatan OSIS dan sekolah dalam bidang kerohanian.</li>
            <li>Berkoordinasi dengan guru pembimbing dalam setiap pelaksanaan proker.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

<!-- ===================================== -->
<!-- ANGGOTA DIVISI SECTION -->
<!-- ===================================== -->

<section class="py-12 bg-white">
  <div class="max-w-6xl mx-auto px-6">
    <h2 class="text-2xl font-bold text-indigo-700 mb-8">Anggota Divisi</h2>

    <!-- Grid Card Anggota -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

      <!-- Anggota 1 -->
      <div class="w-full max-w-sm mx-auto">
        <div class="relative rounded-2xl overflow-hidden shadow-md hover:shadow-lg transition">
          <div class="w-full h-64 bg-gray-100 overflow-hidden rounded-t-2xl">
            <img src="/images/koor1.png" alt="Aisyah Fadhlurahman"
                 class="w-full h-full object-cover transition-transform duration-500 transform hover:scale-105">
          </div>
          <div class="bg-white rounded-lg shadow p-4 -mt-6 mx-4 relative z-10 text-center">
            <h4 class="font-semibold text-slate-800 text-base">Aisyah Fadhlurahman</h4>
            <p class="text-sm text-slate-500 italic mt-1">Anggota Bidang 1</p>

            <div class="h-px bg-slate-200 my-3"></div>

            <div class="flex items-center justify-center gap-3 text-slate-500">
              <a href="#" class="p-2 rounded-full hover:bg-pink-50 hover:text-pink-600 transition">
                <i data-lucide="instagram" class="w-4 h-4"></i>
              </a>
              <a href="#" class="p-2 rounded-full hover:bg-sky-50 hover:text-sky-600 transition">
                <i data-lucide="linkedin" class="w-4 h-4"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Anggota 2 -->
      <div class="w-full max-w-sm mx-auto">
        <div class="relative rounded-2xl overflow-hidden shadow-md hover:shadow-lg transition">
          <div class="w-full h-64 bg-gray-100 overflow-hidden rounded-t-2xl">
            <img src="/images/anggota1.png" alt="Rizky Maulana"
                 class="w-full h-full object-cover transition-transform duration-500 transform hover:scale-105">
          </div>
          <div class="bg-white rounded-lg shadow p-4 -mt-6 mx-4 relative z-10 text-center">
            <h4 class="font-semibold text-slate-800 text-base">Rizky Maulana</h4>
            <p class="text-sm text-slate-500 italic mt-1">Anggota Bidang 1</p>

            <div class="h-px bg-slate-200 my-3"></div>

            <div class="flex items-center justify-center gap-3 text-slate-500">
              <a href="#" class="p-2 rounded-full hover:bg-pink-50 hover:text-pink-600 transition">
                <i data-lucide="instagram" class="w-4 h-4"></i>
              </a>
              <a href="#" class="p-2 rounded-full hover:bg-sky-50 hover:text-sky-600 transition">
                <i data-lucide="linkedin" class="w-4 h-4"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Anggota 3 -->
      <div class="w-full max-w-sm mx-auto">
        <div class="relative rounded-2xl overflow-hidden shadow-md hover:shadow-lg transition">
          <div class="w-full h-64 bg-gray-100 overflow-hidden rounded-t-2xl">
            <img src="/images/koor1.png" alt="Nabila Putri"
                 class="w-full h-full object-cover transition-transform duration-500 transform hover:scale-105">
          </div>
          <div class="bg-white rounded-lg shadow p-4 -mt-6 mx-4 relative z-10 text-center">
            <h4 class="font-semibold text-slate-800 text-base">Nabila Putri</h4>
            <p class="text-sm text-slate-500 italic mt-1">Anggota Bidang 1</p>

            <div class="h-px bg-slate-200 my-3"></div>

            <div class="flex items-center justify-center gap-3 text-slate-500">
              <a href="#" class="p-2 rounded-full hover:bg-pink-50 hover:text-pink-600 transition">
                <i data-lucide="instagram" class="w-4 h-4"></i>
              </a>
              <a href="#" class="p-2 rounded-full hover:bg-sky-50 hover:text-sky-600 transition">
                <i data-lucide="linkedin" class="w-4 h-4"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Anggota 4 -->
      <div class="w-full max-w-sm mx-auto">
        <div class="relative rounded-2xl overflow-hidden shadow-md hover:shadow-lg transition">
          <div class="w-full h-64 bg-gray-100 overflow-hidden rounded-t-2xl">
            <img src="/images/anggota1.png" alt="Dimas Aditya"
                 class="w-full h-full object-cover transition-transform duration-500 transform hover:scale-105">
          </div>
          <div class="bg-white rounded-lg shadow p-4 -mt-6 mx-4 relative z-10 text-center">
            <h4 class="font-semibold text-slate-800 text-base">Dimas Aditya</h4>
            <p class="text-sm text-slate-500 italic mt-1">Anggota Bidang 1</p>

            <div class="h-px bg-slate-200 my-3"></div>

            <div class="flex items-center justify-center gap-3 text-slate-500">
              <a href="#" class="p-2 rounded-full hover:bg-pink-50 hover:text-pink-600 transition">
                <i data-lucide="instagram" class="w-4 h-4"></i>
              </a>
              <a href="#" class="p-2 rounded-full hover:bg-sky-50 hover:text-sky-600 transition">
                <i data-lucide="linkedin" class="w-4 h-4"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- aktifkan lucide icons -->
<script>
  lucide.createIcons();
</script>



  <!-- ===================================== -->
  <!-- PROKER SECTION -->
  <!-- ===================================== -->

  <section id="proker" class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">
      <div class="bg-white rounded-2xl shadow-md p-8">
        <h2 class="text-2xl font-bold text-indigo-700 mb-6">Program Kerja (PROKER)</h2>

        <div class="grid gap-8 md:grid-cols-2 text-base leading-relaxed text-gray-700">
          <!-- Proker Harian -->
          <div>
            <h3 class="text-lg font-semibold text-indigo-600 mb-2">Proker Harian</h3>
            <p>Pembacaan Asmaul Husna, membaca doa pagi, pelaksanaan sholat dzuhur berjamaah, penarikan infak harian (jika ada), pembacaan zikir singkat sebelum pembelajaran.</p>
          </div>

          <!-- Proker Mingguan -->
          <div>
            <h3 class="text-lg font-semibold text-indigo-600 mb-2">Proker Mingguan</h3>
            <p>Pelatihan hadroh setiap Senin, pelatihan tilawah setiap Kamis, pengajian dan tadabbur Al-Qur'an, pelaksanaan sholat Jum'at berjamaah dan pembacaan surah pendukung, pengumpulan infak mingguan.</p>
          </div>

          <!-- Proker Bulanan -->
          <div>
            <h3 class="text-lg font-semibold text-indigo-600 mb-2">Proker Bulanan</h3>
            <p>Kegiatan pengajian bulanan, kajian keislaman, workshop keterampilan ibadah dan akhlak, evaluasi kegiatan bersama pembina OSIS, serta kerja bakti keagamaan.</p>
          </div>

          <!-- Proker Tahunan -->
          <div>
            <h3 class="text-lg font-semibold text-indigo-600 mb-2">Proker Tahunan (PHBI & Khusus)</h3>
            <p>Peringatan Tahun Baru Hijriah, Maulid Nabi, Isra' Mi'raj, Idul Qurban, Hari Santri; pesantren kilat, buka puasa bersama, halal bi halal Ramadan; istighosah, dan penggalangan dana sosial.</p>
          </div>
        </div>

        <p class="text-sm text-slate-500 mt-6">
          *Jadwal dapat berubah sesuai kalender akademik dan arahan pembina OSIS.
        </p>
      </div>
    </div>
  </section>

  <script>
    if (window.lucide) lucide.createIcons();
  </script>
</body>

<!-- FULL-WIDTH SLIDER + COVER BIDANG -->
<!-- Pastikan tailwind sudah diload di layout -->
<style>
  /* kecil agar dots/btn kontras di full width */
  .slider-slide { position: absolute; inset: 0; transition: opacity .7s, transform .7s; }
  .slider-img { width:100%; height:100%; object-fit:cover; display:block; }
  /* buat overlay dot kecil */
  .dot { width:10px; height:10px; border-radius:9999px; }
</style>

<section aria-label="Hero slider and cover" class="w-full overflow-hidden">
  <!-- SLIDER (full width, tinggi 55vh pada desktop, 40vh mobile) -->
  <div id="heroSlider" class="relative w-full" style="height:55vh;">
    <div id="heroSlides" class="relative w-full h-full"></div>

    <!-- overlay grad untuk teks kontras (di tengah bawah) -->
    <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-black/45 to-transparent pointer-events-none"></div>

    <!-- prev/next (desktop visible) -->
    <button id="heroPrev" class="hidden md:flex items-center justify-center absolute left-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 rounded-full bg-black/40 text-white hover:bg-black/60">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <button id="heroNext" class="hidden md:flex items-center justify-center absolute right-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 rounded-full bg-black/40 text-white hover:bg-black/60">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </button>

    <!-- dots -->
    <div id="heroDots" class="absolute left-1/2 -translate-x-1/2 bottom-6 z-30 flex items-center gap-3"></div>
  </div>

  <!-- COVER BIDANG (full width, tinggi 45vh desktop, 35vh mobile) -->
<div class="relative w-full h-[45vh] md:h-[45vh] lg:h-[55vh]">
  <img src="/images/cover1.jpg" alt="Cover Bidang 2" class="w-full h-full object-cover">
  <div class="absolute inset-0 bg-black/50"></div>

  <div class="absolute inset-0 z-20 flex items-center">
    <div class="w-full px-6 lg:px-24">
      <div class="grid grid-cols-12 items-center">
        <div class="col-span-7">
          <h2 class="text-3xl md:text-5xl font-extrabold text-white leading-tight">Bidang 2</h2>
          <p class="mt-2 text-white/90 italic max-w-xl">"Kedisiplinan, Budi Pekerti dan Wawasan Bela Negara"</p>
        </div>

        <div class="col-span-5 flex justify-end">
          <a href="/bidang2"
             class="inline-flex items-center gap-3 px-8 py-3 rounded-lg
                    bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold
                    transition-all duration-300 transform hover:scale-105 hover:shadow-xl
                    hover:from-blue-700 hover:to-blue-800">
            SELENGKAPNYA
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

</section>

<!-- SLIDER JS (vanilla) -->
<script>
(function(){
  const images = [
    // Ganti dengan path lokal jika mau
    'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1800&q=80',
    'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1800&q=80',
    'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1800&q=80',
    'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1800&q=80',
    'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1800&q=80'
  ];

  const slidesWrap = document.getElementById('heroSlides');
  const dotsWrap = document.getElementById('heroDots');
  const prevBtn = document.getElementById('heroPrev');
  const nextBtn = document.getElementById('heroNext');

  let idx = 0;
  let timer = null;
  const AUTOPLAY = 4500;

  function build() {
    slidesWrap.innerHTML = '';
    dotsWrap.innerHTML = '';
    images.forEach((src, i) => {
      // slide
      const slide = document.createElement('div');
      slide.className = 'slider-slide';
      slide.style.opacity = i === 0 ? '1' : '0';
      slide.style.zIndex = i === 0 ? '20' : '10';

      const link = document.createElement('a');
      link.href = src; // buka gambar di tab baru jika klik
      link.target = '_blank';
      link.rel = 'noopener noreferrer';
      link.className = 'block w-full h-full';

      const img = document.createElement('img');
      img.src = src;
      img.alt = 'Slide ' + (i+1);
      img.className = 'slider-img';

      link.appendChild(img);
      slide.appendChild(link);
      slidesWrap.appendChild(slide);

      // dot
      const d = document.createElement('button');
      d.className = 'dot bg-white/60';
      d.setAttribute('aria-label', 'Slide ' + (i+1));
      d.addEventListener('click', ()=> goTo(i));
      dotsWrap.appendChild(d);
    });

    updateDots();
  }

  function show(n) {
    const slides = slidesWrap.children;
    if (!slides.length) return;
    idx = ((n % slides.length) + slides.length) % slides.length;
    Array.from(slides).forEach((s, i) => {
      if (i === idx) {
        s.style.opacity = '1';
        s.style.zIndex = '20';
        s.style.transform = 'translateZ(0) scale(1)';
      } else {
        s.style.opacity = '0';
        s.style.zIndex = '10';
        s.style.transform = 'translateZ(0) scale(1.02)';
      }
    });
    updateDots();
  }

  function updateDots() {
    Array.from(dotsWrap.children).forEach((d, i) => {
      d.classList.toggle('bg-white', i === idx);
      d.classList.toggle('bg-white/60', i !== idx);
      d.style.transform = i === idx ? 'scale(1.15)' : 'scale(1)';
      d.style.transition = 'transform .18s';
    });
  }

  function prev() { show(idx - 1); reset(); }
  function next() { show(idx + 1); reset(); }
  function goTo(i) { show(i); reset(); }

  function start() {
    stop();
    timer = setInterval(()=> { show(idx + 1); }, AUTOPLAY);
  }
  function stop() { if (timer) { clearInterval(timer); timer = null; } }
  function reset(){ start(); }

  // init
  build();
  show(0);
  start();

  // events
  if (prevBtn) prevBtn.addEventListener('click', prev);
  if (nextBtn) nextBtn.addEventListener('click', next);
  const hero = document.getElementById('heroSlider');
  hero.addEventListener('mouseenter', stop);
  hero.addEventListener('mouseleave', start);
  window.addEventListener('keydown', (e)=> {
    if (e.key === 'ArrowLeft') prev();
    if (e.key === 'ArrowRight') next();
  });

  // responsive height: adjust mobile height
  function adjustHeight(){
    const h = window.innerWidth < 768 ? Math.round(window.innerHeight * 0.45) : Math.round(window.innerHeight * 0.55);
    document.getElementById('heroSlider').style.height = h + 'px';
  }
  adjustHeight();
  window.addEventListener('resize', adjustHeight);
})();
</script>


       <!-- FOOTER (dengan Divisi & Informasi OSIS) -->
<footer id="kontak" class="bg-[#071021] text-slate-300">
  <div class="max-w-7xl mx-auto px-6 py-16">
    <div class="grid md:grid-cols-4 gap-10">
      <!-- Brand / Contact (tetap) -->
      <div>
        <h3 class="text-2xl font-bold text-white mb-4">OSIS SMAN 1 Bantarbolang</h3>
        <p class="text-sm text-slate-400 mb-4">Jl. Pendidikan No. 123, Bantarbolang</p>

        <div class="text-sm text-slate-400 space-y-1 mb-4">
          <div><span class="font-semibold text-slate-300">Phone:</span> +62 812-3456-7890</div>
          <div><span class="font-semibold text-slate-300">Email:</span> osis@sman1bantarbolang.sch.id</div>
        </div>

        <div class="flex items-center gap-3 mt-3">
          <a href="https://facebook.com" class="w-10 h-10 flex items-center justify-center rounded-full border border-slate-700 hover:bg-slate-700/30 transition">
            <i data-lucide="facebook" class="w-5 h-5"></i>
          </a>
          <a href="https://instagram.com" class="w-10 h-10 flex items-center justify-center rounded-full border border-slate-700 hover:bg-slate-700/30 transition">
            <i data-lucide="instagram" class="w-5 h-5"></i>
          </a>
          <a href="https://youtube.com/@channelkamu" target="_blank"
   class="w-10 h-10 flex items-center justify-center rounded-full border border-slate-700 hover:bg-slate-700/30 transition">
  <i data-lucide="youtube" class="w-5 h-5"></i>
</a>
          </a>
         <a href="https://linkedin.com/in/username" target="_blank"
   class="w-10 h-10 flex items-center justify-center rounded-full border border-slate-700 hover:bg-slate-700/30 transition">
  <i data-lucide="linkedin" class="w-5 h-5"></i>
</a>
          </a>
        </div>
      </div>

     <!-- Useful Links (isi ke bawah dulu lalu ke samping) -->
<div>
  <h4 class="text-lg font-semibold text-white mb-4">Useful Links</h4>
  <ul class="grid grid-cols-1 gap-x-8 gap-y-3 text-slate-400
             md:grid-flow-col md:grid-rows-3 md:auto-rows-min md:w-max">
    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 7l5 5-5 5"/></svg>
      <a href="#home" class="hover:text-white transition">Home</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 7l5 5-5 5"/></svg>
      <a href="{{ route('event.index') }}" class="hover:text-white transition">Events</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 7l5 5-5 5"/></svg>
      <a href="#divisi" class="hover:text-white transition">Divisi</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 7l5 5-5 5"/></svg>
      <a href="#kontak" class="hover:text-white transition">Kontak</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 7l5 5-5 5"/></svg>
      <a href="#struktur" class="hover:text-white transition">Struktur OSIS</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M7 7l5 5-5 5"/></svg>
      <a href="#pemilu" class="hover:text-white transition">Pemilu</a>
    </li>
  </ul>
</div>


  <!-- Divisi yang Tersedia (2 kolom) -->
<div>
  <h4 class="text-lg font-semibold text-white mb-4">Divisi yang Tersedia</h4>

  <!-- Grid 2 kolom di layar besar, 1 kolom di HP -->
  <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 text-slate-400">

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M7 7l5 5-5 5"/>
      </svg>
      <a href="#divisi-pendidikan" class="hover:text-white transition">Bidang 1</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M7 7l5 5-5 5"/>
      </svg>
      <a href="#divisi-seni" class="hover:text-white transition">Bidang 2</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M7 7l5 5-5 5"/>
      </svg>
      <a href="#divisi-olahraga" class="hover:text-white transition">Bidang 3</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M7 7l5 5-5 5"/>
      </svg>
      <a href="#divisi-humas" class="hover:text-white transition">Bidang 4</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M7 7l5 5-5 5"/>
      </svg>
      <a href="#divisi-humas" class="hover:text-white transition">Bidang 5</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M7 7l5 5-5 5"/>
      </svg>
      <a href="#divisi-humas" class="hover:text-white transition">Bidang 6</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M7 7l5 5-5 5"/>
      </svg>
      <a href="#divisi-humas" class="hover:text-white transition">Bidang 7</a>
    </li>

    <li class="flex items-start gap-3">
      <svg class="w-4 h-4 mt-1 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M7 7l5 5-5 5"/>
      </svg>
      <a href="#divisi-humas" class="hover:text-white transition">Bidang 8</a>
    </li>
  </ul>
</div>

      <!-- Informasi OSIS (ganti Newsletter) -->
      <div>
        <h4 class="text-lg font-semibold text-white mb-4">Informasi OSIS</h4>
        <p class="text-sm text-slate-400 mb-4">
          Dapatkan informasi terbaru seputar kegiatan OSIS, event sekolah, dan pengumuman penting langsung di website ini.
        </p>

        <form id="saranForm" class="flex gap-2">
          <input id="saranInput" type="text" required placeholder="Tulis saran atau pertanyaan kamu"
                 class="w-full px-4 py-2 rounded-md bg-transparent border border-slate-700 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
          <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">Kirim</button>
        </form>

        <p id="saranMsg" class="mt-3 text-sm text-emerald-400 hidden">Terima kasih! Saran kamu sudah terkirim (dummy).</p>
      </div>
    </div>

    <!-- Divider -->
    <div class="border-t border-slate-800 mt-10 pt-6">
      <div class="flex flex-col md:flex-row items-center justify-between gap-3">
        <p class="text-sm text-slate-500">© 2025 OSIS SMAN 1 Bantarbolang — All Rights Reserved</p>
        <p class="text-sm text-slate-500">Designed & Distributed by <span class="text-amber-500">Your Team</span></p>
      </div>
    </div>
  </div>

  <!-- Back to top button -->
  <button id="backToTop" class="fixed bottom-6 right-6 bg-amber-500 text-white p-3 rounded-lg shadow-lg hover:bg-amber-600 hidden z-50" title="Back to top">
    <i data-lucide="arrow-up" class="w-5 h-5"></i>
  </button>
</footer>

<!-- scripts -->
<script>
  // init lucide icons
  if (window.lucide) lucide.createIcons();

  // Saran form (dummy)
  document.getElementById('saranForm').addEventListener('submit', function(e){
    e.preventDefault();
    document.getElementById('saranMsg').classList.remove('hidden');
    setTimeout(()=> document.getElementById('saranMsg').classList.add('hidden'), 4000);
    this.reset();
  });

  // Back to top show/hide + smooth scroll
  const backBtn = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 300) backBtn.classList.remove('hidden'); else backBtn.classList.add('hidden');
  });
  backBtn.addEventListener('click', ()=> window.scrollTo({top:0, behavior:'smooth'}));
</script>




