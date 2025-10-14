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
    @include('sd.navbar.navbar')
    {{-- navbar --}}

    {{-- hero --}}
    <section class="relative overflow-hidden">
            <!-- Wave atas -->
            <div class="absolute top-0 left-0 z-20 w-full">
                <img src="{{ asset('assets/Wave-01.png') }}" alt="wave" class="w-full" />
            </div>

            <div id="indicators-carousel" class="relative z-0 w-full" data-carousel="static">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96 lg:h-[700px]">
                <!-- Item 1 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                    <img src="../../assets/image-01.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="image-carousel">
                </div>
                <!-- Item 2 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="../../assets/image-02.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="image-carousel">
                </div>
                <!-- Item 3 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="../../assets/image-03.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="image-carousel">
                </div>
                <!-- Item 4 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="../../assets/image-04.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="image-carousel">
                </div>
                <!-- Item 5 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="../../assets/image-05.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="image-carousel">
                </div>
                <!-- Item 6 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="../../assets/image-06.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="image-carousel">
                </div>
                <!-- Item 7 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="../../assets/image-07.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="image-carousel">
                </div>
                <!-- Item 8 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="../../assets/image-08.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="image-carousel">
                </div>
                <!-- Item 9 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="../../assets/image-09.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="image-carousel">
                </div>
            </div>
            <!-- Slider indicators -->
            <div class="absolute z-30 flex space-x-3 -translate-x-1/2 rtl:space-x-reverse bottom-5 left-1/2">
                <button type="button" class="w-3 h-3 rounded-full" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></button>
                <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
                <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
                <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 4" data-carousel-slide-to="3"></button>
                <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 5" data-carousel-slide-to="4"></button>
            </div>
            <!-- Slider controls -->
            <button type="button" class="absolute top-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer start-0 group focus:outline-none" data-carousel-prev>
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                    <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                    </svg>
                    <span class="sr-only">Previous</span>
                </span>
            </button>
            <button type="button" class="absolute top-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer end-0 group focus:outline-none" data-carousel-next>
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                    <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <span class="sr-only">Next</span>
                </span>
            </button>
        </div>

        <!-- Wave bawah -->
        <div class="absolute bottom-0 left-0 z-20 w-full">
            <img src="{{ asset('assets/Wave-02.png') }}" alt="wave" class="w-full" />
        </div>
    </section>
    {{-- hero --}}

    {{-- kenapa inf --}}
    <section class="mt-6 lg:mt-20 !overflow-hidden relative py-10 bg-background">
        {{-- aksesoris --}}
        <img src="/assets/sun-vector.svg" alt="aksesoris" class="absolute right-0 w-40 rotate-180 -top-10 opacity-30">
        {{-- aksesoris --}}

      <div class="px-4 md:px-10 lg:px-20">
        <div class="flex items-center justify-center gap-2 mb-6">
          <img src="/assets/illustrasi_01.png" alt="illustrasi" class="w-10">
          <h1 class="text-2xl font-bold text-center lg:text-3xl text-secondary font-outfit">Kenapa Islam Nurul Firdaus?</h1>
          <img src="/assets/illustrasi_02.png" alt="illustrasi"class="w-10">
        </div>

        <div class="flex flex-col-reverse items-center justify-center gap-10 lg:flex-row">
          <div class="w-full lg:w-1/2">
            <div class="rounded-lg shadow-lg bg-secondary rotate-2">
                <div class="relative flex flex-wrap justify-center gap-6 p-6 rounded-lg shadow-lg bg-background -rotate-2">

                <!-- Bubble 1 -->
                <div class="flex items-center justify-center w-40 h-40 text-center text-blue-700 bg-blue-200 rounded-full">
                    <p class="text-lg font-semibold leading-snug font-outfit">
                    Three Best<br>Education
                    </p>
                </div>

                <!-- Bubble 2 -->
                <div class="flex items-center justify-center text-center text-green-700 bg-green-200 rounded-full w-36 h-36">
                    <p class="text-lg font-semibold leading-snug font-outfit">
                    Best Character
                    </p>
                </div>

                <!-- Bubble 3 -->
                <div class="flex items-center justify-center w-32 h-32 text-center text-yellow-700 bg-yellow-200 rounded-full">
                    <p class="text-lg font-semibold leading-snug font-outfit">
                    Best Moeslem
                    </p>
                </div>

                <!-- Bubble 4 -->
                <div class="flex items-center justify-center text-center text-blue-800 bg-blue-300 rounded-full w-36 h-36">
                    <p class="text-lg font-semibold leading-snug font-outfit">
                    Best Achievement
                    </p>
                </div>
                </div>
            </div>
          </div>
          <div class="hidden w-full md:w-1/2 lg:block">
            <img src="/assets/image-why.png" alt="selayang-pandang" class="shadow-lg">
          </div>
        </div>
      </div>

      {{-- aksesoris --}}
       <img src="/assets/ellipse-ivory.svg" alt="aksesoris" class="absolute bottom-0 left-0 rotate-180 w-96 opacity-30">
      {{-- aksesoris --}}
    </section>
    {{-- kenapa inf --}}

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
      @include('sd.footer.footer')
    {{-- footer --}}
  </body>
</html>
