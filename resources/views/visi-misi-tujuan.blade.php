<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Visi Misi dan Tujuan | ISLAM NURUL FIRDAUS</title>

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
    @include('navbar')
    {{-- navbar --}}

    {{-- visi, misi, dan tujuan --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Visi, Misi, dan Tujuan</h3>
                </div>
            </div>
        </div>

        <div class="w-full px-4 mt-10 md:px-10 lg:px-20">
            {{-- content --}}
            <div class="grid w-full grid-cols-1 mx-auto gap-y-10 lg:max-w-screen-lg">
                {{-- card-1 --}}
                <div class="rounded-lg shadow-lg bg-primary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-center text-primary font-outfit">VISI</h5>
                        <p class="font-normal text-colorprimaryblack font-outfit">“Pendidikan Sekolah Dasar Islam yang sesuai Al-Qur`an & As- Sunnah dalam melahirkan generasi yang Akhlaqul karimah, Alim dan Faqih, Mandiri, dan Berprestasi yang terintegrasi dengan Profil Pelajar Pancasila (P3)”</p>
                    </div>
                </div>

                {{-- card-2 --}}
                <div class="rounded-lg shadow-lg bg-accent rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-center text-accent font-outfit">MISI</h5>
                        <ol class="space-y-3 font-normal list-decimal list-inside text-colorprimaryblack font-outfit">
                            <li>Menjadikan anak didik sebagai pecinta Al-Qur`an dan As-Sunnah</li>
                            <li>Menjadikan anak didik sebagai penghafal Al-Quran dan As-Sunnah</li>
                            <li>Menyiapkan anak didik yang shalih berkarakter Al-Qur`an.</li>
                            <li>Menyiapkan anak didik sebagai calon pemimpin yang amanah dan berakhlak mulia.</li>
                            <li>Menyiapkan anak didik yang cerdas, mandiri, berprestasi berkarya demi kemajuan Agama, bangsa dan negara.</li>
                            <li>Menjadikan anak didik menguasai teknologi informasi dan komunikasi berbasis Al-Qur'an.</li>
                            <li>Menjadikan anak didik mampu berbahasa Arab sebagai bahasa Al-Quran dan bahasa Inggris sebagai bahasa Internasional.</li>
                            <li>Melaksanakan Jaminan Pendidikan Prima kepada Peserta Didik untuk mendukung proses pembelajaran</li>
                            <li>Melaksanakan pelatihan bagi guru dalam meningkatkan prestasi dalam upaya pencapaian hasil pendidikan yang berkualitas.</li>
                        </ol>
                    </div>
                </div>

                {{-- card-3 --}}
                <div class="rounded-lg shadow-lg bg-secondary rotate-2">
                    <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-center text-secondary font-outfit">TUJUAN</h5>
                        <ol class="space-y-3 font-normal list-decimal list-inside text-colorprimaryblack font-outfit">
                            <li>Menciptakan Siswa yang Shaleh Mandiri Dan Berprestasi.</li>
                            <li>Mengoptimalkan sarana prasana sekolah untuk mecapai keberhasilan dalam belajar.</li>
                            <li>Pemanfaatan digitalisasi untuk menunjang keberhasilan guru dalam mentrasfer ilmu.</li>
                            <li>Membentuk peserta didik yang taat dan tepat waktu melaksanakan ibadah.</li>
                            <li>Menumbuhkan sikap percaya diri dan berjiwa satria.</li>
                            <li>Merancang program sekolah untuk mengenalkan implementasi kebhinekaan global di masyarakat.</li>
                            <li>Menumbuhkan kecintaan dan bangga akan potensi daerah.</li>
                            <li>Membiasakan siswa untuk bernalar kritis dan kreatif.</li>
                            <li>Melaksanakan pembelajaran untuk mengasah kemampuan literasi dan numerasi.</li>
                            <li>Menumbuhkan sikap toleransi dalam bermasyarakat.</li>
                        </ol>
                    </div>
                </div>
            </div>
            {{-- content --}}
        </div>
    </section>
    {{-- visi, misi, dan tujuan --}}

    {{-- footer --}}
      @include('footer')
    {{-- footer --}}
  </body>
</html>
