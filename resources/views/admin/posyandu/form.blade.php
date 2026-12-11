@extends('layouts.panel')
@php
    $editing = $posyandu->exists;
    $title = $editing ? 'Ubah Posyandu' : 'Tambah Posyandu';
    $crumbs = ['Data Posyandu' => route('admin.posyandu.index'), $title => null];
    $close = $editing ? route('admin.posyandu.show', $posyandu) : route('admin.posyandu.index');

    // Opsi wilayah dirender di server agar form tetap berfungsi tanpa JavaScript; JS hanya membuat dropdown bertingkat.
    $province = old('province', $posyandu->province ?? 'Jawa Timur');
    $city = old('city', $posyandu->city);
    $district = old('district', $posyandu->district);
    $village = old('village', $posyandu->village);
    $cityOptions = array_keys($regions[$province] ?? []);
    $districtOptions = $city ? array_keys($regions[$province][$city] ?? []) : [];
    $villageOptions = $district ? ($regions[$province][$city][$district] ?? []) : [];
    $invalid = fn (string $field) => $errors->has($field) ? 'is-invalid' : '';
@endphp
@section('title', $title)

@section('content')
    <x-panel.title title="Data Posyandu" lead="Kelola seluruh Posyandu yang tampil di situs publik." />
@endsection

