<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<<<<<<< HEAD
        <title>Form Online PPDB | ISLAM NURUL FIRDAUS</title>
=======
        <title>Form Online PPDB | SD ISLAM NURUL FIRDAUS</title>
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

    {{-- form online PPDB --}}
<<<<<<< HEAD
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Form Online PPDB</h3>
                </div>
            </div>
        </div>

        <div class="px-4 mt-10 md:px-10 lg:px-20">
            {{-- form online ppdb --}}
            <div class="grid w-full grid-cols-1 mx-auto gap-y-10 lg:max-w-screen-lg">
                <div class="rounded-lg shadow-lg bg-secondary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-4 text-xl font-semibold tracking-tight text-center text-secondary font-outfit">Formulir Pendaftaran PPDB ISLAM NURUL FIRDAUS Online bisa diakses melalui link di bawah ini.</h5>
                        <p class="font-normal text-colorprimaryblack font-outfit">
                            <a href="https://docs.google.com/forms/d/e/1FAIpQLScBWtq6WvsSDI1-h_zRex5o4nKOiKnJ1LkRt0Him1qvmc4qsg/viewform?usp=sf_link" target="_blank" class="w-full">
                                <button class="w-full text-base text-white btn bg-secondary hover:bg-secondary font-outfit">Daftar Sekarang</button>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
            {{-- form online ppdb --}}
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
              class="text-2xl font-bold text-center lg:text-3xl text-colorprimarytosca font-outfit">Form Online PPDB</h1>
          <img data-aos="fade-left"
              data-aos-delay="30"
              data-aos-duration="500"
              data-aos-easing="ease-in-out"
              data-aos-mirror="true"
              data-aos-once="false"
              data-aos-anchor-placement="top-center" 
              src="/assets/illustrasi02.png" alt="illustrasi"class="w-6">
        </div>
        {{-- form online ppdb --}}
        <div class="border w-full md:w-3/4 mx-auto mt-3">
          <div class="card bg-base-100 w-auto shadow-xl relative">
            <div class="card-body">
              <h2 class="card-title text-lg py-2 font-outfit text-colorprimarytosca">Formulir Pendaftaran PPDB SD ISLAM NURUL FIRDAUS Online bisa diakses melalui link di bawah ini.</h2>
              <div class="card-actions justify-start">
                <a href="https://docs.google.com/forms/d/e/1FAIpQLScBWtq6WvsSDI1-h_zRex5o4nKOiKnJ1LkRt0Him1qvmc4qsg/viewform?usp=sf_link" target="_blank" class="w-full">
                  <button class="btn bg-colorsecondgreen hover:bg-green-700 text-white w-full text-base font-outfit">Daftar Sekarang</button>
                </a>
              </div>
            </div>
            <img src="/assets/illustrasi04.png" alt="illustrasi" class="absolute -top-7 right-0 w-10">
          </div>
        </div>
        {{-- form online ppdb --}}
      </div>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
    </section>
    {{-- form online PPDB --}}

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
