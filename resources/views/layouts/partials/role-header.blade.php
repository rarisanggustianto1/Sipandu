@php
    $user = auth()->user();
    $menuLabels = [
        'dinas' => [
            'dashboard' => 'Dashboard',
            'puskesmas' => 'Puskesmas',
            'edukasi' => 'Edukasi',
            'laporan' => 'Laporan Wilayah',
        ],
        'puskesmas' => [
            'dashboard' => 'Dashboard',
            'posyandu' => 'Data Posyandu',
            'peserta' => 'Data Peserta & KIA',
            'kader' => 'Kelola Akun Kader',
            'kegiatan' => 'Kelola Kegiatan',
            'imunisasi' => 'Kelola Imunisasi',
            'laporan-bulanan' => 'Laporan Bulanan ke Dinas',
            'monitoring' => 'Monitoring Perkembangan',
        ],
        'kader' => [
            'dashboard' => 'Dashboard',
            'jadwal' => 'Jadwal',
            'peserta' => 'Peserta',
            'pemeriksaan' => 'Pemeriksaan',
            'imunisasi' => 'Imunisasi',
            'monitoring' => 'Monitoring',
        ],
        'peserta' => [
            'dashboard' => 'Dashboard',
            'jadwal' => 'Jadwal Posyandu',
            'data' => 'Rekam Medis (KMS)',
            'keluarga' => 'Anggota Keluarga',
            'edukasi' => 'Edukasi Kesehatan',
        ],
    ];
    $routeSegments = explode('.', request()->route()?->getName() ?? '');
    $activeMenu = $menuLabels[$routeSegments[0] ?? ''][$routeSegments[1] ?? ''] ?? 'Profil Akun';

    $roleDetails = match (true) {
        in_array($user->role, ['dinas_kesehatan', 'dinas'], true) => [
            'name' => $user->dinasKesehatan?->nama_dinas ?? 'Dinas Kesehatan',
            'address' => $user->dinasKesehatan?->alamat,
            'description' => 'Pantau layanan kesehatan di wilayah Anda.',
        ],
        in_array($user->role, ['tenaga_kesehatan', 'puskesmas'], true) => [
            'name' => $user->puskesmas?->nama_puskesmas ?? 'Puskesmas',
            'address' => $user->puskesmas?->alamat,
            'description' => 'Kelola layanan Puskesmas dan Posyandu binaan Anda.',
        ],
        in_array($user->role, ['kader', 'kader_posyandu'], true) => [
            'name' => $user->posyandu?->nama_posyandu ?? 'Posyandu Anda',
            'address' => $user->posyandu?->alamat,
            'description' => 'Data di halaman ini hanya mencakup Posyandu Anda.',
        ],
        default => [
            'name' => $user->keluarga?->nama_kepala_keluarga ?? 'Keluarga SIPANDU',
            'address' => $user->keluarga?->alamat,
            'description' => 'Pantau layanan dan data kesehatan keluarga Anda.',
        ],
    };
@endphp

<header aria-label="{{ $activeMenu }}" class="flex flex-col justify-between gap-4 rounded-3xl bg-gradient-to-r from-teal-900 to-emerald-700 p-6 text-white sm:flex-row sm:items-center">
    <div>
        <p class="text-sm text-teal-100">{{ $roleDetails['name'] }}</p>
        <h1 class="mt-1 text-2xl font-black">{{ $activeMenu }}</h1>
        <p class="mt-2 text-sm text-teal-50">Halo, {{ $user->name }}. {{ $roleDetails['description'] }}</p>
        @if ($roleDetails['address'])
            <p class="mt-1 text-sm text-teal-100">{{ $roleDetails['address'] }}</p>
        @endif
    </div>
    @if ($showActions ?? false)
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('kader.peserta.create') }}" class="rounded-xl bg-white px-4 py-3 text-sm font-bold text-teal-900">Tambah peserta</a>
            <a href="{{ route('kader.pemeriksaan.index') }}" class="rounded-xl bg-emerald-500 px-4 py-3 text-sm font-bold text-white">Catat pemeriksaan</a>
        </div>
    @endif
</header>
