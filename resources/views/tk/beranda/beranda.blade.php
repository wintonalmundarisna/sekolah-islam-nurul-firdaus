<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>ISLAM NURUL FIRDAUS</title>

        {{-- font outfit --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

        {{-- font titan one --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Titan+One&display=swap" rel="stylesheet">

        <!-- fontawesome -->
        <link rel="stylesheet" href="/fontawesome/css/all.min.css" />

        <!-- favicon -->
        <link rel="icon" type="image/svg+xml" href="/assets/fav-icon.png">

        {{-- Flowbite --}}
        @vite(['resources/css/app.css','resources/js/app.js'])

    @vite('resources/css/app.css')
  </head>

  <body>
    {{-- navbar --}}
    @include('tk.navbar.navbar')
    {{-- navbar --}}

    {{-- hero --}}
    <section class="relative overflow-hidden bg-green-500">
        {{-- aksesoris --}}
        <img src="/assets/sun-vector.svg" alt="aksesoris" class="absolute left-0 w-40 rotate-180 -top-10 opacity-30">
        {{-- aksesoris --}}

        <div class="container px-4 pt-5 mx-auto lg:pt-10 md:px-10 lg:px-20">
            <div class="flex flex-col items-center gap-10 lg:flex-row">

            <!-- Text Content -->
            <div class="w-full mt-4 text-center lg:w-2/5 lg:text-left">
                <h1 class="text-4xl font-bold text-white md:text-5xl font-outfit">
                    Belajar Sambil <br/>Bermain, Tumbuh dengan <span class="text-accent">Akhlak</span> <br/>Mulia
                </h1>
                <p class="mt-6 leading-relaxed text-justify md:text-lg text-white/90 text-md font-outfit">
                Sekolah Islami yang menghadirkan lingkungan belajar penuh kasih sayang.
                Anak-anak tumbuh menjadi pribadi cerdas, berakhlak mulia, dan siap menghadapi masa depan
                dengan cahaya Al-Qur’an dan ilmu pengetahuan.
                </p>

                <!-- CTA Button -->
                <div class="mt-8 text-start">
                    <a href="#" class="rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-accent text-background hover:bg-accent">Daftar Sekarang</a>
                </div>
            </div>

            <!-- Image -->
            <div class="relative w-full md:w-3/5">
                <img src="../../assets/child-photo.png"
                    alt="Anak Belajar Islami"
                    class="relative z-10 w-full mx-auto lg:mx-0">
            </div>
            </div>
        </div>
    </section>
    {{-- hero --}}

    {{-- kenapa inf --}}
    <section class="lg:mt-8 mt-6 !overflow-hidden relative py-10 bg-background">
        {{-- aksesoris --}}
        <img src="/assets/sun-vector.svg" alt="aksesoris" class="absolute right-0 w-40 rotate-180 -top-10 opacity-30">
        {{-- aksesoris --}}

      <div class="px-4 md:px-10 lg:px-20">
            <div class="flex items-center justify-center gap-2 mb-6">
                <img src="/assets/illustrasi_01.png" alt="illustrasi" class="w-10">
                <h1 class="text-2xl font-bold text-center lg:text-3xl text-secondary font-outfit">Kenapa Islam Nurul Firdaus?</h1>
                <img src="/assets/illustrasi_02.png" alt="illustrasi"class="w-10">
            </div>

            <div class="grid grid-cols-1 gap-6 mt-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="bg-[#FFF7DA] rounded-lg p-4">
                    <div class="flex justify-center w-full">
                        <img src="../../assets/tk-image-3.png" alt="image-tk" class="w-1/4">
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-semibold text-center text-neutral font-outfit">Pembiasaan Islami</h4>
                        <p class="text-sm text-center text-neutral font-outfit">(Doa, Sholat Dhuha, Hafalan Juz Amma)</p>
                    </div>
                </div>
                <div class="bg-[#FFF7DA] rounded-lg p-4">
                    <div class="flex justify-center w-full">
                        <img src="../../assets/tk-image-1.png" alt="image-tk" class="w-1/4">
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-semibold text-center text-neutral font-outfit">Belajar Kreatif</h4>
                        <p class="text-sm text-center text-neutral font-outfit">(Seni, motorik, eksperimen sederhana)</p>
                    </div>
                </div>
                <div class="bg-[#FFF7DA] rounded-lg p-4">
                    <div class="flex justify-center w-full">
                        <img src="../../assets/tk-image-2.png" alt="image-tk" class="w-1/4">
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-semibold text-center text-neutral font-outfit">Guru Sabar & Teladan Akhlak</h4>
                    </div>
                </div>
                <div class="bg-[#FFF7DA] rounded-lg p-4">
                    <div class="flex justify-center w-full">
                        <img src="../../assets/tk-image-4.png" alt="image-tk" class="w-1/4">
                    </div>
                    <div class="p-6">
                        <h4 class="text-2xl font-semibold text-center text-neutral font-outfit">Fasilitas Aman & Nyaman</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- kenapa inf --}}

    {{-- Kurikulum TK --}}
    <section class="mt-6 lg:mt-20 !overflow-hidden py-10">
        <div class="px-4 md:px-10 lg:px-20">
            <div class="flex items-center justify-center gap-2 mb-6">
                <img src="/assets/illustrasi_01.png" alt="illustrasi" class="w-10">
                <h1 class="text-2xl font-bold text-center lg:text-3xl text-secondary font-outfit">Kurikulum Islam Nurul Firdaus</h1>
                <img src="/assets/illustrasi_02.png" alt="illustrasi"class="w-10">
            </div>
            <div class="flex flex-col-reverse items-center justify-center gap-10 lg:flex-row">
              <div class="w-full lg:w-1/2">
                <div class="rounded-lg shadow-lg bg-primary rotate-2">
                    <div class="p-6 bg-white rounded-lg shadow-lg -rotate-2">
                        <div class="w-full mx-auto mt-4">
                            {{-- @foreach ($data as $d) --}}
                            <div tabindex="0" class="mb-2 border collapse border-secondary collapse-arrow">
                                <div class="text-base font-medium md:text-xl collapse-title font-outfit text-primary">
                                    {{-- {{ $d->materi }} --}} Test
                                </div>
                                <div class="collapse-content font-outfit text-secondary">
                                <ul class="space-y-2 text-base md:text-base">
                                    <li class="space-y-2 text-base text-neutral md:text-base">
                                    {{-- {!!$d->penjabaran_materi!!} --}}
                                    test
                                    </li>
                                </ul>
                                </div>
                            </div>
                            {{-- @endforeach () --}}
                        </div>
                    </div>
                </div>
              </div>
              <div class="w-full lg:w-1/2">
                <img src="/assets/image-kurikulum.png" alt="kurikulum" class="object-contain w-full mx-auto bg-center bg-no-repeat">
              </div>
            </div>
        </div>
    </section>
    {{-- Kurikulum TK --}}

    {{-- sambutan kepsek --}}
    <section class="mt-6 lg:mt-20 !overflow-hidden py-10">
      <div class="px-4 md:px-10 lg:px-20">
        <div class="flex items-center justify-center gap-2 mb-6">
          <img src="/assets/illustrasi_01.png" alt="illustrasi" class="w-10">
          <h1 class="text-2xl font-bold text-center lg:text-3xl text-secondary font-outfit">Kepala Sekolah</h1>
          <img src="/assets/illustrasi_02.png" alt="illustrasi" class="w-10">
        </div>

        <div class="flex flex-col items-center justify-center gap-10 lg:flex-row">
            <div class="w-full lg:w-1/2">
                <img src="/assets/image-kepsek.png" alt="kepsek" class="w-full mx-auto md:w-3/4 lg:mx-0">
            </div>
            <div class="w-full lg:w-1/2">
                <div class="rounded-lg shadow-lg bg-accent rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h3 class="mb-3 text-xl font-bold text-accent font-outfit lg:text-left lg:mt-0">SAMBUTAN KEPALA SEKOLAH <br> <span class="text-primary">ISLAM</span> <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h3>
                        <p class="mb-3 font-bold text-primary">Syukron Hidayatullah, S.Pd.</p>
                        <p class="text-base leading-relaxed text-justify text-neutral font-outfit">Bismillahirrohmanirrohiim…</p>
                        <p class="mb-3 text-base font-bold leading-relaxed text-neutral font-outfit text-start"><i>Assalamu’alaikum warohmatullahi wabarokatuh</i></p>
                        <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Selamat datang di Website sekolah kami SD Islam Nurul Firdaus yang saya tujukan untuk seluruh unsur pimpinan, guru, karyawan dan siswa serta khalayak umum.</p>
                        <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Alhamdulillahi rabbil ‘alamiin, puji syukur marilah kita panjatkan kepada Tuhan Yang Maha Esa yang telah memberikan limpahan rahmat, nikmat, dan karuniaNya sehingga saya mampu menuliskan kata sambutan Kepala Sekolah dalam rangka penerbitan webs...</p>
                        <div class="mt-6">
                            <a href="/sd/sambutanKepsek/sambutan-kepsek" class="rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-accent text-background hover:bg-accent">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </section>
    {{-- sambutan kepsek --}}

    {{-- selayang pandang --}}
    <section class="mt-6 lg:mt-20 !overflow-hidden bg-background py-10">
      <div class="px-4 md:px-10 lg:px-20">
        <div class="flex items-center justify-center gap-2 mb-6">
          <img src="/assets/illustrasi_01.png" alt="illustrasi" class="w-10">
          <h1 class="text-2xl font-bold text-center lg:text-3xl text-secondary font-outfit">Selayang Pandang</h1>
          <img src="/assets/illustrasi_02.png" alt="illustrasi"class="w-10">
        </div>
        <div class="flex flex-col-reverse items-center justify-center gap-10 lg:flex-row">
          <div class="w-full lg:w-1/2">
            <div class="rounded-lg shadow-lg bg-accent rotate-2">
                <div class="p-6 rounded-lg shadow-lg bg-secondary -rotate-2">
                    <p class="text-base leading-relaxed text-justify text-background font-outfit">
                        Islam Nurul Firdaus merupakan salah satu lembaga pendidikan Tingkat Sekolah Dasar Islam yang berada di bawah naungan Dinas Pendidikan Kota Bekasi. Terletak di Komplek Puri Idaman Jl. Bintara Jaya Raya No. 354 Kel. Bintara Jaya Kec. Bekasi Barat Kota Bekasi. Berdiri sejak tahun 2010 dan telah menghasilkan lulusan berkarakter religius menggunakan kurikulum Diknas, Kurikulum Agama Islam, dan muatan lokal. Sekolah ini menanamkan nilai berbasis karakter dan kreativitas yaitu “Three Best Education; Best Character, Best Moeslem, Best Achievement”, sehingga sekolah ini menjadi pilihan yang tepat untuk  mempersiapkan generasi yang merindukan surga dan siap memimpin dunia sejak dini.
                    </p>
                </div>
            </div>
          </div>
          <div class="w-full lg:w-1/2">
            <img src="/assets/main-image-hero.png" alt="selayang-pandang" class="shadow-lg">
          </div>
        </div>
      </div>
    </section>
    {{-- selayang pandang --}}

    {{-- maps --}}
    <section class="mt-6 lg:mt-20 mb-20 !overflow-hidden">
      <div class="px-4 md:px-10 lg:px-20">
        <div class="flex items-center justify-center gap-2 py-4">
          <img src="/assets/illustrasi_01.png" alt="illustrasi" class="w-10">
          <h1 class="text-2xl font-bold text-center lg:text-3xl text-secondary font-outfit">Lokasi</h1>
          <img src="/assets/illustrasi_02.png" alt="illustrasi"class="w-10">
        </div>
          <div class="grid grid-cols-1 mt-6">
            <div class="relative w-full overflow-hidden rounded-lg h-96">
                <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.134167626985!2d106.9466355!3d-6.2460444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698d7f9f0a5e17%3A0x4218350a367c5ed9!2sSD%20Islam%20Nurul%20Firdaus!5e0!3m2!1sid!2sid!4v1732447089418!5m2!1sid!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded-md"></iframe>
            </div>
          </div>
      </div>
    </section>
    {{-- maps --}}

    {{-- footer --}}
      @include('tk.footer.footer')
    {{-- footer --}}
  </body>
</html>
