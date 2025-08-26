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
<<<<<<< HEAD
  <div class="sticky top-0 z-50 navbar bg-background md:px-10 lg:px-20">
=======
  <div class="sticky top-0 z-20 navbar bg-base-100">
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
    <div class="navbar-start">
      {{-- mobile --}}
      <div class="dropdown">
        <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
<<<<<<< HEAD
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
          </svg>
        </div>
        <ul tabindex="0" class="menu menu-sm dropdown-content bg-background rounded-box z-[1] mt-3 w-80 p-2 shadow font-semibold">
          <li><a href="/beranda" class="font-outfit text-secondary">Beranda</a></li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Profile</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/visi-misi-tujuan" class="font-outfit text-secondary">Visi, Misi, dan Tujuan</a></li>
                <li><a href="/data-sekolah" class="font-outfit text-secondary">Data Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">SDM</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/info-pendidik" class="font-outfit text-secondary">Info guru</a></li>
                      <li><a href="info-tenaga-pendidik" class="font-outfit text-secondary">Info Pendidik</a></li>
                    </ul>
                  </details>
                </li>
                {{-- <li><a href="/komite-sekolah" class="font-outfit text-secondary">Komite Sekolah</a></li> --}}
=======
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
          </svg>
        </div>
        <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-80 p-2 shadow font-semibold">
          <li><a href="/" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Beranda</a></li>
          <li>
            <details>
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Profile</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/visi-misi-tujuan" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Visi, Misi, dan Tujuan</a></li>
                <li><a href="/data-sekolah" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Data Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">SDM</summary>
                    <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/info-pendidik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Info guru</a></li>
                      <li><a href="info-tenaga-pendidik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Info Pendidik</a></li>
                    </ul>
                  </details>
                </li>
                {{-- <li><a href="/komite-sekolah" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Komite Sekolah</a></li> --}}
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
              </ul>
            </details>
          </li>
          <li>
            <details>
<<<<<<< HEAD
              <summary class="font-outfit text-secondary">Program Sekolah</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">Kegiatan</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/kegiatan-tahunan" class="font-outfit text-secondary">Tahunan</a></li>
                      <li><a href="/kegiatan-unggulan" class="font-outfit text-secondary">Unggulan</a></li>
                    </ul>
                  </details>
                </li>
                <li><a href="/program-semester" class="font-outfit text-secondary">Program Semester</a></li>
                <li><a href="/ekskul" class="font-outfit text-secondary">Ekskul</a></li>
=======
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Program Sekolah</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                <li>
                  <details>
                    <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kegiatan</summary>
                    <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/kegiatan-tahunan" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Tahunan</a></li>
                      <li><a href="/kegiatan-unggulan" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Unggulan</a></li>
                    </ul>
                  </details>
                </li>
                <li><a href="/program-semester" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Program Semester</a></li>
                <li><a href="/ekskul" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Ekskul</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
              </ul>
            </details>
          </li>
          <li>
            <details>
<<<<<<< HEAD
              <summary class="font-outfit text-secondary">Kurikulum</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/kurikulum-kelas-1" class="font-outfit text-secondary">Kurikulum Kelas 1</a></li>
                <li><a href="/kurikulum-kelas-2" class="font-outfit text-secondary">Kurikulum Kelas 2</a></li>
                <li><a href="/kurikulum-kelas-3" class="font-outfit text-secondary">Kurikulum Kelas 3</a></li>
                <li><a href="/kurikulum-kelas-4" class="font-outfit text-secondary">Kurikulum Kelas 4</a></li>
                <li><a href="/kurikulum-kelas-5" class="font-outfit text-secondary">Kurikulum Kelas 5</a></li>
                <li><a href="/kurikulum-kelas-6" class="font-outfit text-secondary">Kurikulum Kelas 6</a></li>
                  <li><a href="/kalender-akademik" target="_blank" class="font-outfit text-secondary">Kalender Akademik</a></li>
