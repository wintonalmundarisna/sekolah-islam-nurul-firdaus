<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<<<<<<< HEAD
        <title>Informasi PPDB | ISLAM NURUL FIRDAUS</title>
=======
        <title>Informasi PPDB | SD ISLAM NURUL FIRDAUS</title>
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

    {{-- Informasi PPDB --}}
<<<<<<< HEAD
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Informasi PPDB</h3>
                </div>
            </div>
        </div>

        <div class="px-4 mt-10 md:px-10 lg:px-20">
            {{-- informasi ppdb --}}
            <div class="grid w-full grid-cols-1 mx-auto gap-y-10 lg:max-w-screen-lg">
                {{-- card --}}
                <div class="rounded-lg shadow-lg bg-primary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        @foreach ($data as $d)
                            @if ($d->is_active)
                            <h5 class="mb-4 text-2xl font-bold tracking-tight text-center text-primary font-outfit">{{ $d->judul_informasi }}</h5>
                            <p class="text-base leading-relaxed text-justify text-neutral font-outfit">
                                {!! $d->isi_informasi !!}
                            </p>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            {{-- informasi ppdb --}}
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
              class="text-2xl font-bold text-center lg:text-3xl text-colorprimarytosca font-outfit">Informasi PPDB</h1>
          <img data-aos="fade-left"
              data-aos-delay="30"
              data-aos-duration="500"
              data-aos-easing="ease-in-out"
              data-aos-mirror="true"
              data-aos-once="false"
              data-aos-anchor-placement="top-center" 
              src="/assets/illustrasi02.png" alt="illustrasi"class="w-6">
        </div>
        {{-- informasi ppdb --}}
        <div class="relative grid w-full grid-cols-1 gap-3 p-4 mx-auto mt-3 border rounded-lg md:w-3/4 bg-colorprimarywhite drop-shadow-xl">
          @foreach ($data as $d)
            @if ($d->is_active)  
              <h4 class="text-2xl font-semibold text-center text-colorprimarytosca font-outfit">{{ $d->judul_informasi }}</h4>
              <p class="text-lg font-semibold leading-7 tracking-tight text-colorprimaryblack font-outfit">
                {!! $d->isi_informasi !!}
              </p>
            @endif
          @endforeach
          <img src="/assets/illustrasi05.png" alt="illustrasi" class="absolute w-12 -top-7 -right-2">
        </div>
        {{-- informasi ppdb --}}
      </div>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
    </section>
    {{-- Informasi PPDB --}}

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
