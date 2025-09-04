<!DOCTYPE html>
<html lang="en">
  <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Form Online PPDB | ISLAM NURUL FIRDAUS</title>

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
    @include('navbar.navbar')
    {{-- navbar --}}

    {{-- form online PPDB --}}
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
            <div class="w-full lg:max-w-screen-lg mx-auto">
                <div role="tablist" class="tabs tabs-lifted w-full overflow-x-auto flex-nowrap">
                    {{-- data peserta didik --}}
                    <input type="radio" name="my_tabs_3" class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0" aria-label="Step1"  checked="checked" />
                    <div class="tab-content bg-white p-4 border-gray-300 w-full rounded-md">
                        <div class="mb-3 text-center">
                            <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data Peserta Didik</h3>
                            <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">Mohon diisi sesuai dengan Akte Kelahiran dan Kartu Keluarga.Kami tidak mengumpulkan nomor KK pada formulir ini. Data yang diisi, semata mata hanya untuk membantu dalam pengisian data Peserta Didik Baru di Dapodik</p>
                        </div>
                        <form action="">
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nama Lengkap Calon Peserta Didik
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan Nama Lengkap sesuai dengan Akte Kelahiran Ananda</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Nama Lengkap" name="nama" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Jenis Kelamin
                                    </span>
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki">Laki - laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nama Sekolah Asal
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan nama Taman Kanak-Kanak (TK) atau Pendidikan Anak Usia Dini (PAUD) tempat Ananda bersekolah sebelumnya</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Asal Sekolah" name="namaasalsekolah" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Tempat Kelahiran
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan Kota Tempat Kelahiran sesuai dengan Akte Kelahiran Ananda</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Tempat Kelahiran" name="tempatkelahiran" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Tanggal Lahir
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan Tanggal Lahir sesuai dengan Akte Kelahiran Ananda</span>
                                    <input type="date" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" name="tanggallahir" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Tinggi Badan (dalam cm)
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan Tinggi Badan Ananda</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Cth: 100" name="tinggibadan" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Berat Badan (dalam kg)
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan Berat Badan Ananda</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Cth: 50" name="beratbadan" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Alamat
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan Alamat Domisili lengkap Ananda, sertakan Kelurahan, Kecamatan, Kota, dan Kode Pos.</span>
                                    <textarea name="alamat" id="alamat" cols="30" rows="10" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"></textarea>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Apakah Ananda tinggal bersama Orang Tua/Wali?
                                    </span>
                                    <select name="tinggal" id="tinggal" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Pilih</option>
                                        <option value="orangtua">Orang Tua</option>
                                        <option value="wali">Wali</option>
                                    </select>
                                </label>
                            </div>
                        </form>
                    </div>
                    {{-- data peserta didik --}}

                    {{-- data ayah kandung --}}
                    <input type="radio" name="my_tabs_3" class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0" aria-label="Step2" />
                    <div class="tab-content bg-white p-4 border-gray-300 w-full rounded-md">
                        <div class="mb-3 text-center">
                            <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data Ayah Kandung</h3>
                            <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">Mohon diisi sesuai dengan Kartu Keluarga & KTP. Kami tidak mengumpulkan nomor KK & KTP pada formulir ini. Data yang diisi, semata mata hanya untuk membantu dalam pengisian data Peserta Didik Baru di Dapodik</p>
                        </div>
                        <form action="">
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nama Lengkap
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan nama lengkap Ayah Kandung Ananda</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Nama Lengkap" name="nama" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nomor Handphone yang aktif
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan nomor ponsel yang aktif</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Nomor Handphone" name="nomorhandphone" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <p class="text-sm font-light text-background font-outfit p-4 rounded-md bg-secondary">Kolom dibawah ini mohon diisi sebenar-benarnya, karena akan menjadi acuan untuk pengajuan bantuan dari Dinas Pendidikan Kota Bekasi bila memenuhi syarat yang ditetapkan oleh Dinas Pendidikan Kota Bekasi.</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Pendidikan Terakhir
                                    </span>
                                    <select name="pendidikanterakhir" id="pendidikanterakhir" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Pendidikan Terakhir</option>
                                        <option value="SD/Sederajat">SD/Sederajat</option>
                                        <option value="SMP/Sederajat">SMP/Sederajat</option>
                                        <option value="SMA/Sederajat">SMA/Sederajat</option>
                                        <option value="SMK/Sederajat">SMK/Sederajat</option>
                                        <option value="D1">D1</option>
                                        <option value="D2">D2</option>
                                        <option value="D3">D3</option>
                                        <option value="D4">D4</option>
                                        <option value="S1">S1</option>
                                        <option value="S2">S2</option>
                                        <option value="S3">S3</option>
                                    </select>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Pekerjaan
                                    </span>
                                    <div class="flex flex-col gap-2 mt-3 bg-background p-2 rounded-lg border border-secondary">
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="buruh" class="radio radio-neutral" /> Buruh
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="karyawan_swasta" class="radio radio-neutral" /> Karyawan Swasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="nelayan" class="radio radio-neutral" /> Nelayan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pedagang_besar" class="radio radio-neutral" /> Pedagang Besar
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pedagang_kecil" class="radio radio-neutral" /> Pedagang Kecil
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="petani" class="radio radio-neutral" /> Petani
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="peternak" class="radio radio-neutral" /> Peternak
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pensiunan" class="radio radio-neutral" /> Pensiunan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pns_tni_polri" class="radio radio-neutral" /> PNS/TNI/Polri
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="meninggal" class="radio radio-neutral" /> Sudah Meninggal
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="tki" class="radio radio-neutral" /> Tenaga Kerja Indonesia
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="tidak_bekerja" class="radio radio-neutral" /> Tidak Bekerja
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="tidak_dapat_diterapkan" class="radio radio-neutral" /> Tidak Dapat Diterapkan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="wiraswasta" class="radio radio-neutral" /> Wiraswasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="wirausaha" class="radio radio-neutral" /> Wirausaha
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="lainnya" class="radio radio-neutral" /> Lainnya
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Penghasilan Per-bulan Ayah
                                    </span>
                                    <select name="penghasilan_ayah" id="penghasilan_ayah" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Penghasilan Per-bulan</option>
                                        <option value="kurang_dari_500000">Kurang dari Rp. 500.000,-</option>
                                        <option value="500000_sampai_999999">Rp. 500.000,- sampai Rp. 999.999,-</option>
                                        <option value="1000000_sampai_1999999">Rp. 1.000.000,- sampai Rp. 1.999.999,-</option>
                                        <option value="2000000_sampai_4999999">Rp. 2.000.000,- sampai Rp. 4.999.999,-</option>
                                        <option value="5000000_sampai_9999999">Rp. 5.000.000,- sampai Rp. 9.999.999,-</option>
                                        <option value="10000000_sampai_19999999">Rp. 10.000.000,- sampai Rp. 19.999.999,-</option>
                                        <option value="diatas_20000000">Diatas Rp. 20.000.000,-</option>
                                    </select>
                                </label>
                            </div>
                        </form>
                    </div>
                    {{-- data ayah kandung --}}

                    {{-- data ibu kandung --}}
                    <input type="radio" name="my_tabs_3" class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0" aria-label="Step3" />
                    <div class="tab-content bg-white p-4 border-gray-300 w-full rounded-md">
                        <div class="mb-3 text-center">
                            <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data Ibu Kandung</h3>
                            <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">Mohon diisi sesuai dengan Kartu Keluarga & KTP. Kami tidak mengumpulkan nomor KK & KTP pada formulir ini. Data yang diisi, semata mata hanya untuk membantu dalam pengisian data Peserta Didik Baru di Dapodik</p>
                        </div>
                        <form action="">
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nama Lengkap
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan nama lengkap Ibu Kandung Ananda</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Nama Lengkap" name="nama" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nomor Handphone yang aktif
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan nomor ponsel yang aktif</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Nomor Handphone" name="nomorhandphone" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <p class="text-sm font-light text-background font-outfit p-4 rounded-md bg-secondary">Kolom dibawah ini mohon diisi sebenar-benarnya, karena akan menjadi acuan untuk pengajuan bantuan dari Dinas Pendidikan Kota Bekasi bila memenuhi syarat yang ditetapkan oleh Dinas Pendidikan Kota Bekasi.</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Pendidikan Terakhir
                                    </span>
                                    <select name="pendidikanterakhir" id="pendidikanterakhir" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Pendidikan Terakhir</option>
                                        <option value="SD/Sederajat">SD/Sederajat</option>
                                        <option value="SMP/Sederajat">SMP/Sederajat</option>
                                        <option value="SMA/Sederajat">SMA/Sederajat</option>
                                        <option value="SMK/Sederajat">SMK/Sederajat</option>
                                        <option value="D1">D1</option>
                                        <option value="D2">D2</option>
                                        <option value="D3">D3</option>
                                        <option value="D4">D4</option>
                                        <option value="S1">S1</option>
                                        <option value="S2">S2</option>
                                        <option value="S3">S3</option>
                                    </select>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Pekerjaan
                                    </span>
                                    <div class="flex flex-col gap-2 mt-3 bg-background p-2 rounded-lg border border-secondary">
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="buruh" class="radio radio-neutral" /> Buruh
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="ibu_rumah_tangga" value="ibu_rumah_tangga" class="radio radio-neutral" /> Ibu Rumah Tangga
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="karyawan_swasta" class="radio radio-neutral" /> Karyawan Swasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="nelayan" class="radio radio-neutral" /> Nelayan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pedagang_besar" class="radio radio-neutral" /> Pedagang Besar
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pedagang_kecil" class="radio radio-neutral" /> Pedagang Kecil
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="petani" class="radio radio-neutral" /> Petani
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="peternak" class="radio radio-neutral" /> Peternak
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pensiunan" class="radio radio-neutral" /> Pensiunan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pns_tni_polri" class="radio radio-neutral" /> PNS/TNI/Polri
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="meninggal" class="radio radio-neutral" /> Sudah Meninggal
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="tki" class="radio radio-neutral" /> Tenaga Kerja Indonesia
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="tidak_bekerja" class="radio radio-neutral" /> Tidak Bekerja
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="tidak_dapat_diterapkan" class="radio radio-neutral" /> Tidak Dapat Diterapkan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="wiraswasta" class="radio radio-neutral" /> Wiraswasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="wirausaha" class="radio radio-neutral" /> Wirausaha
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="lainnya" class="radio radio-neutral" /> Lainnya
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Penghasilan Per-bulan Ibu
                                    </span>
                                    <select name="penghasilan_ibu" id="penghasilan_ibu" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Penghasilan Per-bulan</option>
                                        <option value="kurang_dari_500000">Kurang dari Rp. 500.000,-</option>
                                        <option value="500000_sampai_999999">Rp. 500.000,- sampai Rp. 999.999,-</option>
                                        <option value="1000000_sampai_1999999">Rp. 1.000.000,- sampai Rp. 1.999.999,-</option>
                                        <option value="2000000_sampai_4999999">Rp. 2.000.000,- sampai Rp. 4.999.999,-</option>
                                        <option value="5000000_sampai_9999999">Rp. 5.000.000,- sampai Rp. 9.999.999,-</option>
                                        <option value="10000000_sampai_19999999">Rp. 10.000.000,- sampai Rp. 19.999.999,-</option>
                                        <option value="diatas_20000000">Diatas Rp. 20.000.000,-</option>
                                    </select>
                                </label>
                            </div>
                        </form>
                    </div>
                    {{-- data ibu kandung --}}

                    {{-- data wali --}}
                    <input type="radio" name="my_tabs_3" class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0" aria-label="Step4" />
                    <div class="tab-content bg-white p-4 border-gray-300 w-full rounded-md">
                        <div class="mb-3 text-center">
                            <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data Wali</h3>
                            <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">Mohon diisi sesuai dengan benar. Untuk kebutuhan pendataan sekolah.</p>
                        </div>
                        <form action="">
                            <div class="mb-3">
                                <label class="block">
                                    <span class="block text-base font-medium text-neutral font-outfit">
                                        Nama Lengkap
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan nama lengkap Wali Ananda</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Nama Lengkap" name="nama" />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="block text-base font-medium text-neutral font-outfit">
                                        Nomor Handphone yang aktif
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah dengan nomor ponsel yang aktif</span>
                                    <input type="text" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3" placeholder="Nomor Handphone" name="nomorhandphone" />
                                </label>
                            </div>
                            <div class="mb-3">
                                <p class="text-sm font-light text-background font-outfit p-4 rounded-md bg-secondary">Kolom dibawah ini mohon diisi sebenar-benarnya, karena akan menjadi acuan untuk pengajuan bantuan dari Dinas Pendidikan Kota Bekasi bila memenuhi syarat yang ditetapkan oleh Dinas Pendidikan Kota Bekasi.</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="block text-base font-medium text-neutral font-outfit">
                                        Pendidikan Terakhir
                                    </span>
                                    <select name="pendidikanterakhir" id="pendidikanterakhir" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Pendidikan Terakhir</option>
                                        <option value="SD/Sederajat">SD/Sederajat</option>
                                        <option value="SMP/Sederajat">SMP/Sederajat</option>
                                        <option value="SMA/Sederajat">SMA/Sederajat</option>
                                        <option value="SMK/Sederajat">SMK/Sederajat</option>
                                        <option value="D1">D1</option>
                                        <option value="D2">D2</option>
                                        <option value="D3">D3</option>
                                        <option value="D4">D4</option>
                                        <option value="S1">S1</option>
                                        <option value="S2">S2</option>
                                        <option value="S3">S3</option>
                                    </select>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="block text-base font-medium text-neutral font-outfit">
                                        Pekerjaan
                                    </span>
                                    <div class="flex flex-col gap-2 mt-3 bg-background p-2 rounded-lg border border-secondary">
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="buruh" class="radio radio-neutral" /> Buruh
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="ibu_rumah_tangga" value="ibu_rumah_tangga" class="radio radio-neutral" /> Ibu Rumah Tangga
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="karyawan_swasta" class="radio radio-neutral" /> Karyawan Swasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="nelayan" class="radio radio-neutral" /> Nelayan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pedagang_besar" class="radio radio-neutral" /> Pedagang Besar
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pedagang_kecil" class="radio radio-neutral" /> Pedagang Kecil
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="petani" class="radio radio-neutral" /> Petani
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="peternak" class="radio radio-neutral" /> Peternak
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pensiunan" class="radio radio-neutral" /> Pensiunan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="pns_tni_polri" class="radio radio-neutral" /> PNS/TNI/Polri
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="meninggal" class="radio radio-neutral" /> Sudah Meninggal
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="tki" class="radio radio-neutral" /> Tenaga Kerja Indonesia
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="tidak_bekerja" class="radio radio-neutral" /> Tidak Bekerja
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="tidak_dapat_diterapkan" class="radio radio-neutral" /> Tidak Dapat Diterapkan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="wiraswasta" class="radio radio-neutral" /> Wiraswasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="wirausaha" class="radio radio-neutral" /> Wirausaha
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan" value="lainnya" class="radio radio-neutral" /> Lainnya
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="block text-base font-medium text-neutral font-outfit">
                                        Penghasilan Per-bulan Wali
                                    </span>
                                    <select name="penghasilan_ibu" id="penghasilan_ibu" class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Penghasilan Per-bulan</option>
                                        <option value="kurang_dari_500000">Kurang dari Rp. 500.000,-</option>
                                        <option value="500000_sampai_999999">Rp. 500.000,- sampai Rp. 999.999,-</option>
                                        <option value="1000000_sampai_1999999">Rp. 1.000.000,- sampai Rp. 1.999.999,-</option>
                                        <option value="2000000_sampai_4999999">Rp. 2.000.000,- sampai Rp. 4.999.999,-</option>
                                        <option value="5000000_sampai_9999999">Rp. 5.000.000,- sampai Rp. 9.999.999,-</option>
                                        <option value="10000000_sampai_19999999">Rp. 10.000.000,- sampai Rp. 19.999.999,-</option>
                                        <option value="diatas_20000000">Diatas Rp. 20.000.000,-</option>
                                    </select>
                                </label>
                            </div>
                        </form>
                    </div>
                    {{-- data wali --}}

                    {{-- data persyaratan --}}
                    <input type="radio" name="my_tabs_3" class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0" aria-label="Step5" />
                    <div class="tab-content bg-white p-4 border-gray-300 w-full rounded-md">
                        <div class="mb-3 text-center">
                            <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data Persyaratan</h3>
                            <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">Mohon diisi sesuai dengan Akte Kelahiran dan Kartu Keluarga.Kami tidak mengumpulkan nomor KK pada formulir ini. Data yang diisi, semata mata hanya untuk membantu dalam pengisian data Peserta Didik Baru di Dapodik</p>
                        </div>
                        <form action="">
                            <label class="block mb-4">
                                <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">Phas Foto 3x4</span>
                                <input type="file" class="file-input file-input-neutral mt-3" />
                            </label>
                            <label class="block mb-4">
                                <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">Akte Kelahiran</span>
                                <input type="file" class="file-input file-input-neutral mt-3" />
                            </label>
                            <label class="block mb-4">
                                <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">Kartu Keluarga (KK)</span>
                                <input type="file" class="file-input file-input-neutral mt-3" />
                            </label>
                            <label class="block mb-4">
                                <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">KTP Ayah</span>
                                <input type="file" class="file-input file-input-neutral mt-3" />
                            </label>
                            <label class="block">
                                <span class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">KTP Ibu</span>
                                <input type="file" class="file-input file-input-neutral mt-3" />
                            </label>
                        </form>
                        {{-- Button Kirim --}}
                        <div class="mt-6 flex gap-4 justify-start sm:gap-3">
                            <button type="submit" class="text-white font-outfit bg-secondary focus:ring-2 focus:outline-none focus:ring-secondary font-medium rounded-lg text-base w-full sm:w-auto px-5 py-2.5 text-center">Submit</button>
                            <button type="button" class="text-white font-outfit bg-red-600 focus:ring-2 focus:outline-none focus:ring-red-600 font-medium rounded-lg text-base w-full sm:w-auto px-5 py-2.5 text-center">Batal</button>
                        </div>
                        {{-- Button Kirim --}}
                    </div>
                    {{-- data persyaratan --}}
                </div>
            </div>
            {{-- form online ppdb --}}
        </div>
    </section>
    {{-- form online PPDB --}}

    {{-- footer --}}
      @include('footer.footer')
    {{-- footer --}}
  </body>
</html>
