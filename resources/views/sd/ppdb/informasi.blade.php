<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Informasi PPDB | ISLAM NURUL FIRDAUS</title>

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

    {{-- Informasi PPDB --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Informasi SPMB</h3>
                </div>
            </div>
        </div>

        <div class="px-4 mt-10 md:px-10 lg:px-20">
            {{-- informasi ppdb --}}
            <div class="grid w-full grid-cols-1 mx-auto gap-y-10 lg:max-w-screen-lg">
                {{-- card --}}
                @foreach ($data as $d)
                    @if ($d->judul_informasi == "Pembukaan SPMB")
                        <div class="rounded-lg shadow-lg bg-primary rotate-2">
                            <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                                <h5 class="mb-4 text-2xl font-bold tracking-tight text-center text-primary font-outfit">
                                    {{ $d->judul_informasi }}</h5>
                                <p class="text-base leading-relaxed text-justify text-neutral font-outfit">
                                    {!! $d->isi_informasi !!}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="rounded-lg shadow-lg bg-accent rotate-2">
                            <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                                <h5 class="mb-4 text-2xl font-bold tracking-tight text-center text-accent font-outfit">
                                    {{ $d->judul_informasi }}</h5>
                                <p class="text-base leading-relaxed text-justify text-neutral font-outfit">
                                    {!! $d->isi_informasi !!}
                                </p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            {{-- informasi ppdb --}}
        </div>
    </section>
    {{-- Informasi PPDB --}}

    {{-- footer --}}
      @include('sd.footer.footer')
    {{-- footer --}}
  </body>
</html>