=======
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/kurikulum-kelas-1" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 1</a></li>
                <li><a href="/kurikulum-kelas-2" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 2</a></li>
                <li><a href="/kurikulum-kelas-3" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 3</a></li>
                <li><a href="/kurikulum-kelas-4" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 4</a></li>
                <li><a href="/kurikulum-kelas-5" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 5</a></li>
                <li><a href="/kurikulum-kelas-6" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 6</a></li>
                  <li><a href="/kalender-akademik" target="_blank" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kalender Akademik</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
              </ul>
            </details>
          </li>
          <li>
            <details>
<<<<<<< HEAD
              <summary class="font-outfit text-secondary">Kesiswaan</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-80 p-2 shadow">
                <li><a href="/tata-tertib-peserta-didik" target="_blank" class="font-outfit text-secondary">Tata Tertib Peserta Didik</a></li>
                <li><a href="/program-kesiswaan" class="font-outfit text-secondary">Program Kesiswaan</a></li>
                <li><a href="/inpresik" class="font-outfit text-secondary">Inpresik (Informasi Prestasi Peserta Didik)</a></li>
                <li><a href="/daftar-peserta-didik" class="font-outfit text-secondary">Daftar Peserta Didik</a></li>
=======
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kesiswaan</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-80 p-2 shadow">
                <li><a href="/tata-tertib-peserta-didik" target="_blank" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Tata Tertib Peserta Didik</a></li>
                <li><a href="/program-kesiswaan" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Program Kesiswaan</a></li>
                <li><a href="/inpresik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Inpresik (Informasi Prestasi Peserta Didik)</a></li>
                <li><a href="/daftar-peserta-didik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Daftar Peserta Didik</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
              </ul>
            </details>
          </li>
          <li>
            <details>
<<<<<<< HEAD
              <summary class="font-outfit text-secondary">Informasi</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-72 p-2 shadow">
                <li><a href="/fasilitas-sekolah" class="font-outfit text-secondary">Fasilitas Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">Berita</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                      <li><a href="/kegiatan-luar" class="font-outfit text-secondary">Kegiatan Luar Sekolah</a></li>
                      <li><a href="/kegiatan-terdekat" class="font-outfit text-secondary">Kegiatan Terdekat Sekolah</a></li>
                      <li><a href="/alumni" class="font-outfit text-secondary">Alumni</a></li>
=======
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Informasi</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-72 p-2 shadow">
                <li><a href="/fasilitas-sekolah" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Fasilitas Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Berita</summary>
                    <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                      <li><a href="/kegiatan-luar" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kegiatan Luar Sekolah</a></li>
                      <li><a href="/kegiatan-terdekat" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kegiatan Terdekat Sekolah</a></li>
                      <li><a href="/alumni" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Alumni</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                    </ul>
                  </details>
                </li>
              </ul>
            </details>
          </li>
<<<<<<< HEAD
          <li><a href="/gallery" class="font-outfit text-secondary">Gallery</a></li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">PPDB</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/informasi" class="font-outfit text-secondary">Informasi</a></li>
                <li><a href="/form-online" class="font-outfit text-secondary">Form Online</a></li>
                <li><a href="/pengumuman" class="font-outfit text-secondary">Pengumuman</a></li>
              </ul>
            </details>
          </li>
=======
          <li><a href="/gallery" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Gallery</a></li>
          <li>
            <details>
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">PPDB</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/informasi" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Informasi</a></li>
                <li><a href="/form-online" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Form Online</a></li>
                <li><a href="/pengumuman" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Pengumuman</a></li>
              </ul>
            </details>
          </li>
          <li><a href="/kontak" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kontak Person</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
        </ul>
      </div>
      {{-- mobile --}}
      <a class="lg:hidden"><img src="./assets/logo-new.png" alt="Logo" width="150"></a>
      {{-- desktop --}}
      <div class="hidden navbar-center lg:flex">
        <a class="text-xl"><img src="./assets/logo-new.png" alt="Logo" width="150"></a>
        <ul class="px-1 font-semibold menu menu-horizontal">
