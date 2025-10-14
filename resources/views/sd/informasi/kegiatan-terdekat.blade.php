<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Kegiatan Terdekat Sekolah | ISLAM NURUL FIRDAUS</title>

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

    {{-- Kegitan terdekat --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Kegiatan Terdekat Sekolah</h3>
                </div>
            </div>
        </div>

        <div class="w-full px-4 mt-10 md:px-10 lg:px-20">
            {{-- Kegitan terdekat --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                {{-- card --}}
                @foreach ($data as $d)
                <div class="w-full rounded-lg shadow-lg bg-secondary rotate-2">
                <div class="p-4 rounded-lg bg-background -rotate-2">
                    <a class="relative flex items-center justify-center cursor-default bg-cover bg-no-repeat bg-center overflow-hidden h-[250px] rounded-lg">
                        <img class="object-cover w-full h-full overflow-hidden bg-center bg-no-repeat bg-cover rounded-lg" src="{{ asset('storage/'. $d->foto_kegiatan) }}" alt="foto-ujian"/>
                    </a>
                    <h3 class="mt-3 text-sm font-bold tracking-tight md:text-lg text-secondary font-outfit ">{{ $d->nama_kegiatan }}</h3>
                    <p class="text-sm text-neutral font-outfit">{{ $d->tanggal_kegiatan }}</p>
                </div>
                </div>
                {{-- card --}}
                @endforeach
            </div>
            {{-- kegiatan terdekat --}}
        </div>
    </section>
    {{-- Kegiatan terdekat --}}

    {{-- footer --}}
      @include('sd.footer.footer')
    {{-- footer --}}
  </body>
</html>
