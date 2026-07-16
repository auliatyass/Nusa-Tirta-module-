<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/desa/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/admin/login');
})->name('desa.logout');

Route::get('/admin/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/admin/login');
})->name('admin.logout');

Route::get('/app/warga/{id}/edit', function ($id) {
    if (!Auth::check()) return redirect('/admin/login');
    $warga = \App\Models\Warga::findOrFail($id);
    return view('filament.desa.pages.edit-warga', ['warga' => $warga]);
})->middleware(['auth'])->name('desa.edit-warga');

Route::post('/app/warga/{id}/update', function ($id) {
    $warga = \App\Models\Warga::findOrFail($id);
    $warga->update([
        'nama_lengkap'   => request('nama_lengkap'),
        'alamat'         => request('alamat'),
        'nik_enkripsi'   => request('nik_enkripsi'),
        'no_kk_enkripsi' => request('no_kk_enkripsi'),
        'tempat_lahir'   => request('tempat_lahir'),
        'tgl_lahir'      => request('tgl_lahir'),
        'jenis_kelamin'  => request('jenis_kelamin'),
        'agama'          => request('agama'),
        'status_nikah'   => request('status_nikah'),
        'pekerjaan'      => request('pekerjaan'),
        'telepon'        => request('telepon'),
        'email'          => request('email'),
        'aktif'          => request('aktif') ? 1 : 0,
    ]);
    return redirect('/desa/wargas')->with('success', 'Data warga berhasil diperbarui!');
})->middleware(['auth'])->name('desa.update-warga');

Route::get('/app/view-warga', function () {
    if (!Auth::check()) return redirect('/admin/login');
    $warga = \App\Models\Warga::findOrFail(request('id'));
    return view('filament.desa.pages.view-warga', ['warga' => $warga]);
})->middleware(['auth'])->name('desa.view-warga');

Route::get('/app/jadikan-kasir/{id}', function ($id) {
    $warga       = \App\Models\Warga::findOrFail($id);
    $tenantId    = Auth::user()->tenant_id;
    $kasirRoleId = '8e41623b-4c89-11f1-903d-d8d09008ad8a';
    \App\Models\User::where('tenant_id', $tenantId)->where('role_id', $kasirRoleId)->delete();
    \App\Models\User::create([
        'id'        => \Illuminate\Support\Str::uuid(),
        'NAME'      => $warga->nama_lengkap,
        'username'  => 'kasir_' . \Illuminate\Support\Str::slug(Auth::user()->NAME, '_'),
        'email'     => $warga->email ?? 'kasir_' . $tenantId . '@nusaeka.com',
        'PASSWORD'  => \Illuminate\Support\Facades\Hash::make('123456789'),
        'password'  => \Illuminate\Support\Facades\Hash::make('123456789'),
        'role_id'   => $kasirRoleId,
        'tenant_id' => $tenantId,
        'is_active' => true,
    ]);
    return redirect()->back()->with('success', 'Berhasil dijadikan kasir!');
})->middleware(['auth'])->name('desa.jadikan-kasir');

Route::get('/app/jadikan-petugas/{id}', function ($id) {
    $warga         = \App\Models\Warga::findOrFail($id);
    $tenantId      = Auth::user()->tenant_id;
    $petugasRoleId = '8e417333-4c89-11f1-903d-d8d09008ad8a';
    \App\Models\User::where('tenant_id', $tenantId)->where('role_id', $petugasRoleId)->delete();
    \App\Models\User::create([
        'id'        => \Illuminate\Support\Str::uuid(),
        'NAME'      => $warga->nama_lengkap,
        'username'  => 'petugas_' . \Illuminate\Support\Str::slug(Auth::user()->NAME, '_'),
        'email'     => $warga->email ?? 'petugas_' . $tenantId . '@nusaeka.com',
        'PASSWORD'  => \Illuminate\Support\Facades\Hash::make('123456789'),
        'password'  => \Illuminate\Support\Facades\Hash::make('123456789'),
        'role_id'   => $petugasRoleId,
        'tenant_id' => $tenantId,
        'is_active' => true,
    ]);
    return redirect()->back()->with('success', 'Berhasil dijadikan petugas lapangan!');
})->middleware(['auth'])->name('desa.jadikan-petugas');

Route::get('/app/cetak-qr/{id}', function ($id) {
    $meteran = \App\Models\Meteran::with(['pelanggan.warga', 'tarif'])->findOrFail($id);
    return view('filament.desa.pages.cetak-qr', ['meteran' => $meteran]);
})->middleware(['auth'])->name('desa.cetak-qr');

Route::get('/petugas/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/admin/login');
})->name('petugas.logout');

Route::get('/kasir/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/admin/login');
})->name('kasir.logout');

