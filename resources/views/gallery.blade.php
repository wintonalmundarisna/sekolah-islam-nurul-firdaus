<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gallery | ISLAM NURUL FIRDAUS</title>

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
                    <div class="flex w-full gap-3 overflow-y-auto lg:scroll-m-1">
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="field_trips">
                            <button class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
                            {{ $tema === 'Field Trip'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}" data-category="filed-trip" value="field_trips">Field Trip</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="rakers">
                            <button
                                class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
<<<<<<< HEAD
                                {{ $tema === 'Raker'
                                ? 'bg-secondary text-background hover:bg-secondary'
                                : 'bg-background text-neutral hover:bg-background' }}"
=======
                            {{ $tema === 'Raker'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}"
>>>>>>> frontend
                                data-category="rakers" value="rakers">Kegiatan Raker</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="market_days">
                            <button
                                class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
<<<<<<< HEAD
                                {{ $tema === 'Market Day'
                                ? 'bg-secondary text-background hover:bg-secondary'
                                : 'bg-background text-neutral hover:bg-background' }}"
=======
                            {{ $tema === 'Market Day'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}"
>>>>>>> frontend
                                data-category="market-day" value="market_days">Market Day</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="mpls">
                            <button
                                class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
<<<<<<< HEAD
                                {{ $tema === 'Mpls'
                                ? 'bg-secondary text-background hover:bg-secondary'
                                : 'bg-background text-neutral hover:bg-background' }}"
=======
                            {{ $tema === 'Mpls'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}"
>>>>>>> frontend
                                data-category="mpls-peserta-didik-baru" value="mpls">MPLS Peserta Didik Baru</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="munaqosyahs">
                            <button
                                class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
<<<<<<< HEAD
                                {{ $tema === 'Munaqosyah'
                                ? 'bg-secondary text-background hover:bg-secondary'
                                : 'bg-background text-neutral hover:bg-background' }}"
=======
                            {{ $tema === 'Munaqosyah'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}"
>>>>>>> frontend
                                data-category="munaqosyah" value="munaqosyahs">Munaqosyah</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="parentings">
                            <button
                                class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
<<<<<<< HEAD
                                {{ $tema === 'Parenting'
                                ? 'bg-secondary text-background hover:bg-secondary'
                                : 'bg-background text-neutral hover:bg-background' }}"
=======
                            {{ $tema === 'Parenting'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}"
>>>>>>> frontend
                                data-category="parenting" value="parentings">Parenting</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="perkajum_persaris">
                            <button
                                class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
<<<<<<< HEAD
                                {{ $tema === 'Perkajum Persari'
                                ? 'bg-secondary text-background hover:bg-secondary'
                                : 'bg-background text-neutral hover:bg-background' }}"
=======
                            {{ $tema === 'Perkajum Persari'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}"
>>>>>>> frontend
                                data-category="perkajum-dan-persari" value="perkajum_persaris">Perkajum Dan
                                Persari</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="pesantren_kilats">
                            <button
                                class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
<<<<<<< HEAD
                                {{ $tema === 'Pesantren Kilat'
                                ? 'bg-secondary text-background hover:bg-secondary'
                                : 'bg-background text-neutral hover:bg-background' }}"
=======
                            {{ $tema === 'Pesantren Kilat'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}"
>>>>>>> frontend
                                data-category="pesantren-kilat" value="pesantren_kilats">Pesantren Kilat</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="kurbans">
                            <button
                                class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
<<<<<<< HEAD
                                {{ $tema === 'Kurban'
                                ? 'bg-secondary text-background hover:bg-secondary'
                                : 'bg-background text-neutral hover:bg-background' }}"
=======
                            {{ $tema === 'Kurban'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}"
>>>>>>> frontend
                                data-category="qurban" value="kurbans">Qurban</button>
                        </form>
                        <form action="/gallery" method="get">
                            <input type="hidden" name="kategori" value="workshops">
                            <button
                                class="bg-background btn rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl lg:btn-md font-outfit category-link active whitespace-nowrap
<<<<<<< HEAD
                                {{ $tema === 'Workshop'
                                ? 'bg-secondary text-background hover:bg-secondary'
                                : 'bg-background text-neutral hover:bg-background' }}"
=======
                            {{ $tema === 'Workshop'
                            ? 'bg-secondary text-background hover:bg-secondary'
                            : 'bg-background text-neutral hover:bg-background' }}"
>>>>>>> frontend
                                data-category="upgrading-dan-workshop-guru" value="workshops">Upgrading Dan Workshop
                                Guru</button>
                        </form>
                    </div>
                </div>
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

    {{-- footer --}}
    @include('footer')
    {{-- footer --}}
</body>

</html>
