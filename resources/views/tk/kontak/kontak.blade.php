<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kontak Person | ISLAM NURUL FIRDAUS</title>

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
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @vite('resources/css/app.css')

    <style>
        /* CSS untuk popup */
        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .popup-overlay.show {
            display: block;
        }

        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .popup.show {
            display: block;
        }

        .popup h2 {
            margin-top: 0;
            color: #4CAF50;
        }

        .popup p {
            color: #555;
        }

        .popup button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .popup button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    {{-- navbar --}}
    @include('tk.navbar.navbar')
    {{-- navbar --}}

    <!-- Popup sukses -->
    <div class="popup-overlay" id="popup-overlay"></div>
    <div class="popup" id="popup">
        <h2>Sukses!</h2>
        <p>Pesan berhasil dikirimkan.</p> <button onclick="closePopup()">Tutup</button>
    </div>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showPopup();
            });
        </script>
    @endif


    {{-- Kontak Person --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Kontak Person</h3>
                </div>
            </div>
        </div>

        <div class="px-4 mt-10 md:px-10 lg:px-20">
            {{-- form --}}
            <div class="flex flex-col items-center justify-center gap-10 lg:flex-row">
                <div class="w-full lg:w-1/2">
                    <form action="/tk/kontak/pesan" method="post">
                        @csrf
                            <div class="mb-4">
                                <label for="nama"
                                    class="block mb-2 text-base font-medium text-neutral font-outfit">Nama Lengkap</label>
                                <input type="text" id="nama"
                                    class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg"
                                    placeholder="John" name="nama" required />
                            </div>
                            <div class="mb-4">
                                <label for="email"
                                    class="block mb-2 text-base font-medium text-neutral font-outfit">Email</label>
                                <input type="email" id="email"
                                    class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg"
                                    placeholder="John@gmail.com" name="email" required />
                            </div>
                            <div class="mb-4">
                                <label for="judul"
                                    class="block mb-2 text-base font-medium text-neutral font-outfit">Keperluan</label>
                                <input type="text" id="judul"
                                    class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg"
                                    placeholder="Tulisakan keperluan" name="judul" required />
                            </div>
                            <div class="mb-4">
                                <label for="pesan"
                                    class="block mb-2 text-base font-medium text-neutral font-outfit">Pesan
                                    Anda</label>
                                <textarea id="pesan" rows="4" name="pesan"
                                    class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg"
                                    placeholder="Tulisakan pesan anda disini..."></textarea>
                            </div>
                            <button type="submit"
                                class="text-white font-outfit bg-secondary focus:ring-4 focus:outline-none focus:ring-secondary font-medium rounded-lg text-base w-full sm:w-auto px-5 py-2.5 text-center">Kirim
                                Pesan</button>
                    </form>
                </div>

                {{-- informasi kontak --}}
                <div class="w-full lg:w-1/2">
                    <div class="rounded-lg shadow-lg bg-secondary rotate-2">
                        <div class="p-4 rounded-lg shadow-lg bg-background -rotate-2">
                            <h4 class="mb-4 text-2xl font-semibold text-center text-secondary font-outfit">Informasi Kontak
                            </h4>
                            <div class="flex items-center gap-3 mb-3">
                                <i class="text-xl fa-solid fa-map-location-dot text-primary"></i>
                                <p class="text-neutral font-outfit text-normal">Komplek Puri Idaman, Jl. Bintara Jaya
                                    Raya, Kec. Bekasi Barat, Kota Bekasi, Jawa Barat 17136</p>
                            </div>
                            <div class="flex items-center gap-3 mb-3">
                                <i class="text-2xl fa-brands fa-square-whatsapp text-accent"></i>
                                <p class="text-neutral font-outfit text-normal">0813-1302-6012</p>
                            </div>
                            <div class="flex items-center gap-3 mb-3">
                                <i class="text-2xl fa-solid fa-square-phone text-secondary"></i>
                                <p class="text-neutral font-outfit text-normal">021-3029-6957</p>
                            </div>
                            <div class="flex items-center gap-3 mb-3">
                                <i class="text-2xl text-neutral fa-solid fa-square-envelope"></i>
                                <p class="text-neutral font-outfit text-normal">thenurulfirdaus@gmail.com</p>
                            </div>
                            <a href="https://share.google/oqxigiRiKNUYeqbZH" target="_blank">
                                <button class="w-full text-background btn btn-md bg-secondary hover:bg-secondary">
                                    Maps <i class="text-background fa-solid fa-location-dot"></i>
                                </button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Kontak Person --}}

    {{-- footer --}}
    @include('tk.footer.footer')
    {{-- footer --}}

    <script>
        // JavaScript untuk mengontrol popup
        function showPopup() {
            document.getElementById('popup').classList.add('show');
            document.getElementById('popup-overlay').classList.add('show');
        }

        function closePopup() {
            document.getElementById('popup').classList.remove('show');
            document.getElementById('popup-overlay').classList.remove('show');
        }
    </script>
</body>

</html>