<<<<<<< HEAD
          <li><a href="/beranda" class="font-outfit text-secondary">Beranda</a></li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Profile</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/visi-misi-tujuan" class="font-outfit text-secondary">Visi, Misi, dan Tujuan</a></li>
                <li><a href="/data-sekolah" class="font-outfit text-secondary">Data Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">SDM</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/info-pendidik" class="font-outfit text-secondary">Info Guru</a></li>
                      <li><a href="info-tenaga-pendidik" class="font-outfit text-secondary">Info Pendidik</a></li>
                    </ul>
                  </details>
                </li>
                {{-- <li><a href="/komite-sekolah" class="font-outfit text-secondary">Komite Sekolah</a></li> --}}
=======
          <li><a href="/" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Beranda</a></li>
          <li>
            <details>
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Profile</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/visi-misi-tujuan" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Visi, Misi, dan Tujuan</a></li>
                <li><a href="/data-sekolah" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Data Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">SDM</summary>
                    <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/info-pendidik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Info Guru</a></li>
                      <li><a href="info-tenaga-pendidik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Info Pendidik</a></li>
                    </ul>
                  </details>
                </li>
                {{-- <li><a href="/komite-sekolah" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Komite Sekolah</a></li> --}}
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
              </ul>
            </details>
          </li>
          <li>
            <details>
<<<<<<< HEAD
              <summary class="font-outfit text-secondary">Program Sekolah</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">Kegiatan</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/kegiatan-tahunan" class="font-outfit text-secondary">Tahunan</a></li>
                      <li><a href="/kegiatan-unggulan" class="font-outfit text-secondary">Unggulan</a></li>
                    </ul>
                  </details>
                </li>
                <li><a href="/program-semester" class="font-outfit text-secondary">Program Semester</a></li>
                <li><a href="/ekskul" class="font-outfit text-secondary">Ekskul</a></li>
=======
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Program Sekolah</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                <li>
                  <details>
                    <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kegiatan</summary>
                    <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/kegiatan-tahunan" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Tahunan</a></li>
                      <li><a href="/kegiatan-unggulan" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Unggulan</a></li>
                    </ul>
                  </details>
                </li>
                <li><a href="/program-semester" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Program Semester</a></li>
                <li><a href="/ekskul" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Ekskul</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
              </ul>
            </details>
          </li>
          <li>
            <details>
<<<<<<< HEAD
              <summary class="font-outfit text-secondary">Kurikulum</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/kurikulum-kelas-1" class="font-outfit text-secondary">Kurikulum Kelas 1</a></li>
                <li><a href="/kurikulum-kelas-2" class="font-outfit text-secondary">Kurikulum Kelas 2</a></li>
                <li><a href="/kurikulum-kelas-3" class="font-outfit text-secondary">Kurikulum Kelas 3</a></li>
                <li><a href="/kurikulum-kelas-4" class="font-outfit text-secondary">Kurikulum Kelas 4</a></li>
                <li><a href="/kurikulum-kelas-5" class="font-outfit text-secondary">Kurikulum Kelas 5</a></li>
                <li><a href="/kurikulum-kelas-6" class="font-outfit text-secondary">Kurikulum Kelas 6</a></li>
                <li><a href="/kalender-akademik" class="font-outfit text-secondary">Kalender Akademik</a></li>
=======
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/kurikulum-kelas-1" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 1</a></li>
                <li><a href="/kurikulum-kelas-2" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 2</a></li>
                <li><a href="/kurikulum-kelas-3" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 3</a></li>
                <li><a href="/kurikulum-kelas-4" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 4</a></li>
                <li><a href="/kurikulum-kelas-5" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 5</a></li>
                <li><a href="/kurikulum-kelas-6" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kurikulum Kelas 6</a></li>
                <li><a href="/kalender-akademik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kalender Akademik</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
              </ul>
            </details>
          </li>
          <li>
            <details>
