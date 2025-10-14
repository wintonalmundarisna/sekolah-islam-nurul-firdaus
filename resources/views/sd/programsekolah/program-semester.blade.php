<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Program Semester | ISLAM NURUL FIRDAUS</title>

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

    {{-- Program Semester --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Program Semester</h3>
                </div>
            </div>
        </div>

        <div class="w-full px-4 mt-10 md:px-10 lg:px-20">
            <ul class="timeline timeline-vertical">
                @foreach ($data as $i => $d)
                    <li>
                        <hr />
                        {{-- Titik tengah timeline --}}
                        <div class="timeline-middle">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20" fill="currentColor"
                                class="w-5 h-5">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>

                        {{-- Card di kiri / kanan --}}
                        @if ($i % 2 == 0)
                            <div class="timeline-start">
                                <div class="max-w-sm rounded-lg shadow-lg bg-secondary rotate-2">
                                    <div class="p-4 rounded-lg bg-background -rotate-2">
                                        <a href="#" class="relative flex items-center justify-center">
                                            <img class="w-full rounded-t-lg" src="{{ asset('storage/'.$d->foto) }}" alt="foto-ujian"/>
                                        </a>
                                        <h3 class="mt-3 text-sm font-bold tracking-tight md:text-lg text-secondary font-outfit">
                                            {{ $d->judul }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="timeline-end">
                                <div class="max-w-sm rounded-lg shadow-lg bg-secondary rotate-2">
                                    <div class="p-4 rounded-lg bg-background -rotate-2">
                                        <a href="#" class="relative flex items-center justify-center">
                                            <img class="w-full rounded-t-lg" src="{{ asset('storage/'.$d->foto) }}" alt="foto-ujian"/>
                                        </a>
                                        <h3 class="mt-3 text-sm font-bold tracking-tight md:text-lg text-secondary font-outfit">
                                            {{ $d->judul }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
    {{-- Program Semester --}}

    {{-- footer --}}
      @include('sd.footer.footer')
    {{-- footer --}}
  </body>
</html>
