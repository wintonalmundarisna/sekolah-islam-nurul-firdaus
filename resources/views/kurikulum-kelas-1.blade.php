<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<<<<<<< HEAD
        <title>Kurikulum | ISLAM NURUL FIRDAUS</title>
=======
        <title>Kurikulum | SD ISLAM NURUL FIRDAUS</title>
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

    {{-- Kurikulum --}}
<<<<<<< HEAD
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Kurikulum PPK (Pendidikan Penguatan Karakter) Kelas 1</h3>
                </div>
            </div>
        </div>

        <div class="w-full px-4 md:px-10 lg:px-20">
            {{-- Kurikulum --}}
            <div class="w-full mx-auto mt-4 md:w-4/5">
                @foreach ($data as $d)
                <div tabindex="0" class="mb-2 border collapse border-secondary collapse-arrow">
                    <div class="text-sm font-medium md:text-xl collapse-title font-outfit text-primary">{{ $d->materi }}</div>
                    <div class="collapse-content font-outfit text-secondary">
                    <ul class="space-y-2 text-sm md:text-base">
                        <li class="space-y-2 text-sm text-secondary md:text-base">
                        {!!$d->penjabaran_materi!!}
                        </li>
                    </ul>
                    </div>
                </div>
                @endforeach ()
            </div>
            {{-- Kurikulum --}}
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
              class="text-2xl font-bold text-center lg:text-3xl text-colorprimarytosca font-outfit">Kurikulum PPK (Pendidikan Penguatan Karakter) Kelas 1</h1>
          <img data-aos="fade-left"
              data-aos-delay="30"
              data-aos-duration="500"
              data-aos-easing="ease-in-out"
              data-aos-mirror="true"
              data-aos-once="false"
              data-aos-anchor-placement="top-center" 
              src="/assets/illustrasi02.png" alt="illustrasi"class="w-6">
        </div>
        {{-- Kurikulum --}}
        <div class="w-full mx-auto mt-4 md:w-4/5">
          @foreach ($data as $d)
          <div tabindex="0" class="mb-2 border collapse border-base-300 collapse-arrow bg-colorsecondorangemuda">
            <div class="text-sm font-medium md:text-xl collapse-title font-outfit text-colorprimaryorange">{{ $d->materi }}</div>
            <div class="collapse-content font-outfit text-colorprimaryblack">
              <ul class="space-y-2 text-sm md:text-base">
                <li class="space-y-2 text-sm text-colorprimaryblack md:text-base">
                  {!!$d->penjabaran_materi!!}
                </li> 
              </ul>
            </div>
          </div>
          @endforeach ()
        </div>
        {{-- Kurikulum --}}
      </div>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
    </section>
    {{-- Kurikulum --}}

    {{-- footer --}}
<<<<<<< HEAD
        @include('footer')
    {{-- footer --}}
=======
      @include('footer')
    {{-- footer --}}

    {{-- AOS --}}
      <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
      <script>
        AOS.init();
      </script>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
  </body>
</html>
