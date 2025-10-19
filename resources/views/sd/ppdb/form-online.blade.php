<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Form Online SPMB | ISLAM NURUL FIRDAUS</title>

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
    @include('sd.navbar.navbar')
    {{-- navbar --}}

    {{-- form online PPDB --}}
    <section class="mb-20">
        <div class="bg-no-repeat bg-cover bg-[url(/public/assets/bg-pattern.png)] pt-10"
            style="background-position: center;">
            <div class="w-full px-4 md:px-10 lg:px-20">
                <div class="flex flex-col items-center justify-center gap-3 pb-10">
                    <h1 class="text-2xl font-bold lg:text-4xl text-primary font-outfit">ISLAM <span
                            class="text-accent">NURUL</span> <span class="text-secondary">FIRDAUS</span></h1>
                    <h3 class="text-xl font-semibold text-center lg:text-2xl text-secondary font-outfit">Form Online
                        SPMB</h3>
                </div>
            </div>
        </div>

        <div class="px-4 mt-10 md:px-10 lg:px-20">
            {{-- form online ppdb --}}
            <div class="w-full mx-auto lg:max-w-screen-lg">
                <form action="{{ route('form-online.sd.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div role="tablist" class="w-full overflow-x-auto tabs tabs-lifted flex-nowrap">
                        {{-- data peserta didik --}}
                        <input type="radio" name="my_tabs_3"
                            class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0"
                            aria-label="Step1" checked="checked" />
                        <div class="w-full p-4 bg-white border-gray-300 rounded-md tab-content">
                            <div class="mb-3 text-center">
                                <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data
                                    Peserta Didik</h3>
                                <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">Mohon
                                    diisi sesuai dengan Akte Kelahiran dan Kartu Keluarga.Kami tidak mengumpulkan nomor
                                    KK pada formulir ini. Data yang diisi, semata mata hanya untuk membantu dalam
                                    pengisian data Peserta Didik Baru di Dapodik</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nama Lengkap Calon Peserta Didik
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan Nama Lengkap sesuai dengan Akte Kelahiran Ananda</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Nama Lengkap" name="nama" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Jenis Kelamin
                                    </span>
                                    <select name="jk" id="jenis_kelamin"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki">Laki - laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nama Sekolah Asal
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan nama Taman Kanak-Kanak (TK) atau Pendidikan Anak Usia Dini (PAUD) tempat
                                        Ananda bersekolah sebelumnya</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Asal Sekolah" name="sekolah-asal" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Tempat Kelahiran
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan Kota Tempat Kelahiran sesuai dengan Akte Kelahiran Ananda</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Tempat Kelahiran" name="tempat-lahir" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Tanggal Lahir
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan Tanggal Lahir sesuai dengan Akte Kelahiran Ananda</span>
                                    <input type="date"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        name="tanggal-lahir" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Tinggi Badan (dalam cm)
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan Tinggi Badan Ananda</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Cth: 100" name="tinggi-badan" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Berat Badan (dalam kg)
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan Berat Badan Ananda</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Cth: 50" name="berat-badan" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Alamat
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan Alamat Domisili lengkap Ananda, sertakan Kelurahan, Kecamatan, Kota, dan
                                        Kode Pos.</span>
                                    <textarea name="alamat" id="alamat" cols="30" rows="10" required
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"></textarea>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Apakah Ananda tinggal bersama Orang Tua/Wali?
                                    </span>
                                    <select name="jenis-tinggal" id="tinggal" required
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Pilih</option>
                                        <option value="Bersama Orang Tua">Bersama Orang Tua</option>
                                        <option value="Bersama Wali">Bersama Wali</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                        {{-- data peserta didik --}}

                        {{-- data ayah kandung --}}
                        <input type="radio" name="my_tabs_3"
                            class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0"
                            aria-label="Step2" />
                        <div class="w-full p-4 bg-white border-gray-300 rounded-md tab-content">
                            <div class="mb-3 text-center">
                                <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data Ayah
                                    Kandung</h3>
                                <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">
                                    Mohon diisi sesuai dengan Kartu Keluarga & KTP. Kami tidak mengumpulkan nomor KK &
                                    KTP pada formulir ini. Data yang diisi, semata mata hanya untuk membantu dalam
                                    pengisian data Peserta Didik Baru di Dapodik</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nama Lengkap
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan nama lengkap Ayah Kandung Ananda</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Nama Lengkap" name="nama-ayah" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nomor Handphone yang aktif
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan nomor ponsel yang aktif</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Nomor Handphone" name="hp-ayah" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <p class="p-4 text-sm font-light rounded-md text-background font-outfit bg-secondary">
                                    Kolom dibawah ini mohon diisi sebenar-benarnya, karena akan menjadi acuan untuk
                                    pengajuan bantuan dari Dinas Pendidikan Kota Bekasi bila memenuhi syarat yang
                                    ditetapkan oleh Dinas Pendidikan Kota Bekasi.</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Pendidikan Terakhir
                                    </span>
                                    <select name="jenjang-pendidikan-ayah" id="pendidikanterakhir" required
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Pendidikan Terakhir</option>
                                        <option value="Tidak Sekolah">Tidak Sekolah</option>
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
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Pekerjaan
                                    </span>
                                    <div
                                        class="flex flex-col gap-2 p-2 mt-3 border rounded-lg bg-background border-secondary">
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Buruh"
                                                class="radio radio-neutral" /> Buruh
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Karyawan Swasta"
                                                class="radio radio-neutral" /> Karyawan Swasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Nelayan"
                                                class="radio radio-neutral" /> Nelayan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Pedagang Besar"
                                                class="radio radio-neutral" /> Pedagang Besar
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Pedagang Kecil"
                                                class="radio radio-neutral" /> Pedagang Kecil
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Petani"
                                                class="radio radio-neutral" /> Petani
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Peternak"
                                                class="radio radio-neutral" /> Peternak
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Pensiunan"
                                                class="radio radio-neutral" /> Pensiunan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="PNS/TNI/POLRI"
                                                class="radio radio-neutral" /> PNS/TNI/POLRI
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Sudah Meninggal"
                                                class="radio radio-neutral" /> Sudah Meninggal
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="TKI"
                                                class="radio radio-neutral" /> Tenaga Kerja Indonesia
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Tidak Bekerja"
                                                class="radio radio-neutral" /> Tidak Bekerja
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Wiraswasta"
                                                class="radio radio-neutral" /> Wiraswasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Wirausaha"
                                                class="radio radio-neutral" /> Wirausaha
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah" value="Lainnya"
                                                class="radio radio-neutral" /> Lainnya
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ayah"
                                                value="Tidak Dapat Diterapkan" class="radio radio-neutral" /> Tidak
                                            Dapat Diterapkan
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Penghasilan Per-bulan Ayah
                                    </span>
                                    <select name="penghasilan-ayah" id="penghasilan_ayah" required
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Penghasilan Per-bulan</option>
                                        <option value="Kurang dari Rp. 500.000">Kurang dari Rp. 500.000</option>
                                        <option value="Rp. 500.000 - Rp. 999.999">Rp. 500.000 - Rp. 999.999
                                        </option>
                                        <option value="Rp. 1.000.000 - Rp. 1.999.999">Rp. 1.000.000 - Rp. 1.999.999
                                        </option>
                                        <option value="Rp. 2.000.000 - Rp. 4.999.999">Rp. 2.000.000 - Rp. 4.999.999
                                        </option>
                                        <option value="Rp. 5.000.000 - Rp. 9.999.999">Rp. 5.000.000 - Rp. 9.999.999
                                        </option>
                                        <option value="Rp. 10.000.000 - Rp. 19.999.999">
                                            Rp. 10.000.000 - Rp. 19.999.999</option>
                                        <option value="Diatas Rp. 20.000.000">Diatas Rp. 20.000.000</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                        {{-- data ayah kandung --}}

                        {{-- data ibu kandung --}}
                        <input type="radio" name="my_tabs_3"
                            class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0"
                            aria-label="Step3" />
                        <div class="w-full p-4 bg-white border-gray-300 rounded-md tab-content">
                            <div class="mb-3 text-center">
                                <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data Ibu
                                    Kandung</h3>
                                <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">
                                    Mohon diisi sesuai dengan Kartu Keluarga & KTP. Kami tidak mengumpulkan nomor KK &
                                    KTP pada formulir ini. Data yang diisi, semata mata hanya untuk membantu dalam
                                    pengisian data Peserta Didik Baru di Dapodik</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nama Lengkap
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan nama lengkap Ibu Kandung Ananda</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Nama Lengkap" name="nama-ibu" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Nomor Handphone yang aktif
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan nomor ponsel yang aktif</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Nomor Handphone" name="hp-ibu" required />
                                </label>
                            </div>
                            <div class="mb-3">
                                <p class="p-4 text-sm font-light rounded-md text-background font-outfit bg-secondary">
                                    Kolom dibawah ini mohon diisi sebenar-benarnya, karena akan menjadi acuan untuk
                                    pengajuan bantuan dari Dinas Pendidikan Kota Bekasi bila memenuhi syarat yang
                                    ditetapkan oleh Dinas Pendidikan Kota Bekasi.</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Pendidikan Terakhir
                                    </span>
                                    <select name="jenjang-pendidikan-ibu" id="pendidikanterakhir" required
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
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
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Pekerjaan
                                    </span>
                                    <div
                                        class="flex flex-col gap-2 p-2 mt-3 border rounded-lg bg-background border-secondary">
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Buruh"
                                                class="radio radio-neutral" /> Buruh
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Ibu Rumah Tangga"
                                                class="radio radio-neutral" /> Ibu Rumah Tangga
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Karyawan Swasta"
                                                class="radio radio-neutral" /> Karyawan Swasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Nelayan"
                                                class="radio radio-neutral" /> Nelayan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Pedagang Besar"
                                                class="radio radio-neutral" /> Pedagang Besar
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Pedagang Kecil"
                                                class="radio radio-neutral" /> Pedagang Kecil
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Petani"
                                                class="radio radio-neutral" /> Petani
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Peternak"
                                                class="radio radio-neutral" /> Peternak
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Pensiunan"
                                                class="radio radio-neutral" /> Pensiunan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="PNS/TNI/POLRI"
                                                class="radio radio-neutral" /> PNS/TNI/POLRI
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Sudah Meninggal"
                                                class="radio radio-neutral" /> Sudah Meninggal
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="TKI"
                                                class="radio radio-neutral" /> Tenaga Kerja Indonesia
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Tidak Bekerja"
                                                class="radio radio-neutral" /> Tidak Bekerja
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Wiraswasta"
                                                class="radio radio-neutral" /> Wiraswasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Wirausaha"
                                                class="radio radio-neutral" /> Wirausaha
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Lainnya"
                                                class="radio radio-neutral" /> Lainnya
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-ibu" value="Tidak Dapat Diterapkan"
                                                class="radio radio-neutral" /> Tidak Dapat Diterapkan
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span
                                        class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">
                                        Penghasilan Per-bulan Ibu
                                    </span>
                                    <select name="penghasilan-ibu" id="penghasilan_ibu" required
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Penghasilan Per-bulan</option>
                                        <option value="Kurang dari Rp. 500.000">Kurang dari Rp. 500.000</option>
                                        <option value="Rp. 500.000 - Rp. 999.999">Rp. 500.000 - Rp. 999.999
                                        </option>
                                        <option value="Rp. 1.000.000 - Rp. 1.999.999">Rp. 1.000.000 - Rp. 1.999.999
                                        </option>
                                        <option value="Rp. 2.000.000 - Rp. 4.999.999">Rp. 2.000.000 - Rp. 4.999.999
                                        </option>
                                        <option value="Rp. 5.000.000 - Rp. 9.999.999">Rp. 5.000.000 - Rp. 9.999.999
                                        </option>
                                        <option value="Rp. 10.000.000 - Rp. 19.999.999">
                                            Rp. 10.000.000 - Rp. 19.999.999</option>
                                        <option value="Diatas Rp. 20.000.000">Diatas Rp. 20.000.000</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                        {{-- data ibu kandung --}}

                        {{-- data wali --}}
                        <input type="radio" name="my_tabs_3"
                            class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0"
                            aria-label="Step4" />
                        <div class="w-full p-4 bg-white border-gray-300 rounded-md tab-content">
                            <div class="mb-3 text-center">
                                <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data Wali
                                </h3>
                                <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">
                                    Mohon diisi sesuai dengan benar. Untuk kebutuhan pendataan sekolah.</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="block text-base font-medium text-neutral font-outfit">
                                        Nama Lengkap
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan nama lengkap Wali Ananda</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Nama Lengkap" name="nama-wali" />
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="block text-base font-medium text-neutral font-outfit">
                                        Nomor Handphone yang aktif
                                    </span>
                                    <span class="text-sm font-light text-gray-400 font-outfit">Isilah kolom dibawah
                                        dengan nomor ponsel yang aktif</span>
                                    <input type="text"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3"
                                        placeholder="Nomor Handphone" name="hp-wali" />
                                </label>
                            </div>
                            <div class="mb-3">
                                <p class="p-4 text-sm font-light rounded-md text-background font-outfit bg-secondary">
                                    Kolom dibawah ini mohon diisi sebenar-benarnya, karena akan menjadi acuan untuk
                                    pengajuan bantuan dari Dinas Pendidikan Kota Bekasi bila memenuhi syarat yang
                                    ditetapkan oleh Dinas Pendidikan Kota Bekasi.</p>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="block text-base font-medium text-neutral font-outfit">
                                        Pendidikan Terakhir
                                    </span>
                                    <select name="jenjang-pendidikan-wali" id="pendidikanterakhir"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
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
                                    <div
                                        class="flex flex-col gap-2 p-2 mt-3 border rounded-lg bg-background border-secondary">
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Buruh"
                                                class="radio radio-neutral" /> Buruh
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Ibu Rumah Tangga"
                                                class="radio radio-neutral" /> Ibu Rumah Tangga
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Karyawan Swasta"
                                                class="radio radio-neutral" /> Karyawan Swasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Nelayan"
                                                class="radio radio-neutral" /> Nelayan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Pedagang Besar"
                                                class="radio radio-neutral" /> Pedagang Besar
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Pedagang Kecil"
                                                class="radio radio-neutral" /> Pedagang Kecil
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Petani"
                                                class="radio radio-neutral" /> Petani
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Peternak"
                                                class="radio radio-neutral" /> Peternak
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Pensiunan"
                                                class="radio radio-neutral" /> Pensiunan
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="PNS/TNI/POLRI"
                                                class="radio radio-neutral" /> PNS/TNI/POLRI
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Sudah Meninggal"
                                                class="radio radio-neutral" /> Sudah Meninggal
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="TKI"
                                                class="radio radio-neutral" /> Tenaga Kerja Indonesia
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Tidak Bekerja"
                                                class="radio radio-neutral" /> Tidak Bekerja
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Wiraswasta"
                                                class="radio radio-neutral" /> Wiraswasta
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Wirausaha"
                                                class="radio radio-neutral" /> Wirausaha
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali" value="Lainnya"
                                                class="radio radio-neutral" /> Lainnya
                                        </div>
                                        <div class="text-neutral font-outfit">
                                            <input type="radio" name="pekerjaan-wali"
                                                value="Tidak Dapat Diterapkan" class="radio radio-neutral" /> Tidak
                                            Dapat Diterapkan
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="block">
                                    <span class="block text-base font-medium text-neutral font-outfit">
                                        Penghasilan Per-bulan Wali
                                    </span>
                                    <select name="penghasilan-wali" id="penghasilan_ibu"
                                        class="bg-background border border-secondary text-neutral font-outfit text-base focus:ring-secondary focus:border-secondary block w-full p-2.5 rounded-lg mt-3">
                                        <option value="">Penghasilan Per-bulan</option>
                                        <option value="Kurang dari Rp. 500.000">Kurang dari Rp. 500.000</option>
                                        <option value="Rp. 500.000 - Rp. 999.999">Rp. 500.000 - Rp. 999.999
                                        </option>
                                        <option value="Rp. 1.000.000 - Rp. 1.999.999">Rp. 1.000.000 - Rp. 1.999.999
                                        </option>
                                        <option value="Rp. 2.000.000 - Rp. 4.999.999">Rp. 2.000.000 - Rp. 4.999.999
                                        </option>
                                        <option value="Rp. 5.000.000 - Rp. 9.999.999">Rp. 5.000.000 - Rp. 9.999.999
                                        </option>
                                        <option value="Rp. 10.000.000 - Rp. 19.999.999">
                                            Rp. 10.000.000 - Rp. 19.999.999</option>
                                        <option value="Diatas Rp. 20.000.000">Diatas Rp. 20.000.000</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                        {{-- data wali --}}

                        {{-- data persyaratan --}}
                        <input type="radio" name="my_tabs_3"
                            class="tab whitespace-nowrap focus:outline-none focus:ring-0 focus:ring-offset-0"
                            aria-label="Step5" />
                        <div class="w-full p-4 bg-white border-gray-300 rounded-md tab-content">
                            <div class="mb-3 text-center">
                                <h3 class="pb-3 text-xl font-semibold md:text-2xl text-secondary font-outfit">Data
                                    Persyaratan</h3>
                                <p class="p-3 text-sm font-light text-gray-500 bg-gray-100 rounded-md font-outfit">
                                    Mohon diisi sesuai dengan Akte Kelahiran dan Kartu Keluarga.Kami tidak mengumpulkan
                                    nomor KK pada formulir ini. Data yang diisi, semata mata hanya untuk membantu dalam
                                    pengisian data Peserta Didik Baru di Dapodik</p>
                            </div>
                            <label class="block mb-4">
                                <span
                                    class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">Phas
                                    Foto 3x4</span>
                                <input type="file" class="mt-3 file-input file-input-neutral" name="foto"
                                    required accept="image/*" />
                            </label>
                            <label class="block mb-4">
                                <span
                                    class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">Foto
                                    Akte
                                    Kelahiran</span>
                                <input type="file" class="mt-3 file-input file-input-neutral" name="foto-akte"
                                    required accept="image/*" />
                            </label>
                            <label class="block mb-4">
                                <span
                                    class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">Foto
                                    Kartu
                                    Keluarga (KK)</span>
                                <input type="file" class="mt-3 file-input file-input-neutral" name="foto-kk"
                                    required accept="image/*" />
                            </label>
                            <label class="block mb-4">
                                <span
                                    class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">Foto
                                    KTP
                                    Ayah</span>
                                <input type="file" class="mt-3 file-input file-input-neutral" name="foto-ktp-ayah"
                                    accept="image/*" />
                            </label>
                            <label class="block">
                                <span
                                    class="after:content-['*'] after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">Foto
                                    KTP
                                    Ibu</span>
                                <input type="file" class="mt-3 file-input file-input-neutral" name="foto-ktp-ibu"
                                    accept="image/*" />
                            </label>
                            <label class="block mt-3">
                                <span
                                    class="after:ml-0.5 after:text-red-500 block text-base font-medium text-neutral font-outfit">Foto
                                    KTP
                                    Wali</span>
                                <input type="file" class="mt-3 file-input file-input-neutral" name="foto-ktp-wali"
                                    accept="image/*" />
                            </label>
                            {{-- Button Kirim --}}
                            <div class="flex justify-start gap-4 mt-6 sm:gap-3">
                                <button type="submit"
                                    class="text-white font-outfit bg-secondary focus:ring-2 focus:outline-none focus:ring-secondary font-medium rounded-lg text-base w-full sm:w-auto px-5 py-2.5 text-center">Submit</button>
                                <button type="button"
                                    class="text-white font-outfit bg-red-600 focus:ring-2 focus:outline-none focus:ring-red-600 font-medium rounded-lg text-base w-full sm:w-auto px-5 py-2.5 text-center">Batal</button>
                            </div>
                            {{-- Button Kirim --}}
                        </div>
                        {{-- data persyaratan --}}
                    </div>
                </form>
            </div>
            {{-- form online ppdb --}}
        </div>
    </section>
    {{-- form online PPDB --}}

    {{-- footer --}}
    @include('sd.footer.footer')
    {{-- footer --}}


    {{-- sukses --}}
     <!-- Popup sukses -->
     <div class="popup-overlay" id="popup-overlay"></div>
     <div class="popup" id="popup">
         <h2>Sukses!</h2>
         <p>Pendaftaran Berhasil</p> <button onclick="closePopup()">Tutup</button>
     </div>
 
     @if (session('success'))
         <script>
             document.addEventListener('DOMContentLoaded', function() {
                 showPopup();
             });
         </script>
     @endif
    {{-- sukses --}}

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

    {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session('success'))
            Swal.fire({
                toast: true,
                icon: 'success',
                title: '{{ session('success') }}',
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if (session('error'))
            Swal.fire({
                toast: true,
                icon: 'error',
                title: '{{ session('error') }}',
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif
    </script> --}}

</body>

</html>

 {{-- done --}}