Route::get('/kasir/cetak-struk/{id}', function ($id) {
    $tagihan = \App\Models\TagihanAir::with([
        'pencatatan.meteran.pelanggan.warga',
        'pencatatan.meteran.tarif',
    ])->findOrFail($id);
    return view('filament.kasir.pages.cetak-struk', ['tagihan' => $tagihan]);
})->middleware(['auth'])->name('kasir.cetak-struk');

Route::get('/pelanggan/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/admin/login');
})->name('pelanggan.logout');

Route::get('/daftar-desa', function () {
    return view('daftar-desa');
})->name('daftar-desa');

Route::post('/daftar-desa', function () {
    $data = request()->all();

    if (\App\Models\Tenant::where('email', $data['email'])->exists()) {
        return redirect('/daftar-desa')
            ->with('error', 'Email ' . $data['email'] . ' sudah terdaftar. Gunakan email lain.');
    }

    if (\App\Models\Tenant::where('village_code', $data['village_code'])->exists()) {
        return redirect('/daftar-desa')
            ->with('error', 'Desa ini sudah terdaftar di sistem.');
    }

    $village = \Laravolt\Indonesia\Models\Village::where('code', $data['village_code'])->first();

    $subdomain     = \Illuminate\Support\Str::slug($village->name ?? 'desa');
    $subdomainAsli = $subdomain;
    $counter       = 1;
    while (\App\Models\Tenant::where('subdomain', $subdomain)->exists()) {
        $subdomain = $subdomainAsli . '-' . $counter;
        $counter++;
    }

    $tenant = \App\Models\Tenant::create([
        'id'                => \Illuminate\Support\Str::uuid(),
        'NAME'              => $village->name ?? 'Desa Baru',
        'CODE'              => $data['CODE'],
        'subdomain'         => $subdomain,
        'province'          => $data['province'],
        'regency'           => $data['regency'],
        'district'          => $data['district'],
        'village_code'      => $data['village_code'],
        'village_head_name' => $data['village_head_name'] ?? null,
        'email'             => $data['email'],
        'phone'             => $data['phone'] ?? null,
        'address'           => $data['address'] ?? null,
        'STATUS'            => 'active',
    ]);

    $username     = 'desa_' . \Illuminate\Support\Str::slug($village->name ?? 'desa', '_');
    $usernameAsli = $username;
    $counter      = 1;
    while (\App\Models\User::where('username', $username)->exists()) {
        $username = $usernameAsli . '_' . $counter;
        $counter++;
    }

    \App\Models\User::create([
        'id'        => \Illuminate\Support\Str::uuid(),
        'NAME'      => $village->name ?? 'Desa Baru',
        'username'  => $username,
        'email'     => $username . '@nusaeka.com',
        'PASSWORD'  => \Illuminate\Support\Facades\Hash::make('123456789'),
        'password'  => \Illuminate\Support\Facades\Hash::make('123456789'),
        'role_id'   => 'c4f4c4b8-4c7c-11f1-903d-d8d09008ad8a',
        'tenant_id' => $tenant->id,
        'is_active' => true,
    ]);

    return redirect('/sukses-daftar-desa')->with([
        'nama_desa' => $village->name ?? 'Desa Baru',
        'username'  => $username,
        'password'  => '123456789',
    ]);
})->name('daftar-desa.store');

Route::get('/sukses-daftar-desa', function () {
    if (!session('username')) {
        return redirect('/daftar-desa');
    }
    return view('sukses-daftar-desa');
})->name('sukses-daftar-desa');

Route::get('/api/wilayah/kabupaten', function () {
    return \Laravolt\Indonesia\Models\City::where('province_code', request('province'))->orderBy('name')->get(['code', 'name']);
});

Route::get('/api/wilayah/kecamatan', function () {
    return \Laravolt\Indonesia\Models\District::where('city_code', request('regency'))->orderBy('name')->get(['code', 'name']);
});

Route::get('/api/wilayah/desa', function () {
    return \Laravolt\Indonesia\Models\Village::where('district_code', request('district'))->orderBy('name')->get(['code', 'name']);
});

Route::get('/kasir/tunggakan-pelanggan', function () {
    if (!\Illuminate\Support\Facades\Auth::check()) {
        return redirect('/admin/login');
    }
    return view('filament.kasir.pages.tunggakan-pelanggan');
})->middleware(['auth']);

Route::get('/kasir/detail-tunggakan/{idWarga}', function ($idWarga) {
    if (!\Illuminate\Support\Facades\Auth::check()) {
        return redirect('/admin/login');
    }
    return view('filament.kasir.pages.detail-tunggakan', ['idWarga' => $idWarga]);
})->middleware(['auth']);