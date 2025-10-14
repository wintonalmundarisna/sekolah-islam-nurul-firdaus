<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Data Sekolah | ISLAM NURUL FIRDAUS</title>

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

    <section class="mb-20">

        {{-- title data sekolah --}}
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Data Sekolah</h3>
                </div>
            </div>
        </div>

        {{-- data sekolah --}}
        <div class="w-full px-4 mt-10 md:px-10 lg:px-20">
            {{-- grid --}}
            <div class="grid grid-cols-1 gap-5 mt-4 lg:mt-8 lg:grid-cols-3">
                {{-- card-1 --}}
                <div class="rounded-lg shadow-lg bg-accent rotate-2 lg:col-span-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <div class="flex flex-col items-center justify-between gap-5 md:flex-row">
                            <img src="/assets/logo-inf.png" alt="illustrasi" class="w-1/4">
                            <div class="grid gap-1">
                                <h5 class="mb-2 text-2xl font-bold tracking-tight text-primary font-outfit text-start">SD ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h5>
                                <p class="text-sm text-colorprimaryblack font-outfit">Komplek Puri Idaman, Jl. Bintara Jaya Raya No. 354 Rt 005/Rw 003, Kel. Bintara Jaya, Kec. Bekasi Barat 17136. Telp : 021-8694 2175</p>
                                <h5 class="mt-2 text-2xl font-bold tracking-tight underline text-start text-secondary font-outfit">Terakreditasi B</h5>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- card-2 --}}
                <div class="rounded-lg shadow-lg bg-secondary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-secondary font-outfit">Data Guru dan Tata Usaha</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h1 class="font-bold tracking-tight text-7xl text-secondary font-outfit">{{ $staff }}</h1>
                            <img src="/assets/illustrasi07.png" alt="illustrasi" class="w-1/4 lg:w-1/2">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- data sekolah --}}

        {{-- data siswa --}}
        {{-- title data siswa --}}
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10 mt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Data Siswa</h3>
                </div>
            </div>
        </div>

        <div class="w-full px-4 md:px-10 lg:px-20">
            {{-- grid --}}
            <div class="grid grid-cols-1 gap-5 mt-4 lg:mt-8 md:grid-cols-2 lg:grid-cols-3">
                {{-- card-1 --}}
                <div class="rounded-lg shadow-lg bg-accent rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-accent font-outfit">Jumlah Siswa Laki-laki</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-accent font-outfit">{{ $siswa_laki }}</h5>
                            <img src="/assets/illustrasi_01.png" alt="illustrasi" class="w-24">
                        </div>
                    </div>
                </div>

                {{-- card-2 --}}
                <div class="rounded-lg shadow-lg bg-secondary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-secondary font-outfit">Jumlah Siswa Perempuan</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-secondary font-outfit">{{ $siswa_perempuan }}</h5>
                            <img src="/assets/illustrasi_02.png" alt="illustrasi" class="w-24">
                        </div>
                    </div>
                </div>
                {{-- card-3 --}}
                <div class="rounded-lg shadow-lg bg-primary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-primary font-outfit">Total Seluruh Siswa</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-primary font-outfit">{{ $semua_siswa }}</h5>
                            <img src="/assets/illustrasi_03.png" alt="illustrasi" class="w-32">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- data siswa --}}

        {{-- data ruangan --}}
        {{-- title data Ruangan --}}
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10 mt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Data Ruangan</h3>
                </div>
            </div>
        </div>
        <div class="w-full px-4 md:px-10 lg:px-20">
            {{-- grid --}}
            <div class="grid grid-cols-1 gap-5 mt-4 lg:mt-8 md:grid-cols-2 lg:grid-cols-3">
                {{-- card-1 --}}
                <div class="rounded-lg shadow-lg bg-accent rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-accent font-outfit">Jumlah Ruang Belajar</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-accent font-outfit">{{ $ruang_belajar }}</h5>
                            <img src="/assets/illustrasi_04.png" alt="illustrasi" class="w-24">
                        </div>
                    </div>
                </div>

                {{-- card-2 --}}
                <div class="rounded-lg shadow-lg bg-secondary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-secondary font-outfit">Jumlah Ruang Guru</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-secondary font-outfit">{{ $ruang_guru }}</h5>
                            <img src="/assets/illustrasi_04.png" alt="illustrasi" class="w-24">
                        </div>
                    </div>
                </div>

                {{-- card-3 --}}
                <div class="rounded-lg shadow-lg bg-primary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-primary font-outfit">Jumlah Ruang Perpustakaan</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-primary font-outfit">{{ $ruang_perpus }}</h5>
                            <img src="/assets/illustrasi_04.png" alt="illustrasi" class="w-24">
                        </div>
                    </div>
                </div>

                {{-- card-4 --}}
                <div class="rounded-lg shadow-lg bg-secondary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-secondary font-outfit">Jumlah Ruang Kepala Sekolah</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-secondary font-outfit">{{ $ruang_kepala_sekolah }}</h5>
                            <img src="/assets/illustrasi_04.png" alt="illustrasi" class="w-24">
                        </div>
                    </div>
                </div>

                {{-- card-5 --}}
                <div class="rounded-lg shadow-lg bg-accent rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-accent font-outfit">Jumlah Ruang UKS</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-accent font-outfit">{{ $ruang_uks }}</h5>
                            <img src="/assets/illustrasi_04.png" alt="illustrasi" class="w-24">
                        </div>
                    </div>
                </div>

                {{-- card-6 --}}
                <div class="rounded-lg shadow-lg bg-primary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-primary font-outfit">Jumlah Ruang Kamar Mandi</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-primary font-outfit">{{ $ruang_kamar_mandi }}</h5>
                            <img src="/assets/illustrasi_04.png" alt="illustrasi" class="w-24">
                        </div>
                    </div>
                </div>

                {{-- card-7 --}}
                <div class="rounded-lg shadow-lg bg-accent rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-xl font-bold tracking-tight lg:text-2xl text-accent font-outfit">Total Jumlah Ruangan</h5>
                        <div class="flex items-center justify-between w-full gap-5">
                            <h5 class="font-bold tracking-tight text-7xl text-accent font-outfit">{{ $total_ruangan }}</h5>
                            <img src="/assets/illustrasi_04.png" alt="illustrasi" class="w-24">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- data ruangan --}}

    </section>
    {{-- data sekolah --}}

    {{-- footer --}}
      @include('sd.footer.footer')
    {{-- footer --}}
  </body>
</html>
