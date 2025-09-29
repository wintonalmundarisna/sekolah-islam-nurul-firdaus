<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Sambutan Kepala Sekolah | ISLAM NURUL FIRDAUS</title>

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

    {{-- content --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10" style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Sambutan Kepala Sekolah</h3>
                </div>
            </div>
        </div>

        <div class="w-full px-4 mt-10 md:px-10 lg:px-20">
            {{-- isi sambutan --}}
                <div class="w-full mx-auto lg:max-w-screen-lg">
                    <div class="rounded-lg shadow-lg bg-accent rotate-2">
                        <div class="p-6 rounded-lg shadow-lg bg-background -rotate-2">
                            <p class="mb-3 font-bold text-primary">Syukron Hidayatullah, S.Pd.</p>
                            <p class="text-base leading-relaxed text-justify text-neutral font-outfit">Bismillahirrohmanirrohiim…</p>
                            <p class="mb-3 text-base font-bold leading-relaxed text-neutral font-outfit text-start"><i>Assalamu’alaikum warohmatullahi wabarokatuh</i></p>
                            <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Selamat datang di Website sekolah kami SD Islam Nurul Firdaus yang saya tujukan untuk seluruh unsur pimpinan, guru, karyawan dan siswa serta khalayak umum.</p>
                            <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Alhamdulillahi rabbil ‘alamiin, puji syukur marilah kita panjatkan kepada Tuhan Yang Maha Esa yang telah memberikan limpahan rahmat, nikmat, dan karuniaNya sehingga saya mampu menuliskan kata sambutan Kepala Sekolah dalam rangka penerbitan website sekolah SD Islam Nurul Firdaus sebagai sarana informasi dan komunikasi sekolah ini melalui media online.</p>
                            <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Di era global dan pesatnya Teknologi Informasi saat ini, tidak dipungkiri bahwa keberadaan sebuah website untuk suatu organisasi, sangatlah penting. Website dapat menjadi ajang promosi sekolah yang cukup efektif. Berbagai kegiatan dan progres sekolah dapat disampaikan secara faktual dan aktual sehingga masyarakat dapat mengetahui prestasi-prestasi yang telah berhasil diraih oleh SD Islam Nurul Firdaus.</p>
                            <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Sebagai media pembelajaran, website sekolah juga dapat dimanfaatkan untuk memuat artikel yang dibuat oleh pendidik dan tenaga kependidikan. Fasilitas ini akan menunjang kegiatan pembelajaran berbasis Teknologi Informasi. Selain itu, website juga dapat dijadikan sebagai sarana komunikasi antara sekolah dengan para alumni sehingga terbentuk ikatan alumni yang semakin solid.</p>
                            <p class="mb-3 text-base leading-relaxed text-justify text-neutral font-outfit">Saya berharap Website ini dapat dijadikan wahana interaksi yang positif baik antar civitas akademika maupun masyarakat pada umumnya sehingga dapat menjalin silaturahim yang erat disegala unsur. Mari kita bekerja, berkarya, dan beramal sholih dengan mengharap ridho sang Kuasa dan keikhlasan yang tulus di jiwa demi masa depan generasi penerus bangsa. Saya mengucapkan Terima Kasih. Alhamdulillahi Jazakumullahu Khoiro.</p>
                            <p class="mt-3 text-base font-bold leading-relaxed text-neutral font-outfit text-start"><i>Wassalamu’alaikum Warahmatullahi Wabarakatuh</i></p>
                        </div>
                    </div>
                </div>
                {{-- isi sambutan --}}
        </div>
    </section>
    {{-- content --}}

    {{-- footer --}}
      @include('sd.footer.footer')
    {{-- footer --}}
  </body>
</html>
