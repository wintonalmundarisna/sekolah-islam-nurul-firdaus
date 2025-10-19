<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Informasi SPMB | ISLAM NURUL FIRDAUS</title>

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
            <a class="text-xl btn btn-ghost" href="/">
                <img src="./assets/logo-new.png" alt="sd islam nurul firdaus" width="150" />
            </a>
        </div>
        {{-- <div class="navbar-end">
            <a href="/ppdb-online" target="_blank" class="rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-accent text-background hover:bg-accent">Daftar Sekarang</a>
        </div> --}}
    </div>
    {{-- navbar --}}

    {{-- Informasi PPDB --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Pedaftaran Online SPMB</h3>
                </div>
            </div>
        </div>

        <div class="px-4 mt-10 md:px-10 lg:px-20">
            {{-- etalase ppdb --}}
            <div class="flex flex-col items-center justify-center gap-6 px-4 md:flex-row">
                <div class="w-full">
                    <h2 class="mb-6 text-xl font-semibold text-center md:text-2xl text-accent font-outfit">Jenjang dan Jalur Pendaftaran</h2>
                    <div class="grid gap-4 grid-col-2 md:grid-cols-3">
                        {{-- card 2 --}}
                        <div class="relative w-full h-48 overflow-hidden text-center cursor-pointer md:h-72 rounded-2xl group">
                            <img src="/assets/Bg_Card_Jenjang_Jalur.png" alt="illustrasi" class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-primary to-primary/40">
                                <div class="flex flex-col h-full text-center text-background px-8 !items-center !justify-center">
                                    <h5 class="mb-2 text-2xl font-semibold text-center lg:text-4xl text-background font-outfit">TK</h5>
                                    <p class="text-center text-md lg:text-lg text-background font-outfit">Pendaftaran Untuk Jenjang TK</p>
                                    <a href="/tk/ppdb/form-online" class="mt-6 rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-background text-neutral">Daftar</a>
                                </div>
                            </div>
                        </div>

                        {{-- card 3 --}}
                        <div class="relative w-full h-48 overflow-hidden text-center cursor-pointer md:h-72 rounded-2xl group">
                            <img src="/assets/Bg_Card_Jenjang_Jalur.png" alt="illustrasi" class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-secondary to-secondary/40">
                                <div class="flex flex-col h-full text-center text-background px-8 !items-center !justify-center">
                                    <h5 class="mb-2 text-2xl font-semibold text-center lg:text-4xl text-background font-outfit">SD</h5>
                                    <p class="text-center text-md lg:text-lg text-background font-outfit">Pendaftaran Untuk Jenjang SD</p>
                                    <a href="/sd/ppdb/form-online" class="mt-6 rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-background text-neutral">Daftar</a>
                                </div>
                            </div>
                        </div>

                        {{-- card 4 --}}
                        <div class="relative w-full h-48 overflow-hidden text-center cursor-pointer md:h-72 rounded-2xl group">
                            <img src="/assets/Bg_Card_Jenjang_Jalur.png" alt="illustrasi" class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-threet to-threet/40">
                                <div class="flex flex-col h-full text-center text-background px-8 !items-center !justify-center">
                                    <h5 class="mb-2 text-2xl font-semibold text-center lg:text-4xl text-background font-outfit">SMP</h5>
                                    <p class="text-center text-md lg:text-lg text-background font-outfit">Pendaftaran Untuk Jenjang SMP</p>
                                    <a href="/smp/ppdb/form-online" class="mt-6 rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-background text-neutral">Daftar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- etalase ppdb --}}
        </div>
    </section>
    {{-- Informasi PPDB --}}

    {{-- footer --}}
      @include('footer.footer')
    {{-- footer --}}
  </body>
</html>
