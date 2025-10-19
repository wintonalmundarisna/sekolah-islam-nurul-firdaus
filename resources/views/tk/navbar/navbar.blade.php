<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Navbar</title>

    {{-- font outfit --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    {{-- font titan one --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Titan+One&display=swap" rel="stylesheet">

    <!-- fontawesome -->
    <link rel="stylesheet" href="/src/fontawesome/css/all.min.css" />
</head>

<body>
    <!-- Navbar -->
    <div class="sticky top-0 z-50 navbar bg-background md:px-10 lg:px-20">
        <div class="navbar-start">
            {{-- mobile --}}
            <div class="dropdown">
                <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </div>
                <ul tabindex="0"
                    class="menu menu-sm dropdown-content bg-background rounded-box z-[1] mt-3 w-80 p-2 shadow font-semibold">
                    <li><a href="/tk/beranda/beranda" class="font-outfit text-secondary">Beranda</a></li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Profile</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                <li><a href="/tk/profile/visi-misi-tujuan" class="font-outfit text-secondary">Visi,
                                        Misi, dan Tujuan</a></li>
                                <li><a href="/tk/profile/data-sekolah" class="font-outfit text-secondary">Data
                                        Sekolah</a></li>
                                <li>
                                    <details>
                                        <summary class="font-outfit text-secondary">SDM</summary>
                                        <ul
                                            class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                                            <li><a href="/tk/profile/info-pendidik"
                                                    class="font-outfit text-secondary">Info guru</a></li>
                                            <li><a href="/tk/profile/info-tenaga-pendidik"
                                                    class="font-outfit text-secondary">Info Pendidik</a></li>
                                        </ul>
                                    </details>
                                </li>
                                {{-- <li><a href="/komite-sekolah" class="font-outfit text-secondary">Komite Sekolah</a></li> --}}
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Program Sekolah</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                <li>
                                    <details>
                                        <summary class="font-outfit text-secondary">Kegiatan</summary>
                                        <ul
                                            class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                                            <li><a href="/tk/programsekolah/kegiatan-tahunan"
                                                    class="font-outfit text-secondary">Tahunan</a></li>
                                            <li><a href="/tk/programsekolah/kegiatan-unggulan"
                                                    class="font-outfit text-secondary">Unggulan</a></li>
                                        </ul>
                                    </details>
                                </li>
                                <li>
                                    {{-- <form method="POST" action="{{ route('filament.admin.auth.logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center w-full px-3 py-2 text-sm text-left text-red-600 transition hover:bg-red-50 dark:hover:bg-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-white">
                            Program Semester
                        </button>
                    </form> --}}
                                    <a href="tk/programsekolah/program-semester"
                                        class="font-outfit text-secondary">Program Semester</a>
                                </li>
                                <li><a href="/tk/programsekolah/ekskul" class="font-outfit text-secondary">Ekskul</a>
                                </li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Kurikulum</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                <li><a href="/tk/kurikulum/kurikulum-tk-a" class="font-outfit text-secondary">Kurikulum
                                        TK A</a></li>
                                <li><a href="/tk/kurikulum/kurikulum-tk-b" class="font-outfit text-secondary">Kurikulum
                                        TK B</a></li>
                                <li><a href="/tk/kurikulum/kalender-akademik" target="_blank"
                                        class="font-outfit text-secondary">Kalender Akademik</a></li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Kesiswaan</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-80 p-2 shadow">
                                <li><a href="/tk/kesiswaan/tata-tertib-peserta-didik" target="_blank"
                                        class="font-outfit text-secondary">Tata Tertib Peserta Didik</a></li>
                                <li><a href="/tk/kesiswaan/program-kesiswaan" class="font-outfit text-secondary">Program
                                        Kesiswaan</a></li>
                                <li><a href="/tk/kesiswaan/inpresik" class="font-outfit text-secondary">Inpresik
                                        (Informasi Prestasi Peserta Didik)</a></li>
                                <li><a href="{{ route('tk.kesiswaan.daftar-peserta-didik') }}"
                                        class="font-outfit text-secondary">Daftar Peserta Didik</a></li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Informasi</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-72 p-2 shadow">
                                <li><a href="/tk/informasi/fasilitas-sekolah"
                                        class="font-outfit text-secondary">Fasilitas Sekolah</a></li>
                                <li>
                                    <details>
                                        <summary class="font-outfit text-secondary">Berita</summary>
                                        <ul
                                            class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                            <li><a href="/tk/informasi/kegiatan-luar"
                                                    class="font-outfit text-secondary">Kegiatan Luar Sekolah</a></li>
                                            <li><a href="/tk/informasi/kegiatan-terdekat"
                                                    class="font-outfit text-secondary">Kegiatan Terdekat Sekolah</a>
                                            </li>
                                            <li><a href="/tk/informasi/alumni"
                                                    class="font-outfit text-secondary">Alumni</a></li>
                                        </ul>
                                    </details>
                                </li>
                            </ul>
                        </details>
                    </li>
                    <li><a href="/tk/gallery/gallery" class="font-outfit text-secondary">Gallery</a></li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">SPMB</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                <li><a href="/tk/ppdb/informasi" class="font-outfit text-secondary">Informasi</a></li>
                                <li><a href="/ppdb-online" class="font-outfit text-secondary">SPMB Online</a></li>
                                <li><a href="{{ route('tk.ppdb.pengumuman') }}"
                                        class="font-outfit text-secondary">Pengumuman</a>
                                </li>
                            </ul>
                        </details>
                    </li>
                </ul>
            </div>
            {{-- mobile --}}
            <a href="/tk/beranda/beranda" class="lg:hidden"><img src="../../assets/logo-new.png" alt="Logo"
                    width="150"></a>
            {{-- desktop --}}
            <div class="hidden navbar-center lg:flex">
                <a href="/tk/beranda/beranda" class="text-xl"><img src="../../assets/logo-new.png" alt="Logo"
                        width="150"></a>
                <ul class="px-1 font-semibold menu menu-horizontal">
                    <li><a href="/tk/beranda/beranda" class="font-outfit text-secondary">Beranda</a></li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Profile</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                <li><a href="/tk/profile/visi-misi-tujuan" class="font-outfit text-secondary">Visi,
                                        Misi, dan Tujuan</a></li>
                                <li><a href="/tk/profile/data-sekolah" class="font-outfit text-secondary">Data
                                        Sekolah</a></li>
                                <li>
                                    <details>
                                        <summary class="font-outfit text-secondary">SDM</summary>
                                        <ul
                                            class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                                            <li><a href="/tk/profile/info-pendidik"
                                                    class="font-outfit text-secondary">Info Guru</a></li>
                                            <li><a href="/tk/profile/info-tenaga-pendidik"
                                                    class="font-outfit text-secondary">Info Pendidik</a></li>
                                        </ul>
                                    </details>
                                </li>
                                {{-- <li><a href="/komite-sekolah" class="font-outfit text-secondary">Komite Sekolah</a></li> --}}
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Program Sekolah</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                <li>
                                    <details>
                                        <summary class="font-outfit text-secondary">Kegiatan</summary>
                                        <ul
                                            class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                                            <li><a href="/tk/programsekolah/kegiatan-tahunan"
                                                    class="font-outfit text-secondary">Tahunan</a></li>
                                            <li><a href="/tk/programsekolah/kegiatan-unggulan"
                                                    class="font-outfit text-secondary">Unggulan</a></li>
                                        </ul>
                                    </details>
                                </li>
                                <li><a href="/tk/programsekolah/program-semester"
                                        class="font-outfit text-secondary">Program Semester</a></li>
                                <li><a href="/tk/programsekolah/ekskul" class="font-outfit text-secondary">Ekskul</a>
                                </li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Kurikulum</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                <li><a href="/tk/kurikulum/kurikulum-tk-a"
                                        class="font-outfit text-secondary">Kurikulum TK A</a></li>
                                <li><a href="/tk/kurikulum/kurikulum-tk-b"
                                        class="font-outfit text-secondary">Kurikulum TK B</a></li>
                                <li><a href="/tk/kurikulum/kalender-akademik"
                                        class="font-outfit text-secondary">Kalender Akademik</a></li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Kesiswaan</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-80 p-2 shadow">
                                <li><a href="/tk/kesiswaan/tata-tertib-peserta-didik"
                                        class="font-outfit text-secondary">Tata Tertib Peserta Didik</a></li>
                                <li><a href="/tk/kesiswaan/program-kesiswaan"
                                        class="font-outfit text-secondary">Program Kesiswaan</a></li>
                                <li><a href="/tk/kesiswaan/inpresik" class="font-outfit text-secondary">Inpresik
                                        (Informasi Prestasi Peserta Didik)</a></li>
                                <li><a href="{{ route('tk.kesiswaan.daftar-peserta-didik') }}"
                                        class="font-outfit text-secondary">Daftar Peserta Didik</a></li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">Informasi</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-72 p-2 shadow">
                                <li><a href="/tk/informasi/fasilitas-sekolah"
                                        class="font-outfit text-secondary">Fasilitas Sekolah</a></li>
                                <li>
                                    <details>
                                        <summary class="font-outfit text-secondary">Berita</summary>
                                        <ul
                                            class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                            <li><a href="/tk/informasi/kegiatan-luar"
                                                    class="font-outfit text-secondary">Kegiatan Luar Sekolah</a></li>
                                            <li><a href="/tk/informasi/kegiatan-terdekat"
                                                    class="font-outfit text-secondary">Kegiatan Terdekat Sekolah</a>
                                            </li>
                                            <li><a href="/tk/informasi/alumni"
                                                    class="font-outfit text-secondary">Alumni</a></li>
                                        </ul>
                                    </details>
                                </li>
                            </ul>
                        </details>
                    </li>
                    <li><a href="/tk/gallery/gallery" class="font-outfit text-secondary">Gallery</a></li>
                    <li>
                        <details>
                            <summary class="font-outfit text-secondary">SPMB</summary>
                            <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                                <li><a href="/tk/ppdb/informasi" class="font-outfit text-secondary">Informasi</a></li>
                                <li><a href="/ppdb-online" class="font-outfit text-secondary">SPMB Online</a></li>
                                <li><a href="{{ route('tk.ppdb.pengumuman') }}"
                                        class="font-outfit text-secondary">Pengumuman</a>
                                </li>
                            </ul>
                        </details>
                    </li>
                </ul>
            </div>
            {{-- desktop --}}
        </div>
        <div class="navbar-end">
            <a href="/tk/kontak/kontak"
                class="rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-accent text-background hover:bg-accent">Kontak
                Person</a>
        </div>
    </div>
    <!-- Navbar -->
</body>

</html>
