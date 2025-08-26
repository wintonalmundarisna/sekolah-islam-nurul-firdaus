<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Pengumuman PPDB | ISLAM NURUL FIRDAUS</title>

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
    @include('navbar')
    {{-- navbar --}}

    {{-- pengumuman PPDB --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Pengumuman PPDB</h3>
                </div>
            </div>
        </div>

        <div class="px-4 mt-10 md:px-10 lg:px-20">
            {{-- pengumuman ppdb --}}
            <div class="grid w-full grid-cols-1 mx-auto gap-y-10 lg:max-w-screen-lg">
                <div class="rounded-lg shadow-lg bg-primary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                            <h5 class="mb-4 text-2xl font-semibold tracking-tight text-center text-primary font-outfit">PENGUMUMAN PPDB TAHUN AJARAN 2024-2025</h5>
                            <p class="mb-3 text-base font-bold leading-relaxed text-neutral font-outfit text-start">
                                <i>Assalaamu‘alaikum Warahmatullahi Wabarakaatuh</i>
                            </p>
                            <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Alhamdulillah segala puji hanya milik Allah SWT. Shalawat dan salam selalu tercurahkan kepada utusan dan hamba Allah yaitu Nabi Muhammad SAW.</p>
                            <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Panitia Penerimaan Peserta Didik Baru (PPDB) Sekolah Dasar Islam Terpadu SD ISLAM NURUL FIRDAUS Tahun Ajaran 2024-2025, berdasarkan hasil Tes Kemampuan Dasar, Tes Kematangan Belajar dan Wawancara Orang Tua/Wali dengan sekolah yang diselenggarakan pada setiap periode pendaftaran menghasilkan keputusan sebagai berikut :</p>
                            <div class="space-y-3">
                                @php
                                    $count = 1;
                                    @endphp
                                    @foreach ($data as $d)
                                    {{-- @php
                                    dd($count);
                                    @endphp --}}
                                    @if ($count % 2 == 0)
                                    <a href={{ url('/show-pdf/'.$d->id) }} target="_blank" class="w-full text-sm text-background btn bg-secondary hover:bg-secondary md:text-base font-outfit">
                                        {{ $d->judul }} <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                    @else
                                    <a href={{ url('/show-pdf/'.$d->id) }} target="_blank" class="w-full text-sm text-background btn bg-accent hover:bg-accent md:text-base font-outfit">
                                        {{ $d->judul }} <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                    @endif
                                    @php
                                    $count++;
                                    @endphp
                                @endforeach
                            </div>
                            <p class="mt-3 mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">
                                Keputusan Panitia PPDB dan Dewan Guru SD ISLAM NURUL FIRDAUS ini tidak dapat diganggu gugat.
                            </p>
                            <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Demikian pengumuman kelulusan ini kami sampaikan, untuk dapat di maklumi.</p>
                            <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Terimakasih, alhamdulillah jaza kumullahu khoiro</p>
                            <p class="mb-3 text-base font-bold leading-relaxed text-neutral text-start font-outfit">
                                <i>Wassalamu‘alaikum Warahmatullahi Wabarakaatuh</i>
                            </p>
                    </div>
                </div>
            {{-- pengumuman ppdb --}}
        </div>
    </section>
    {{-- pengumuman PPDB --}}

    {{-- footer --}}
      @include('footer')
    {{-- footer --}}

    {{-- AOS --}}
      <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
      <script>
        AOS.init();
      </script>
  </body>
</html>
