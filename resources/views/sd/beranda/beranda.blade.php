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
                <img src="/assets/Wave-01.png" alt="wave" class="w-full" />
            </div>

            <div class="px-4 lg:px-20 md:px-10">
                <div class="relative">
                    {{-- carousel --}}
                    <div class="carousel w-full rounded-lg lg:h-[700px]">
                        <div id="slide1" class="relative w-full carousel-item">
                            <img
                            src="/assets/image-01.png"
                            class="w-full" />
                            <div class="absolute flex justify-between transform -translate-y-1/2 left-5 right-5 top-1/2">
                            <a href="#slide9" class="btn btn-circle">❮</a>
                            <a href="#slide2" class="btn btn-circle">❯</a>
                            </div>
                        </div>
                        <div id="slide2" class="relative w-full carousel-item">
                            <img
                            src="/assets/image-02.png"
                            class="w-full" />
                            <div class="absolute flex justify-between transform -translate-y-1/2 left-5 right-5 top-1/2">
                            <a href="#slide1" class="btn btn-circle">❮</a>
                            <a href="#slide3" class="btn btn-circle">❯</a>
                            </div>
                        </div>
                        <div id="slide3" class="relative w-full carousel-item">
                            <img
                            src="/assets/image-03.png"
                            class="w-full" />
                            <div class="absolute flex justify-between transform -translate-y-1/2 left-5 right-5 top-1/2">
                            <a href="#slide2" class="btn btn-circle">❮</a>
                            <a href="#slide4" class="btn btn-circle">❯</a>
                            </div>
                        </div>
                        <div id="slide4" class="relative w-full carousel-item">
                            <img
                            src="/assets/image-04.png"
                            class="w-full" />
                            <div class="absolute flex justify-between transform -translate-y-1/2 left-5 right-5 top-1/2">
                            <a href="#slide3" class="btn btn-circle">❮</a>
                            <a href="#slide5" class="btn btn-circle">❯</a>
                            </div>
                        </div>
                        <div id="slide5" class="relative w-full carousel-item">
                            <img
                            src="/assets/image-05.png"
                            class="w-full" />
                            <div class="absolute flex justify-between transform -translate-y-1/2 left-5 right-5 top-1/2">
                            <a href="#slide4" class="btn btn-circle">❮</a>
                            <a href="#slide6" class="btn btn-circle">❯</a>
                            </div>
                        </div>
                        <div id="slide6" class="relative w-full carousel-item">
                            <img
                            src="/assets/image-06.png"
                            class="w-full" />
                            <div class="absolute flex justify-between transform -translate-y-1/2 left-5 right-5 top-1/2">
                            <a href="#slide5" class="btn btn-circle">❮</a>
                            <a href="#slide7" class="btn btn-circle">❯</a>
                            </div>
                        </div>
                        <div id="slide7" class="relative w-full carousel-item">
                            <img
                            src="/assets/image-07.png"
                            class="w-full" />
                            <div class="absolute flex justify-between transform -translate-y-1/2 left-5 right-5 top-1/2">
                            <a href="#slide6" class="btn btn-circle">❮</a>
                            <a href="#slide8" class="btn btn-circle">❯</a>
                            </div>
                        </div>
                        <div id="slide8" class="relative w-full carousel-item">
                            <img
                            src="/assets/image-08.png"
                            class="w-full" />
                            <div class="absolute flex justify-between transform -translate-y-1/2 left-5 right-5 top-1/2">
                            <a href="#slide8" class="btn btn-circle">❮</a>
                            <a href="#slide1" class="btn btn-circle">❯</a>
                            </div>
                        </div>
                        <div id="slide9" class="relative w-full carousel-item">
                            <img
                            src="/assets/image-09.png"
                            class="w-full" />
                            <div class="absolute flex justify-between transform -translate-y-1/2 left-5 right-5 top-1/2">
                            <a href="#slide3" class="btn btn-circle">❮</a>
                            <a href="#slide1" class="btn btn-circle">❯</a>
                            </div>
                        </div>
                    </div>
                    {{-- carousel --}}
                </div>
            </div>

        <!-- Wave bawah -->
        <div class="absolute bottom-0 left-0 w-full">
            <img src="/assets/Wave-02.png" alt="wave" class="w-full" />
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
                <img src="/assets/image-kepsek.png" alt="kepsek" class="w-full mx-auto md:w-1/2 lg:w-svw lg:mx-0">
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
