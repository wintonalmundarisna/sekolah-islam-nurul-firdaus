<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Info Tenaga Pendidik | ISLAM NURUL FIRDAUS</title>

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

    {{-- info tenaga pendidik --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Info Pendidik</h3>
                </div>
            </div>
        </div>

        <div class="w-full px-4 mt-10 md:px-10 lg:px-20">
            {{-- grid --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                {{-- card --}}
                @foreach ($data as $d)
                    <div class="w-full rounded-lg shadow-lg bg-accent rotate-2">
                        <div class="rounded-lg bg-background -rotate-2">
                                <div class="overflow-hidden rounded-md">
                                    <div class="flex items-center justify-center h-[250px] overflow-hidden bg-center bg-no-repeat bg-cover cursor-default">
                                        @if (@isset($d->foto))
                                        <img
                                            src="{{ asset('storage/'.$d->foto) }}"
                                            alt="foto-guru"
                                            class="object-cover object-center w-full h-full"
                                        />
                                        @else
                                        <img
                                            src="{{ asset('assets/default-teacher.jpg') }}"
                                            alt="default-foto-guru"
                                            class="object-cover object-center w-full h-full"
                                        />
                                        @endif
                                    </div>
                                </div>
                                <div class="p-3">
                                    <div class="flex items-center justify-between">
                                    <div>
                                        <h5 class="mb-0.5 text-sm font-bold tracking-tight md:text-base text-accent font-outfit line-clamp-1">{{ $d->nama }}</h5>
                                        <p class="text-sm font-normal tracking-tight md:text-md text-secondary font-outfit">{{ $d->jenis_ptk }}</p>
                                    </div>
                                    <a onclick="my_modal_{{ $d->id }}.showModal()" class="px-4 py-2.5 text-md font-medium text-center text-background bg-accent rounded-md">
                                        <i class="cursor-pointer fa-solid fa-address-card"></i>
                                    </a>
                                    {{-- modal --}}
                                    <dialog id="my_modal_{{ $d->id }}" class="modal">
                                        <div class="modal-box">
                                        <form method="dialog">
                                            <button class="absolute btn btn-sm btn-circle btn-ghost right-2 top-2">✕</button>
                                        </form>
                                        <h3 class="mb-2 text-lg font-bold text-center border-b-2 font-outfit text-accent border-accent">Detail Pendidik</h3>
                                        <p class="py-1 font-bold border-b-2 font-outfit text-neutral">Nama : {{ $d->nama }}</p>
                                        <p class="py-1 border-b-2 font-outfit text-neutral">Jabatan : {{ $d->jabatan }}</p>
                                        <p class="py-1 border-b-2 font-outfit text-neutral">Jenis PTK : {{ $d['jenis_ptk'] }}</p>
                                        </div>
                                    </dialog>
                                    {{-- modal --}}
                                    </div>
                                </div>
                        </div>
                    </div>
                @endforeach
                {{-- card --}}
            </div>
            {{-- grid --}}
        </div>
    </section>
    {{-- info tenaga pendidik --}}

    {{-- footer --}}
      @include('tk.footer.footer')
    {{-- footer --}}
  </body>
</html>
