<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portofolio | {{ $informasi->nama_panggilan ?? 'Kosong' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #0f172a; /* dark slate */
      color: #f8fafc;
    }
    .profile-pic {
      width: 160px;
      height: 160px;
      object-fit: cover;
      border-radius: 9999px;
      border: 4px solid #38bdf8; /* sky-400 */
      box-shadow: 0 0 30px rgba(56, 189, 248, 0.4);
    }
    .glow {
      text-shadow: 0 0 10px #0ea5e9;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header class="fixed w-full top-0 left-0 z-50 bg-[#0f172a]/60 backdrop-blur-sm px-6 py-4 flex justify-between items-center border-b border-slate-700">
    <h1 class="text-xl font-bold text-sky-400">{{ $informasi->nama_panggilan ?? 'Kosong' }}</h1>
    <nav class="hidden md:flex gap-6 text-sm text-slate-300">
      <a href="#about" class="hover:text-sky-400">home</a>
      <a href="#skills" class="hover:text-sky-400">Skills</a>
      <a href="#projects" class="hover:text-sky-400">Projects</a>
      <a href="#contact" class="hover:text-sky-400">kontak</a>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="pt-32 pb-20 text-center" id="hero">
    <div data-aos="fade-down">
      <img src="{{ !empty($informasi?->foto) ? asset('image/' . $informasi->foto) : 'https://via.placeholder.com/200' }}" alt="Foto Profil Azzahra" class="mx-auto profile-pic mb-6">
      <h2 class="text-3xl md:text-5xl font-bold glow mb-3">Hallo, saya {{ $informasi->nama_lengkap ?? 'Tanpa Nama' }}</h2>
      <p class="text-slate-300 text-lg md:text-xl max-w-xl mx-auto mb-6">{{ $informasi->pekerjaan ?? 'Tidak bekerja' }}</p>
      <a href="#contact" class="inline-block px-6 py-3 mt-4 bg-sky-400 text-slate-900 font-semibold rounded-full hover:bg-sky-300 transition">Lihat Karya Saya</a>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="py-20 px-6 max-w-4xl mx-auto text-center" data-aos="fade-up">
    <h2 class="text-3xl font-bold mb-4 text-sky-400">Tentang Saya</h2>
   <span class="bg-blue-800 text-white text-sm font-semibold px-3 py-1 rounded-full shadow">{{ $informasi->badge ?? 'Badge Kosong' }}</span>
                            <span class="bg-gray-200 text-gray-800 text-sm font-medium px-3 py-1 rounded-full">{{ $informasi->lokasi ?? 'Lokasi Kosong' }}</span>
                        </div>
                        <p class="text-gray-300 leading-relaxed mb-6">{{ $informasi->deskripsi ?? 'Deskripsi kosong' }}</p>
  </section>

  <!-- Skills -->
  <section id="skills" class="py-20 bg-slate-800 px-6" data-aos="fade-up">
    <div class="max-w-5xl mx-auto text-center">
      <h2 class="text-3xl font-bold text-sky-400 mb-10">Keahlian Saya</h2>
       <div class="flex flex-wrap gap-3">
                            @forelse ($skills as $item)
                                <span class="bg-gray-100 text-gray-700 text-sm font-medium px-4 py-2 rounded-full transition hover:bg-blue-800 hover:text-white">{{ $item->nama ?? 'Tidak ada nama' }}</span>
                            @empty
                                <p class="text-gray-400">Belum ada skill.</p>
                            @endforelse
                        </div>
    </div>
  </section>

  <!-- Projects -->
  <section id="projects" class="py-20 px-6 max-w-6xl mx-auto" data-aos="fade-up">
    <h2 class="text-3xl font-bold text-center text-sky-400 mb-10">Featured Projects</h2>
    <div class="grid md:grid-cols-2 gap-8">
      <div class="bg-slate-700 p-6 rounded-lg shadow-lg hover:shadow-sky-400 transition">
        <img src="https://via.placeholder.com/600x300?text=Project+1" class="rounded mb-4" alt="Project 1">
        <h3 class="text-xl font-semibold mb-2 text-sky-300">Cyber Dashboard</h3>
        <p class="text-slate-300 text-sm">Admin panel with advanced analytics and custom chart integration using React & Tailwind.</p>
      </div>
      <div class="bg-slate-700 p-6 rounded-lg shadow-lg hover:shadow-sky-400 transition">
        <img src="https://via.placeholder.com/600x300?text=Project+2" class="rounded mb-4" alt="Project 2">
        <h3 class="text-xl font-semibold mb-2 text-sky-300">Portfolio Website</h3>
        <p class="text-slate-300 text-sm">Responsive personal portfolio site with dark mode and scroll animations.</p>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="py-20 px-6 bg-slate-900 text-center" data-aos="fade-up">
    <h2 class="text-3xl font-bold mb-4 text-sky-400">Hubungi saya</h2>
    <p class="text-gray-300 mt-6 max-w-xl mx-auto">
                    Tertarik untuk bekerja sama atau berdiskusi? Hubungi saya langsung melalui WhatsApp.
                </p>
                <a href="https://wa.me/{{ $informasi->no_hp ?? 'tidak ada' }}" class="mt-8 inline-block bg-cyan-500 text-white font-bold py-3 px-8 rounded-full hover:bg-cyan-600 transition-transform transform hover:scale-105">Chat via WhatsApp</a>
  </section>

  <!-- Footer -->
  <footer class="py-6 text-center text-sm text-slate-500">
    &copy; 2025 Azzahra.dev • All Rights Reserved
  </footer>

  <!-- Scripts -->
  <script>
    AOS.init({ duration: 1000, once: true });
  </script>
</body>
</html>