@section('overlay')
    <x-panel.drawer :title="$title" :close="$close" wide files
        :action="$editing ? route('admin.posyandu.update', $posyandu) : route('admin.posyandu.store')"
        :method="$editing ? 'PUT' : 'POST'"
        submit="Simpan Posyandu">

        <x-panel.field name="name" label="Nama Posyandu" required>
            <input type="text" class="form-control {{ $invalid('name') }}" id="name" name="name" value="{{ old('name', $posyandu->name) }}" placeholder="Contoh: Posyandu Melati 05" maxlength="150" required>
        </x-panel.field>

        <x-panel.field name="description" label="Deskripsi" required>
            <textarea class="form-control {{ $invalid('description') }}" id="description" name="description" rows="4" placeholder="Siapa yang dilayani dan kapan biasanya kegiatan berlangsung" required>{{ old('description', $posyandu->description) }}</textarea>
        </x-panel.field>

        <script type="application/json" id="regions-data">@json($regions)</script>
        <div class="row g-3" data-region-cascade="regions-data">
            <div class="col-sm-6">
                <x-panel.field name="province" label="Provinsi" required class="mb-0">
                    <select class="form-select {{ $invalid('province') }}" id="province" name="province" data-region="province" data-selected="{{ $province }}" data-placeholder="Pilih provinsi" required>
                        <option value="">Pilih provinsi</option>
                        @foreach (array_keys($regions) as $option)
                            <option value="{{ $option }}" @selected($province === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </x-panel.field>
            </div>
            <div class="col-sm-6">
                <x-panel.field name="city" label="Kota/Kabupaten" required class="mb-0">
                    <select class="form-select {{ $invalid('city') }}" id="city" name="city" data-region="city" data-selected="{{ $city }}" data-placeholder="Pilih kota/kabupaten" data-empty-placeholder="Pilih provinsi dulu" required>
                        <option value="">Pilih kota/kabupaten</option>
                        @foreach ($cityOptions as $option)
                            <option value="{{ $option }}" @selected($city === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </x-panel.field>
            </div>
            <div class="col-sm-6">
                <x-panel.field name="district" label="Kecamatan" required class="mb-0">
                    <select class="form-select {{ $invalid('district') }}" id="district" name="district" data-region="district" data-selected="{{ $district }}" data-placeholder="Pilih kecamatan" data-empty-placeholder="Pilih kota dulu" required>
                        <option value="">Pilih kota dulu</option>
                        @foreach ($districtOptions as $option)
                            <option value="{{ $option }}" @selected($district === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </x-panel.field>
            </div>
            <div class="col-sm-6">
                <x-panel.field name="village" label="Kelurahan" required class="mb-0">
                    <select class="form-select {{ $invalid('village') }}" id="village" name="village" data-region="village" data-selected="{{ $village }}" data-placeholder="Pilih kelurahan" data-empty-placeholder="Pilih kecamatan dulu" required>
                        <option value="">Pilih kecamatan dulu</option>
                        @foreach ($villageOptions as $option)
                            <option value="{{ $option }}" @selected($village === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </x-panel.field>
            </div>
        </div>

        <x-panel.field name="address" label="Alamat lengkap" required class="my-3">
            <input type="text" class="form-control {{ $invalid('address') }}" id="address" name="address" value="{{ old('address', $posyandu->address) }}" placeholder="Nama jalan dan RT/RW" required>
        </x-panel.field>

        <div class="row g-3">
            <div class="col-sm-6">
                <x-panel.field name="activity_location" label="Lokasi kegiatan" required class="mb-0">
                    <input type="text" class="form-control {{ $invalid('activity_location') }}" id="activity_location" name="activity_location" value="{{ old('activity_location', $posyandu->activity_location) }}" placeholder="Contoh: Balai RW 05" required>
                </x-panel.field>
            </div>
            <div class="col-sm-6">
                <x-panel.field name="contact_email" label="Kontak" optional help="Tampil di halaman publik bila diisi." class="mb-0">
                    <input type="email" class="form-control {{ $invalid('contact_email') }}" id="contact_email" name="contact_email" value="{{ old('contact_email', $posyandu->contact_email) }}" placeholder="email@domain.id">
                </x-panel.field>
            </div>
        </div>

        <x-panel.field name="additional_info" label="Informasi tambahan" optional class="my-3">
            <textarea class="form-control {{ $invalid('additional_info') }}" id="additional_info" name="additional_info" rows="2" placeholder="Fasilitas, akses, atau catatan untuk warga">{{ old('additional_info', $posyandu->additional_info) }}</textarea>
        </x-panel.field>

        <p class="pc-fieldset-title">Peta, foto, dan status</p>
        <div class="row g-3">
            <div class="col-sm-6">
                <x-panel.field name="latitude" label="Latitude" optional class="mb-0">
                    <input type="text" inputmode="decimal" class="form-control {{ $invalid('latitude') }}" id="latitude" name="latitude" value="{{ old('latitude', $posyandu->latitude) }}" placeholder="-7.9666">
                </x-panel.field>
            </div>
            <div class="col-sm-6">
                <x-panel.field name="longitude" label="Longitude" optional class="mb-0">
                    <input type="text" inputmode="decimal" class="form-control {{ $invalid('longitude') }}" id="longitude" name="longitude" value="{{ old('longitude', $posyandu->longitude) }}" placeholder="112.6326">
                </x-panel.field>
            </div>
        </div>
        <p class="form-text mt-2">Koordinat dipakai untuk pin di peta publik. Kosongkan bila belum diketahui; Posyandu tetap tampil di daftar.</p>

        <x-panel.field name="photo" label="Foto kegiatan" optional help="JPG atau PNG, maksimal 2 MB." class="my-3">
            <input type="file" class="form-control {{ $invalid('photo') }}" id="photo" name="photo" accept="image/jpeg,image/png">
            @if ($posyandu->photo_path)
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="remove_photo">
                    <label class="form-check-label" for="remove_photo">Hapus foto saat ini</label>
                </div>
            @endif
        </x-panel.field>

        <x-panel.field name="is_active" label="Status" required help="Posyandu nonaktif tidak tampil di situs publik.">
            <select class="form-select {{ $invalid('is_active') }}" id="is_active" name="is_active" style="max-width: 16rem">
                <option value="1" @selected(old('is_active', $posyandu->is_active ? '1' : '0') == '1')>Aktif</option>
                <option value="0" @selected(old('is_active', $posyandu->is_active ? '1' : '0') == '0')>Nonaktif</option>
            </select>
        </x-panel.field>
    </x-panel.drawer>
@endsection
