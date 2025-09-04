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
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
          </svg>
        </div>
        <ul tabindex="0" class="menu menu-sm dropdown-content bg-background rounded-box z-[1] mt-3 w-80 p-2 shadow font-semibold">
          <li><a href="/yayasan/beranda/beranda" class="font-outfit text-secondary">Beranda</a></li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Profile</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/yayasan/profile/visi-misi-tujuan" class="font-outfit text-secondary">Visi, Misi, dan Tujuan</a></li>
                <li><a href="/yayasan/profile/data-sekolah" class="font-outfit text-secondary">Data Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">SDM</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/yayasan/profile/info-pendidik" class="font-outfit text-secondary">Info guru</a></li>
                      <li><a href="/yayasan/profile/info-tenaga-pendidik" class="font-outfit text-secondary">Info Pendidik</a></li>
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
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/yayasan/programsekolah/kegiatan-tahunan" class="font-outfit text-secondary">Tahunan</a></li>
                      <li><a href="/yayasan/programsekolah/kegiatan-unggulan" class="font-outfit text-secondary">Unggulan</a></li>
                    </ul>
                  </details>
                </li>
                <li><a href="/yayasan/programsekolah/program-semester" class="font-outfit text-secondary">Program Semester</a></li>
                <li><a href="/yayasan/programsekolah/ekskul" class="font-outfit text-secondary">Ekskul</a></li>
              </ul>
            </details>
          </li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Kurikulum</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-1" class="font-outfit text-secondary">Kurikulum Kelas 1</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-2" class="font-outfit text-secondary">Kurikulum Kelas 2</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-3" class="font-outfit text-secondary">Kurikulum Kelas 3</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-4" class="font-outfit text-secondary">Kurikulum Kelas 4</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-5" class="font-outfit text-secondary">Kurikulum Kelas 5</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-6" class="font-outfit text-secondary">Kurikulum Kelas 6</a></li>
                  <li><a href="/yayasan/kurikulum/kalender-akademik" target="_blank" class="font-outfit text-secondary">Kalender Akademik</a></li>
              </ul>
            </details>
          </li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Kesiswaan</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-80 p-2 shadow">
                <li><a href="/yayasan/kesiswaan/tata-tertib-peserta-didik" target="_blank" class="font-outfit text-secondary">Tata Tertib Peserta Didik</a></li>
                <li><a href="/yayasan/kesiswaan/program-kesiswaan" class="font-outfit text-secondary">Program Kesiswaan</a></li>
                <li><a href="/yayasan/kesiswaan/inpresik" class="font-outfit text-secondary">Inpresik (Informasi Prestasi Peserta Didik)</a></li>
                <li><a href="/yayasan/kesiswaan/daftar-peserta-didik" class="font-outfit text-secondary">Daftar Peserta Didik</a></li>
              </ul>
            </details>
          </li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Informasi</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-72 p-2 shadow">
                <li><a href="/yayasan/informasi/fasilitas-sekolah" class="font-outfit text-secondary">Fasilitas Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">Berita</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                      <li><a href="/yayasan/informasi/kegiatan-luar" class="font-outfit text-secondary">Kegiatan Luar Sekolah</a></li>
                      <li><a href="/yayasan/informasi/kegiatan-terdekat" class="font-outfit text-secondary">Kegiatan Terdekat Sekolah</a></li>
                      <li><a href="/yayasan/informasi/alumni" class="font-outfit text-secondary">Alumni</a></li>
                    </ul>
                  </details>
                </li>
              </ul>
            </details>
          </li>
          <li><a href="/yayasan/gallery/gallery" class="font-outfit text-secondary">Gallery</a></li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">PPDB</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/yayasan/ppdb/informasi" class="font-outfit text-secondary">Informasi</a></li>
                <li><a href="/yayasan/ppdb/ppdb-online" class="font-outfit text-secondary">PPDB Online</a></li>
                <li><a href="/yayasan/ppdb/pengumuman" class="font-outfit text-secondary">Pengumuman</a></li>
              </ul>
            </details>
          </li>
        </ul>
      </div>
      {{-- mobile --}}
      <a class="lg:hidden"><img src="../../assets/logo-new.png" alt="Logo" width="150"></a>
      {{-- desktop --}}
      <div class="hidden navbar-center lg:flex">
        <a class="text-xl"><img src="../../assets/logo-new.png" alt="Logo" width="150"></a>
        <ul class="px-1 font-semibold menu menu-horizontal">
          <li><a href="/yayasan/beranda/beranda" class="font-outfit text-secondary">Beranda</a></li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Profile</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/yayasan/profile/visi-misi-tujuan" class="font-outfit text-secondary">Visi, Misi, dan Tujuan</a></li>
                <li><a href="/yayasan/profile/data-sekolah" class="font-outfit text-secondary">Data Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">SDM</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/yayasan/profile/info-pendidik" class="font-outfit text-secondary">Info Guru</a></li>
                      <li><a href="/yayasan/profile/info-tenaga-pendidik" class="font-outfit text-secondary">Info Pendidik</a></li>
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
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-52 p-2 shadow">
                      <li><a href="/yayasan/programsekolah/kegiatan-tahunan" class="font-outfit text-secondary">Tahunan</a></li>
                      <li><a href="/yayasan/programsekolah/kegiatan-unggulan" class="font-outfit text-secondary">Unggulan</a></li>
                    </ul>
                  </details>
                </li>
                <li><a href="/yayasan/programsekolah/program-semester" class="font-outfit text-secondary">Program Semester</a></li>
                <li><a href="/yayasan/programsekolah/ekskul" class="font-outfit text-secondary">Ekskul</a></li>
              </ul>
            </details>
          </li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Kurikulum</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-1" class="font-outfit text-secondary">Kurikulum Kelas 1</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-2" class="font-outfit text-secondary">Kurikulum Kelas 2</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-3" class="font-outfit text-secondary">Kurikulum Kelas 3</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-4" class="font-outfit text-secondary">Kurikulum Kelas 4</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-5" class="font-outfit text-secondary">Kurikulum Kelas 5</a></li>
                <li><a href="/yayasan/kurikulum/kurikulum-kelas-6" class="font-outfit text-secondary">Kurikulum Kelas 6</a></li>
                <li><a href="/yayasan/kurikulum/kalender-akademik" class="font-outfit text-secondary">Kalender Akademik</a></li>
              </ul>
            </details>
          </li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Kesiswaan</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-80 p-2 shadow">
                <li><a href="/yayasan/kesiswaan/tata-tertib-peserta-didik" class="font-outfit text-secondary">Tata Tertib Peserta Didik</a></li>
                <li><a href="/yayasan/kesiswaan/program-kesiswaan" class="font-outfit text-secondary">Program Kesiswaan</a></li>
                <li><a href="/yayasan/kesiswaan/inpresik" class="font-outfit text-secondary">Inpresik (Informasi Prestasi Peserta Didik)</a></li>
                <li><a href="/yayasan/kesiswaan/daftar-peserta-didik" class="font-outfit text-secondary">Daftar Peserta Didik</a></li>
              </ul>
            </details>
          </li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">Informasi</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-72 p-2 shadow">
                <li><a href="/yayasan/informasi/fasilitas-sekolah" class="font-outfit text-secondary">Fasilitas Sekolah</a></li>
                <li>
                  <details>
                    <summary class="font-outfit text-secondary">Berita</summary>
                    <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                      <li><a href="/yayasan/informasi/kegiatan-luar" class="font-outfit text-secondary">Kegiatan Luar Sekolah</a></li>
                      <li><a href="/yayasan/informasi/kegiatan-terdekat" class="font-outfit text-secondary">Kegiatan Terdekat Sekolah</a></li>
                      <li><a href="/yayasan/informasi/alumni" class="font-outfit text-secondary">Alumni</a></li>
                    </ul>
                  </details>
                </li>
              </ul>
            </details>
          </li>
          <li><a href="/yayasan/gallery/gallery" class="font-outfit text-secondary">Gallery</a></li>
          <li>
            <details>
              <summary class="font-outfit text-secondary">PPDB</summary>
              <ul class="menu dropdown-content bg-background rounded-box z-[1] w-64 p-2 shadow">
                <li><a href="/yayasan/ppdb/informasi" class="font-outfit text-secondary">Informasi</a></li>
                <li><a href="/yayasan/ppdb/ppdb-online" class="font-outfit text-secondary">PPDB Online</a></li>
                <li><a href="/yayasan/ppdb/pengumuman" class="font-outfit text-secondary">Pengumuman</a></li>
              </ul>
            </details>
          </li>
        </ul>
      </div>
      {{-- desktop --}}
    </div>
    <div class="navbar-end">
      <a href="/yayasan/kontak/kontak" class="rounded-tl-xl md:rounded-tl-3xl md:rounded-br-3xl rounded-br-xl btn lg:btn-md font-outfit bg-accent text-background hover:bg-accent">Kontak Person</a>
    </div>
  </div>
  <!-- Navbar -->
</body>
</html>
