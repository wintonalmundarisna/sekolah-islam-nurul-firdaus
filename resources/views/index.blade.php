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
    <div class="sticky top-0 z-20 shadow-sm md:px-10 lg:px-20 navbar bg-background">
        <div class="navbar-start">
            <a class="text-xl btn btn-ghost">
                <img src="./assets/logo-new.png" alt="sd islam nurul firdaus" width="150" />
            </a>
        </div>
        <div class="navbar-end">
            <a href="/yayasan/ppdb/ppdb-online" target="_blank" class="rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-accent text-background hover:bg-accent">Daftar Sekarang</a>
        </div>
        </div>
    {{-- navbar --}}

    {{-- content --}}
    <section class="pt-10 pb-10 bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)]" style="background-position: center;">
        <div class="w-full px-4 md:px-10 lg:px-20">
            {{-- hero --}}
            <div class="flex flex-col items-center justify-center gap-10 md:flex-row">
                <div class="w-full text-center md:w-1/2 md:text-left">
                    <h3 class="mb-4 text-xl font-semibold md:pb-3 text-secondary font-outfit">Selamat Datang di Website</h3>
                    <div class="flex flex-col items-center justify-start gap-3 md:flex-row">
                        <img src="/assets/main-image.png" alt="islam nurul firdaus" width="150">
                        <div class="space-y-2">
                            <h1 class="text-4xl font-bold text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span></h1>
                            <h1 class="text-4xl font-bold text-secondary font-outfit">FIRDAUS</h1>
                        </div>
                    </div>
                    <p class="mt-5 text-base text-neutral font-outfit">Mencetak generasi Islam terbaik yang berkarakter luhur, berilmu, dan siap menghadapi tantangan dunia.</p>
                </div>
                <div class="hidden w-1/2 md:block">
                    <img src="/assets/main-image-hero.png" alt="sekolah islam nurul firdaus" class="shadow-lg">
                </div>
            </div>

            {{-- content etalase --}}
            <div class="flex flex-col items-center justify-center gap-6 px-4 mt-10 md:mt-20 md:flex-row">
                <div class="hidden lg:w-1/4 lg:block">
                    <img src="/assets/illustrasi.png" alt="illustrasi">
                </div>
                <div class="w-full lg:w-3/4">
                    <h2 class="mb-6 text-xl font-semibold text-center md:text-left md:text-2xl text-secondary font-outfit">Pendidikan Berbasis Karakter Jenjang  TK, SD, dan SMP.</h2>
                    <div class="grid gap-4 grid-col-2 md:grid-cols-3 lg:grid-cols-4">
                        {{-- card 1 --}}
                        <div class="relative w-full h-48 overflow-hidden text-center cursor-pointer md:h-72 rounded-2xl group">
                            <img src="/assets/Bg_Card_Jenjang_Jalur.png" alt="illustrasi" class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-accent to-accent/40">
                                <div class="flex flex-col h-full text-center text-background px-8 !items-center !justify-center">
                                    <h5 class="mb-2 text-2xl font-semibold text-center lg:text-4xl text-background font-outfit">Yayasan</h5>
                                    <p class="text-center text-md lg:text-lg text-background font-outfit">Informasi tentang Yayasan</p>
                                    <a href="/yayasan/beranda/beranda" class="mt-6 rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-background text-neutral">Lihat Sekarang</a>
                                </div>
                            </div>
                        </div>

                        {{-- card 2 --}}
                        <div class="relative w-full h-48 overflow-hidden text-center cursor-pointer md:h-72 rounded-2xl group">
                            <img src="/assets/Bg_Card_Jenjang_Jalur.png" alt="illustrasi" class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-primary to-primary/40">
                                <div class="flex flex-col h-full text-center text-background px-8 !items-center !justify-center">
                                    <h5 class="mb-2 text-2xl font-semibold text-center lg:text-4xl text-background font-outfit">TK</h5>
                                    <p class="text-center text-md lg:text-lg text-background font-outfit">Informasi tentang TK</p>
                                    <a href="/tk/beranda/beranda" class="mt-6 rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-background text-neutral">Lihat Sekarang</a>
                                </div>
                            </div>
                        </div>

                        {{-- card 3 --}}
                        <div class="relative w-full h-48 overflow-hidden text-center cursor-pointer md:h-72 rounded-2xl group">
                            <img src="/assets/Bg_Card_Jenjang_Jalur.png" alt="illustrasi" class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-secondary to-secondary/40">
                                <div class="flex flex-col h-full text-center text-background px-8 !items-center !justify-center">
                                    <h5 class="mb-2 text-2xl font-semibold text-center lg:text-4xl text-background font-outfit">SD</h5>
                                    <p class="text-center text-md lg:text-lg text-background font-outfit">Informasi tentang SD</p>
                                    <a href="/sd/beranda/beranda" class="mt-6 rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-background text-neutral">Lihat Sekarang</a>
                                </div>
                            </div>
                        </div>

                        {{-- card 4 --}}
                        <div class="relative w-full h-48 overflow-hidden text-center cursor-pointer md:h-72 rounded-2xl group">
                            <img src="/assets/Bg_Card_Jenjang_Jalur.png" alt="illustrasi" class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-threet to-threet/40">
                                <div class="flex flex-col h-full text-center text-background px-8 !items-center !justify-center">
                                    <h5 class="mb-2 text-2xl font-semibold text-center lg:text-4xl text-background font-outfit">SMP</h5>
                                    <p class="text-center text-md lg:text-lg text-background font-outfit">Informasi tentang SMP</p>
                                    <a href="/smp/beranda/beranda" class="mt-6 rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-background text-neutral">Lihat Sekarang</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- content --}}

    {{-- footer --}}
      @include('footer.footer')
    {{-- footer --}}
  </body>
</html>