<<<<<<< HEAD
              <summary class="font-outfit text-secondary">Kesiswaan</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-80 p-2 shadow">
                <li><a href="/tata-tertib-peserta-didik" class="font-outfit text-secondary">Tata Tertib Peserta Didik</a></li>
                <li><a href="/program-kesiswaan" class="font-outfit text-secondary">Program Kesiswaan</a></li>
                <li><a href="/inpresik" class="font-outfit text-secondary">Inpresik (Informasi Prestasi Peserta Didik)</a></li>
                <li><a href="/daftar-peserta-didik" class="font-outfit text-secondary">Daftar Peserta Didik</a></li>
=======
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kesiswaan</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-80 p-2 shadow">
                <li><a href="/tata-tertib-peserta-didik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Tata Tertib Peserta Didik</a></li>
                <li><a href="/program-kesiswaan" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Program Kesiswaan</a></li>
                <li><a href="/inpresik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Inpresik (Informasi Prestasi Peserta Didik)</a></li>
                <li><a href="/daftar-peserta-didik" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Daftar Peserta Didik</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
              </ul>
            </details>
          </li>
          <li>
            <details>
<<<<<<< HEAD
              <summary class="font-outfit text-secondary">Informasi</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-72 p-2 shadow">
                <li><a href="/fasilitas-sekolah" class="font-outfit text-secondary">Fasilitas Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">Berita</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                      <li><a href="/kegiatan-luar" class="font-outfit text-secondary">Kegiatan Luar Sekolah</a></li>
                      <li><a href="/kegiatan-terdekat" class="font-outfit text-secondary">Kegiatan Terdekat Sekolah</a></li>
                      <li><a href="/alumni" class="font-outfit text-secondary">Alumni</a></li>
=======
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Informasi</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-72 p-2 shadow">
                <li><a href="/fasilitas-sekolah" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Fasilitas Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Berita</summary>
                    <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                      <li><a href="/kegiatan-luar" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kegiatan Luar Sekolah</a></li>
                      <li><a href="/kegiatan-terdekat" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kegiatan Terdekat Sekolah</a></li>
                      <li><a href="/alumni" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Alumni</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
                    </ul>
                  </details>
                </li>
              </ul>
            </details>
          </li>
<<<<<<< HEAD
          <li><a href="/gallery" class="font-outfit text-secondary">Gallery</a></li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">PPDB</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/informasi" class="font-outfit text-secondary">Informasi</a></li>
                <li><a href="/form-online" class="font-outfit text-secondary">Form Online</a></li>
                <li><a href="/pengumuman" class="font-outfit text-secondary">Pengumuman</a></li>
              </ul>
            </details>
          </li>
=======
          <li><a href="/gallery" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Gallery</a></li>
          <li>
            <details>
              <summary class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">PPDB</summary>
              <ul class="menu dropdown-content bg-base-100 rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/informasi" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Informasi</a></li>
                <li><a href="/form-online" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Form Online</a></li>
                <li><a href="/pengumuman" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Pengumuman</a></li>
              </ul>
            </details>
          </li>
          <li><a href="/kontak" class="font-outfit hover:text-colorprimaryorange text-colorprimaryblack">Kontak Person</a></li>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
        </ul>
      </div>
      {{-- desktop --}}
    </div>
    <div class="navbar-end">
<<<<<<< HEAD
      <a href="/kontak" class="rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-accent text-background hover:bg-accent">Kontak Person</a>
=======
      <a href="https://docs.google.com/forms/d/e/1FAIpQLScBWtq6WvsSDI1-h_zRex5o4nKOiKnJ1LkRt0Him1qvmc4qsg/viewform?usp=sf_link" target="_blank" class="rounded-sm btn btn-sm font-outfit bg-colorprimaryorange text-colorprimarywhite hover:bg-orange-700 lg:btn-md">Daftar Sekarang</a>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
    </div>
  </div>
  <!-- Navbar -->
</body>
<<<<<<< HEAD
</html>
=======
</html>
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
