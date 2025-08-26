<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<<<<<<< HEAD
        <title>Program Semester | ISLAM NURUL FIRDAUS</title>
=======
        <title>Program Semester | SD ISLAM NURUL FIRDAUS</title>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06

        {{-- font outfit --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

        {{-- font titan one --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Titan+One&display=swap" rel="stylesheet">
<<<<<<< HEAD

        <!-- fontawesome -->
        <link rel="stylesheet" href="/fontawesome/css/all.min.css" />

        <!-- favicon -->
        <link rel="icon" type="image/svg+xml" href="/assets/fav-icon.png">
=======
        
        <!-- fontawesome -->
        <link rel="stylesheet" href="/fontawesome/css/all.min.css" />

        {{-- AOS --}}
        <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

        <!-- favicon -->
        <link rel="icon" type="image/svg+xml" href="/assets/icon.png">
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06

        {{-- Flowbite --}}
        @vite(['resources/css/app.css','resources/js/app.js'])

    @vite('resources/css/app.css')
  </head>

  <body>
    {{-- navbar --}}
    @include('navbar')
    {{-- navbar --}}

    {{-- Program Semester --}}
<<<<<<< HEAD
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
=======
    <section class="mt-6 !overflow-hidden lg:mt-10">
      <div class="container">
        <div class="flex items-center justify-center gap-2 py-4">
          <img data-aos="fade-right"
              data-aos-delay="30"
              data-aos-duration="500"
              data-aos-easing="ease-in-out"
              data-aos-mirror="true"
              data-aos-once="false"
              data-aos-anchor-placement="top-center" 
              src="/assets/illustrasi03.png" alt="illustrasi" class="w-6">
          <h1 data-aos="fade-up"
              data-aos-delay="30"
              data-aos-duration="500"
              data-aos-easing="ease-in-out"
              data-aos-mirror="true"
              data-aos-once="false"
              data-aos-anchor-placement="top-center" 
              class="text-2xl font-bold text-center lg:text-3xl text-colorprimarytosca font-outfit">Program Semester</h1>
          <img data-aos="fade-left"
              data-aos-delay="30"
              data-aos-duration="500"
              data-aos-easing="ease-in-out"
              data-aos-mirror="true"
              data-aos-once="false"
              data-aos-anchor-placement="top-center" 
              src="/assets/illustrasi02.png" alt="illustrasi"class="w-6">
        </div>
        {{-- Grid --}}
        <div class="grid grid-cols-2 gap-5 lg:grid-cols-4 md:grid-cols-3">
          @foreach ($data as $d)
            {{-- card --}}
            <div data-aos="fade-up"
                data-aos-delay="40"
                data-aos-duration="500"
                data-aos-easing="ease-in-out"
                data-aos-mirror="true"
                data-aos-once="false"
                data-aos-anchor-placement="top-center"
                class="max-w-sm py-4 rounded-lg">
                <div class="rounded-md bg-colorsecondorangemuda">
                  <a href="#" class="relative flex items-center justify-center">
                    <img class="w-full rounded-t-lg" src="{{ asset('storage/'.$d->foto) }}" alt="foto-ujian"/>
                    <img class="absolute bottom-0 w-full" src="/assets/wave-card.png" alt="wave">
                  </a>
                </div>
                <h3 class="text-sm font-bold tracking-tight md:text-lg text-colorprimaryblack font-outfit ">{{ $d->judul }}</h3>
              </div>
              {{-- card --}}
          @endforeach
        </div>
        {{-- grid --}}
      </div>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
    </section>
    {{-- Program Semester --}}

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
