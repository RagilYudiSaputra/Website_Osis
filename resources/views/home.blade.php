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

    /* menu link -> underline & hover style */
    .menu-link {
      position: relative;
      transition: color .18s ease, transform .18s cubic-bezier(.2,.9,.3,1);
    }
    .menu-link::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -8px;
      height: 4px;
      width: 0%;
      background: #fcca1b;
      border-radius: 3px;
      transition: width .26s cubic-bezier(.2,.9,.3,1);
      box-shadow: 0 6px 18px rgba(252,202,59,0.12);
    }
    .menu-link:hover::after,
    .menu-link.active::after { width: 100%; }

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

      <!-- Divisi Dropdown -->
      <li class="relative group">
        <a href="#divisi" class="menu-link text-white relative flex items-center gap-1">
          Divisi
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </a>
        <ul class="absolute left-0 mt-2 w-48 bg-white shadow-lg rounded-lg
                   opacity-0 scale-y-95 pointer-events-none
                   group-hover:opacity-100 group-hover:scale-y-100 group-hover:pointer-events-auto
                   transition-all duration-300 ease-in-out delay-200 z-50 origin-top">
          <li><a href="{{ route('bidang1') }}" class="block px-4 py-2 hover:bg-gray-100">Bidang 1</a></li>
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
        <a href="#lainnya" class="menu-link text-white relative flex items-center gap-1">
          Lainnya
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </a>
        <div class="absolute right-0 mt-2 w-44 bg-white shadow-lg rounded-lg
                    opacity-0 translate-y-1 pointer-events-none
                    group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto
                    transition-all duration-200 z-50 origin-top-right">
          <div class="p-2">
            <a href="{{ route('strukturkepengurusan') }}" class="block px-3 py-2 rounded hover:bg-gray-100 text-sm text-slate-700">Struktur OSIS</a>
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
          <li><a href="#divisi4" class="block px-4 py-2 text-sm hover:bg-gray-100">Bidang 4</a></li>
          <li><a href="#divisi5" class="block px-4 py-2 text-sm hover:bg-gray-100">Bidang 5</a></li>
          <li><a href="#divisi6" class="block px-4 py-2 text-sm hover:bg-gray-100">Bidang 6</a></li>
          <li><a href="#divisi7" class="block px-4 py-2 text-sm hover:bg-gray-100">Bidang 7</a></li>
          <li><a href="#divisi8" class="block px-4 py-2 text-sm hover:bg-gray-100">Bidang 8</a></li>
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
  // MOBILE TOGGLE
  const mobileBtn = document.getElementById('mobileBtn');
  const mobileNav = document.getElementById('mobileNav');
  if (mobileBtn && mobileNav) mobileBtn.addEventListener('click', () => mobileNav.classList.toggle('hidden'));

  // SCROLL BEHAVIOR (header color swap)
  const navbar = document.getElementById('navbar');
  const brandName = document.getElementById('brandName');
  const menuLinks = document.querySelectorAll('.menu-link');
  const loginBtn = document.getElementById('loginBtn');

  function onScroll() {
    if (window.scrollY > 50) {
      navbar.classList.remove('bg-transparent');
      navbar.classList.add('bg-white','shadow-md');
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

  // ACTIVE LINK LOGIC (robust)
  function normalizePath(p){
    if(!p) return '/';
    // remove origin if present, keep pathname+search
    try {
      const u = new URL(p, window.location.origin);
      p = u.pathname + (u.search||'');
    } catch(e){
      // fallback: use raw
    }
    // remove trailing slash (except root)
    if(p.length > 1 && p.endsWith('/')) p = p.slice(0, -1);
    return p;
  }

  function setActiveLinks(){
    const currentPath = normalizePath(window.location.pathname + window.location.search);
    const currentHash = window.location.hash || '#home';

    // desktop menu
    document.querySelectorAll('.menu-link').forEach(a => {
      const hrefRaw = a.getAttribute('href') || '';
      // if it's hash link (starts with #) -> compare hash
      if(hrefRaw.startsWith('#')){
        a.classList.toggle('active', hrefRaw === currentHash);
      } else {
        const linkPath = normalizePath(hrefRaw);
        // consider exact match OR currentPath startsWith linkPath (for route prefixes)
        if(linkPath !== '/' && currentPath.startsWith(linkPath)) {
          a.classList.add('active');
        } else {
          // exact root match
          a.classList.toggle('active', linkPath === currentPath);
        }
      }
    });

    // mobile menu (simple highlight by adding text color)
    document.querySelectorAll('.mobile-link').forEach(a => {
      const hrefRaw = a.getAttribute('href') || '';
      if(hrefRaw.startsWith('#')) {
        a.classList.toggle('text-orange-500', hrefRaw === currentHash);
      } else {
        const linkPath = normalizePath(hrefRaw);
        if(linkPath !== '/' && currentPath.startsWith(linkPath)) {
          a.classList.add('text-orange-500');
        } else {
          a.classList.toggle('text-orange-500', linkPath === currentPath);
        }
      }
    });
  }

  // run on load
  setActiveLinks();

  // also run on popstate (back/forward)
  window.addEventListener('popstate', () => setActiveLinks());

  // optional: if your site uses pushState (SPA/navigation), listen for custom event to re-evaluate
  window.addEventListener('locationchange', setActiveLinks);

  // helper: if site code triggers pushState manually, you can dispatch locationchange like:
  // history.pushState({}, '', '/event'); window.dispatchEvent(new Event('locationchange'));
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Visi Misi OSIS</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font & Icon -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    body { font-family: 'Poppins', sans-serif; }
    h1, h2, h3, h4 { font-family: 'Poppins', sans-serif; }
  </style>
</head>
<body class="bg-gray-50 text-gray-800">

  <!-- HERO -->
  <section id="home" class="relative h-screen flex items-center justify-center text-center bg-cover bg-center" style="background-image:url('/images/cover1.jpg')">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10 px-6 text-white">
      <h1 class="text-4xl md:text-5xl font-extrabold mb-4 tracking-wide">OSIS SMA N 1 BANTARBOLANG</h1>
      <p class="text-lg font-light">Official Website</p>
    </div>
  </section>

  <!-- Visi Misi Section -->
  <section id="visi-misi" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-3 gap-10 items-start">

      <!-- Ketua -->
      <div class="flex justify-center">
        <div class="w-full max-w-sm">
          <div class="relative rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all">
            <div class="w-full h-80 overflow-hidden bg-gray-100 rounded-t-2xl">
              <img src="/images/ketua.png" alt="Ketua OSIS"
                   class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
            </div>
            <div class="bg-white rounded-lg shadow p-5 -mt-8 mx-4 relative z-10 text-center">
              <h3 class="text-lg font-semibold text-gray-800">Yohan Nurizki Putra</h3>
              <p class="text-xs text-gray-500 italic mt-1">Ketua OSIS</p>
              <div class="h-px bg-gray-100 my-3"></div>
              <div class="flex justify-center gap-3 text-gray-500">
                <a href="#" class="p-2 hover:bg-pink-50 hover:text-pink-600 rounded-full transition"><i data-lucide="instagram" class="w-4 h-4"></i></a>
                <a href="#" class="p-2 hover:bg-sky-50 hover:text-sky-600 rounded-full transition"><i data-lucide="linkedin" class="w-4 h-4"></i></a>
              </div>
            </div>
            <div class="pt-6"></div>
          </div>
        </div>
      </div>

      <!-- Visi & Misi (Tengah) -->
      <div class="space-y-8">
        <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
          <div class="flex items-center gap-3 mb-3">
            <i data-lucide="eye" class="w-5 h-5 text-blue-600"></i>
            <h4 class="text-lg font-bold text-blue-700">Visi</h4>
          </div>
          <p class="text-sm text-gray-700 leading-relaxed text-justify">
            Menjadikan OSIS sebagai organisasi yang berinovatif, berkarakter, dan bermanfaat bagi siswa serta sekolah.
          </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
          <div class="flex items-center gap-3 mb-3">
            <i data-lucide="target" class="w-5 h-5 text-blue-600"></i>
            <h4 class="text-lg font-bold text-blue-700">Misi</h4>
          </div>
          <ul class="list-disc pl-5 space-y-2 text-sm text-gray-700 leading-relaxed text-justify">
            <li>Mengadakan pelatihan yang mendukung pengetahuan, bakat, dan inovasi siswa.</li>
            <li>Mengembangkan potensi dan bakat siswa melalui kegiatan seperti lomba dan pengabdian masyarakat.</li>
            <li>Menumbuhkan rasa tanggung jawab dan solidaritas antar siswa melalui kegiatan sosial.</li>
          </ul>
        </div>
      </div>

      <!-- Wakil Ketua -->
      <div class="flex justify-center">
        <div class="w-full max-w-sm">
          <div class="relative rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all">
            <div class="w-full h-80 overflow-hidden bg-gray-100 rounded-t-2xl">
              <img src="/images/wakilosis.png" alt="Wakil Ketua OSIS"
                   class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
            </div>
            <div class="bg-white rounded-lg shadow p-5 -mt-8 mx-4 relative z-10 text-center">
              <h3 class="text-lg font-semibold text-gray-800">Khanza Azrania Rose</h3>
              <p class="text-xs text-gray-500 italic mt-1">Wakil Ketua OSIS</p>
              <div class="h-px bg-gray-100 my-3"></div>
              <div class="flex justify-center gap-3 text-gray-500">
                <a href="#" class="p-2 hover:bg-pink-50 hover:text-pink-600 rounded-full transition"><i data-lucide="instagram" class="w-4 h-4"></i></a>
                <a href="#" class="p-2 hover:bg-sky-50 hover:text-sky-600 rounded-full transition"><i data-lucide="linkedin" class="w-4 h-4"></i></a>
              </div>
            </div>
            <div class="pt-6"></div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <script>lucide.createIcons();</script>
</body>
</html>


<!-- Event (compact cards with hover) -->
<section id="events" class="py-12 bg-gray-100">
  <div class="max-w-6xl mx-auto px-6 text-center">
    <h2 class="text-2xl md:text-3xl font-title text-blue-600 font-bold mb-8">Event Terbaru</h2>

    <!-- GRID EVENT -->
    <div class="grid md:grid-cols-3 gap-6 justify-center">

      <!-- Event 1 -->
        <a href="{{ route('detailevent') }}" class="block group">
  <div class="relative bg-white rounded-xl shadow-md overflow-hidden transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
    <div class="overflow-hidden">
      <img src="/images/cover1.jpg" alt="Lomba Poster"
           class="w-full h-40 md:h-44 object-cover transform group-hover:scale-110 transition duration-500">
    </div>
    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition duration-500">
      <span class="text-white font-semibold">Lihat Detail</span>
    </div>
    <div class="p-4 text-left">
      <h3 class="text-lg font-semibold mb-1">Lomba Poster</h3>
      <p class="text-gray-600 text-sm mb-1">Kompetisi desain poster bertema pendidikan.</p>
      <p class="text-xs text-gray-500">Tanggal: 15 Des 2025</p>
    </div>
  </div>
</a>



      <!-- Event 2 -->
      <div class="relative bg-white rounded-xl shadow-md overflow-hidden group transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
        <div class="overflow-hidden">
          <img src="/images/cover1.jpg" alt="Festival Musik"
               class="w-full h-40 md:h-44 object-cover transform group-hover:scale-110 transition duration-500">
        </div>
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition duration-500">
          <span class="text-white font-semibold">Lihat Detail</span>
        </div>
        <div class="p-4 text-left">
          <h3 class="text-lg font-semibold mb-1">Festival Musik</h3>
          <p class="text-gray-600 text-sm mb-1">Pertunjukan musik antar kelas.</p>
          <p class="text-xs text-gray-500">Tanggal: 17 Agustus 2025</p>
        </div>
      </div>

      <!-- Event 3 -->
      <div class="relative bg-white rounded-xl shadow-md overflow-hidden group transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
        <div class="overflow-hidden">
          <img src="/images/cover1.jpg" alt="Lomba Olahraga"
               class="w-full h-40 md:h-44 object-cover transform group-hover:scale-110 transition duration-500">
        </div>
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition duration-500">
          <span class="text-white font-semibold">Lihat Detail</span>
        </div>
        <div class="p-4 text-left">
          <h3 class="text-lg font-semibold mb-1">Lomba Olahraga</h3>
          <p class="text-gray-600 text-sm mb-1">Kompetisi olahraga antar kelas.</p>
          <p class="text-xs text-gray-500">Tanggal: 20 Des 2025</p>
        </div>
      </div>
    </div>

    <!-- Tombol "Lihat Event Lainnya" (di tengah halaman) -->
    <div class="text-center mt-10">
      <a href="{{ route('event.index') }}"
         class="inline-block px-8 py-3 rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold
                transition-all duration-300 transform hover:scale-105 hover:shadow-xl hover:from-blue-700 hover:to-blue-800">
        Lihat Event Lainnya
      </a>
    </div>

  </div>
</section>
<!-- Divisi -->
<section id="divisi" class="py-12 bg-white">
  <div class="max-w-6xl mx-auto px-6 text-center">
    <h2 class="text-2xl md:text-3xl font-title text-blue-600 font-bold mb-8">
      Divisi OSIS
    </h2>

    <!-- GRID: 4 kolom per baris -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

      <a href="{{ route('bidang1') }}" class="block group cursor-pointer">
  <div class="relative rounded-lg overflow-hidden shadow-md transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
    <img src="/images/cover1.jpg" alt="Bidang 1"
         class="w-full h-44 object-cover transform group-hover:scale-110 transition duration-500">
    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
      <h3 class="text-white text-lg md:text-xl font-semibold">BIDANG 1</h3>
    </div>
  </div>
</a>


      <!-- Card 2 -->
      <div class="relative rounded-lg overflow-hidden shadow-md group cursor-pointer">
        <img src="/images/cover1.jpg" alt="Bidang 2"
             class="w-full h-44 object-cover transform group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
          <h3 class="text-white text-lg md:text-xl font-semibold">BIDANG 2</h3>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="relative rounded-lg overflow-hidden shadow-md group cursor-pointer">
        <img src="/images/cover1.jpg" alt="Bidang 3"
             class="w-full h-44 object-cover transform group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
          <h3 class="text-white text-lg md:text-xl font-semibold">BIDANG 3</h3>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="relative rounded-lg overflow-hidden shadow-md group cursor-pointer">
        <img src="/images/cover1.jpg" alt="Bidang 4"
             class="w-full h-44 object-cover transform group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
          <h3 class="text-white text-lg md:text-xl font-semibold">BIDANG 4</h3>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="relative rounded-lg overflow-hidden shadow-md group cursor-pointer">
        <img src="/images/cover1.jpg" alt="Bidang 5"
             class="w-full h-44 object-cover transform group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
          <h3 class="text-white text-lg md:text-xl font-semibold">BIDANG 5</h3>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="relative rounded-lg overflow-hidden shadow-md group cursor-pointer">
        <img src="/images/cover1.jpg" alt="Bidang 6"
             class="w-full h-44 object-cover transform group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
          <h3 class="text-white text-lg md:text-xl font-semibold">BIDANG 6</h3>
        </div>
      </div>

      <!-- Card 7 -->
      <div class="relative rounded-lg overflow-hidden shadow-md group cursor-pointer">
        <img src="/images/cover1.jpg" alt="Bidang 7"
             class="w-full h-44 object-cover transform group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
          <h3 class="text-white text-lg md:text-xl font-semibold">BIDANG 7</h3>
        </div>
      </div>

      <!-- Card 8 -->
      <div class="relative rounded-lg overflow-hidden shadow-md group cursor-pointer">
        <img src="/images/cover1.jpg" alt="Bidang 8"
             class="w-full h-44 object-cover transform group-hover:scale-110 transition duration-500">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
          <h3 class="text-white text-lg md:text-xl font-semibold">BIDANG 8</h3>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- Video + Slogan -->
<section class="py-12 bg-gray-100 text-center">
  <div class="max-w-4xl mx-auto px-4">
    <div class="relative overflow-hidden rounded-xl shadow-lg mb-6">
      <div style="position:relative;padding-bottom:56.25%;height:0;width:100%;">
        <iframe
          src="https://www.youtube.com/embed/N5zYrpWDwIs"
          title="YouTube video"
          allowfullscreen
          style="position:absolute;left:0;top:0;width:100%;height:100%;border:0;">
        </iframe>
      </div>
    </div>

    <br>

    <p class="text-base md:text-lg font-semibold mb-2">
      “Banyak pengalaman dan koneksi yang bisa kalian dapatkan dengan mengikuti kepengurusan OSIS.”
    </p>
    <p class="text-lg md:text-xl font-bold text-blue-600">Ayo Join Sekarang!</p>
  </div>
</section>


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
<div >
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




