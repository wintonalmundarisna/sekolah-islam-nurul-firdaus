<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<<<<<<< HEAD
    <title>Gallery | ISLAM NURUL FIRDAUS</title>
=======
    <title>Gallery | SD ISLAM NURUL FIRDAUS</title>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06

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

<<<<<<< HEAD
    <!-- favicon -->
    <link rel="icon" type="image/svg+xml" href="/assets/fav-icon.png">
=======
    {{-- AOS --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- favicon -->
    <link rel="icon" type="image/svg+xml" href="/assets/icon.png">
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06

    {{-- Flowbite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Javascript --}}
    {{-- @vite(['resources/js/index.js'])

    @vite('resources/css/app.css') --}}
</head>

<body>
    {{-- navbar --}}
    @include('navbar')
    {{-- navbar --}}

    {{-- gallery --}}
<<<<<<< HEAD
    <section class="mb-20">
        @if (@isset($data))
            <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
                <div class="w-full px-4 md:px-10 lg:px-20">
                    <div class="flex flex-col items-center justify-center gap-3 pb-10">
                        <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                        <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">{{ $tema }} Sekolah</h3>
                    </div>
                </div>
            </div>

            {{-- gallery --}}
            <div class="w-full px-4 mt-10 md:px-10 lg:px-20">
                <div class="flex items-center justify-center w-full mb-10">
                    <div class="flex w-full gap-3 overflow-y-auto no-scrollbar">
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="field_trips">
                            <button class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary" data-category="filed-trip" value="field_trips">Field Trip</button>
=======
    <section class="mt-6 !overflow-hidden lg:mt-10">
        <div class="container">
            @if (@isset($data))
                <div class="flex items-center justify-center gap-2 py-4">
                    <img data-aos="fade-right" data-aos-delay="30" data-aos-duration="500" data-aos-easing="ease-in-out"
                        data-aos-mirror="true" data-aos-once="false" data-aos-anchor-placement="top-center"
                        src="/assets/illustrasi03.png" alt="illustrasi" class="w-6">
                    <h1 data-aos="fade-up" data-aos-delay="30" data-aos-duration="500" data-aos-easing="ease-in-out"
                        data-aos-mirror="true" data-aos-once="false" data-aos-anchor-placement="top-center"
                        class="text-2xl font-bold text-center lg:text-3xl text-colorprimarytosca font-outfit">
                        {{ $tema }}
                        Sekolah
                    </h1>
                    <img data-aos="fade-left" data-aos-delay="30" data-aos-duration="500" data-aos-easing="ease-in-out"
                        data-aos-mirror="true" data-aos-once="false" data-aos-anchor-placement="top-center"
                        src="/assets/illustrasi02.png" alt="illustrasi"class="w-6">
                </div>
                {{-- gallery --}}
                <div class="flex items-center justify-between w-full py-4 md:py-8">
                    <div class="flex w-full gap-3 overflow-y-auto no-scrollbar">
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="field_trips">
                            <button class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap" data-category="filed-trip" value="field_trips">Field Trip</button>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="rakers">
                            <button
<<<<<<< HEAD
                                class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary"
=======
                                class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap"
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                                data-category="rakers" value="rakers">Kegiatan Raker</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="market_days">
                            <button
<<<<<<< HEAD
                                class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary"
=======
                                class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap"
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                                data-category="market-day" value="market_days">Market Day</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="mpls">
                            <button
<<<<<<< HEAD
                                class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary"
=======
                                class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap"
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                                data-category="mpls-peserta-didik-baru" value="mpls">MPLS Peserta Didik Baru</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="munaqosyahs">
                            <button
<<<<<<< HEAD
                                class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary"
=======
                                class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap"
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                                data-category="munaqosyah" value="munaqosyahs">Munaqosyah</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="parentings">
                            <button
<<<<<<< HEAD
                                class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary"
=======
                                class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap"
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                                data-category="parenting" value="parentings">Parenting</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="perkajum_persaris">
                            <button
<<<<<<< HEAD
                                class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary"
=======
                                class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap"
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                                data-category="perkajum-dan-persari" value="perkajum_persaris">Perkajum Dan
                                Persari</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="pesantren_kilats">
                            <button
<<<<<<< HEAD
                                class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary"
=======
                                class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap"
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                                data-category="pesantren-kilat" value="pesantren_kilats">Pesantren Kilat</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="kurbans">
                            <button
<<<<<<< HEAD
                                class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary"
=======
                                class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap"
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                                data-category="qurban" value="kurbans">Qurban</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="workshops">
                            <button
<<<<<<< HEAD
                                class="bg-secondary btn btn-active rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit text-background category-link active whitespace-nowrap hover:bg-secondary"
=======
                                class="text-white hover:text-colorprimarytosca btn font-outfit bg-colorprimarytosca category-link active whitespace-nowrap"
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                                data-category="upgrading-dan-workshop-guru" value="workshops">Upgrading Dan Workshop
                                Guru</button>
                        </form>
                    </div>
                </div>
<<<<<<< HEAD
            </div>
        @endif

        <div class="px-4 md:px-10 lg:px-20">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($data as $d)
                    {{-- card all --}}
                    <div class="w-full rounded-lg shadow-lg bg-secondary rotate-2" data-category="filed-trip">
                        <div class="p-4 rounded-lg bg-background -rotate-2">
                            <a class="relative flex items-center justify-center cursor-default bg-cover bg-no-repeat bg-center overflow-hidden h-[150px]">
                                {{-- Cek apakah file adalah gambar atau video --}}
                                @php
                                    $fileExtension = pathinfo($d->dokumentasi, PATHINFO_EXTENSION);
                                    $isImage = in_array($fileExtension, ['JPG', 'JPEG', 'PNG', 'GIF', 'WEBP', 'jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    $isVideo = in_array($fileExtension, ['MP4', 'MOV', 'AVI', 'MKV', 'WEBM', 'mp4', 'mov', 'avi', 'mkv', 'webm']);
                                @endphp
                                @if ($isImage)
                                    {{-- Jika file adalah gambar --}}
                                    <img class="w-full overflow-hidden bg-center bg-no-repeat bg-cover rounded-lg"
                                        src="{{ asset('storage/' . $d->dokumentasi) }}"
                                        alt="foto {{ $d->judul }}" />
                                @elseif ($isVideo)
                                    {{-- Jika file adalah video --}}
                                    <video class="w-full rounded-lg" controls>
                                        <source src="{{ asset('storage/' . $d->dokumentasi) }}" type="video/{{ $fileExtension }}">
                                        Your browser does not support the video tag.
                                    </video>
                                @endif
                                {{-- <img class="w-full overflow-hidden bg-center bg-no-repeat bg-cover rounded-t-lg" src="{{ asset('storage/' . $d->dokumentasi) }}"
                                    alt="foto {{ $d->judul }}" /> --}}
                            </a>
                            <h1 class="mt-3 text-sm font-semibold tracking-tight text-start md:text-lg text-secondary font-outfit">{{ $d->judul }}</h1>
                        </div>
                    </div>
                    {{-- card all --}}
                @endforeach

            </div>
        </div>
    </section>
    {{-- gallery --}}
=======
            @endif
        <div class="grid grid-cols-2 gap-5 md:grid-cols-4">
            @foreach ($data as $d)
                {{-- card all --}}
                <div class="max-w-sm py-4 rounded-lg card" data-category="filed-trip">
                    <div class="bg-white rounded-md">
                        <a class="relative flex items-center justify-center cursor-default bg-cover bg-no-repeat bg-center overflow-hidden h-[150px]">
                            {{-- Cek apakah file adalah gambar atau video --}}
                            @php
                                $fileExtension = pathinfo($d->dokumentasi, PATHINFO_EXTENSION);
                                $isImage = in_array($fileExtension, ['JPG', 'JPEG', 'PNG', 'GIF', 'WEBP', 'jpg', 'jpeg', 'png', 'gif', 'webp']);
                                $isVideo = in_array($fileExtension, ['MP4', 'MOV', 'AVI', 'MKV', 'WEBM', 'mp4', 'mov', 'avi', 'mkv', 'webm']);
                            @endphp
                            @if ($isImage)
                                {{-- Jika file adalah gambar --}}
                                <img class="w-full overflow-hidden bg-center bg-no-repeat bg-cover rounded-t-lg"
                                    src="{{ asset('storage/' . $d->dokumentasi) }}"
                                    alt="foto {{ $d->judul }}" />
                            @elseif ($isVideo)
                                {{-- Jika file adalah video --}}
                                <video class="w-full rounded-t-lg" controls>
                                    <source src="{{ asset('storage/' . $d->dokumentasi) }}" type="video/{{ $fileExtension }}">
                                    Your browser does not support the video tag.
                                </video>
                            @endif
                            {{-- <img class="w-full overflow-hidden bg-center bg-no-repeat bg-cover rounded-t-lg" src="{{ asset('storage/' . $d->dokumentasi) }}"
                                alt="foto {{ $d->judul }}" /> --}}
                            <img class="absolute bottom-0 w-full" src="/assets/aksesoris-2.png" alt="wave">
                            <img class="absolute top-0 w-full" src="/assets/aksesoris-1.png" alt="wave">
                        </a>
                        <h1 class="text-sm font-semibold tracking-tight text-start md:text-lg text-colorprimaryblack font-outfit">{{ $d->judul }}</h1>
                    </div>
                </div>
                {{-- card all --}}
            @endforeach
            
        </div>
        {{-- gallerty --}}
        </div>
    </section>
    {{-- gallerty --}}
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06

    {{-- footer --}}
    @include('footer')
    {{-- footer --}}
<<<<<<< HEAD
=======

    {{-- AOS --}}
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
</body>

</html>
