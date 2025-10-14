<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Peserta Didik | ISLAM NURUL FIRDAUS</title>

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

    {{-- AOS --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- favicon -->
    <link rel="icon" type="image/svg+xml" href="/assets/icon.png">

    {{-- Flowbite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @vite('resources/css/app.css')
</head>

<body>
    {{-- navbar --}}
    @include('tk.navbar.navbar')
    {{-- navbar --}}

    {{-- Daftar Peserta Didik --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10"
            style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span
                            class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Daftar Peserta
                        Didik</h3>
                </div>
            </div>
        </div>

        <div class="w-full px-4 mt-10 md:px-10 lg:px-20">
            {{-- daftar peserta didik --}}
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left rtl:text-right table-zebra">
                    <thead class="text-base font-bold uppercase text-background font-outfit bg-secondary">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Nama
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Foto
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Jenis Kelamin
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Tempat Lahir
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Agama
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Rombel Saat Ini
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $d)
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td scope="row"
                                    class="px-6 py-4 font-medium text-neutral font-outfit whitespace-nowrap">
                                    {{ $d->nama }}
                                </td>
                                <td class="px-6 py-4">
                                    @if (@isset($d->foto))
                                        {{-- <img src="{{ asset('private/' . $d->foto) }}" --}}
                                        {{-- class="w-16 max-w-full max-h-full md:w-32" alt="foto-siswa"> --}}

                                        <img src="{{ url('/tk/kesiswaan/daftar-peserta-didik?foto=' . $d->foto) }}"
                                            alt="Foto {{ $d->nama }}" class="w-16 max-w-full max-h-full md:w-32">
                                    @else
                                        <img src="{{ asset('assets/default-teacher.jpg') }}"
                                            class="w-16 max-w-full max-h-full md:w-32" alt="foto-siswa">
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium text-neutral font-outfit whitespace-nowrap">
                                    @if ($d->jk == 'Laki-laki')
                                        Laki-Laki
                                    @else
                                        Perempuan
                                    @endif

                                </td>
                                <td class="px-6 py-4 font-medium text-neutral font-outfit whitespace-nowrap">
                                    {{ $d['tempat-lahir'] }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $d->agama }}
                                </td>
                                <td class="px-6 py-4 font-medium text-neutral font-outfit whitespace-nowrap">
                                    {{ $d['rombel-saat-ini'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- daftar peserta didik --}}
        </div>
    </section>
    {{-- Daftar Peserta Didik --}}

    {{-- footer --}}
    @include('tk.footer.footer')
    {{-- footer --}}
</body>

</html>
