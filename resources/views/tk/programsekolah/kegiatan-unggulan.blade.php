<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Kegiatan Unggulan | ISLAM NURUL FIRDAUS</title>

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
    @include('tk.navbar.navbar')
    {{-- navbar --}}

    {{-- Kegiatan Tahunan --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Kegiatan Unggulan</h3>
                </div>
            </div>
        </div>

        <div class="w-full px-4 mt-10 md:px-10 lg:px-20">
            <div class="w-full mx-auto lg:max-w-screen-lg">
                <div class="rounded-lg shadow-lg bg-accent rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <ol class="space-y-3 font-normal list-decimal list-inside text-neutral font-outfit">
                            @foreach ($data as $d)
                                <li>{{ $d->nama_program }}</li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Kegiatan Tahunan --}}

    {{-- footer --}}
      @include('tk.footer.footer')
    {{-- footer --}}
  </body>
</html>
