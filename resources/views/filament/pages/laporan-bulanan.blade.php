<x-filament-panels::page>
    <x-filament::section>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="text-sm font-medium">Bulan</label>
                <select wire:model.live="bulan" class="fi-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                    @foreach ($this->getBulanOptions() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">Tahun</label>
                <select wire:model.live="tahun" class="fi-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                    @foreach ($this->getTahunOptions() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">Konselor (opsional)</label>
                <select wire:model.live="konselorId" class="fi-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                    <option value="">Semua Konselor</option>
                    @foreach ($this->getKonselors() as $id => $nama)
                        <option value="{{ $id }}">{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </x-filament::section>

    @php($ringkasan = $this->getRingkasan())

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
        <x-filament::section heading="Sesi Konseling (per status)">
            <ul class="space-y-1">
                @forelse ($ringkasan['sesi_konseling'] as $status => $total)
                    <li class="flex justify-between"><span>{{ ucfirst($status) }}</span><span class="font-semibold">{{ $total }}</span></li>
                @empty
                    <li class="text-gray-500">Tidak ada data.</li>
                @endforelse
            </ul>
        </x-filament::section>

        <x-filament::section heading="Kasus/Pelanggaran (per kategori)">
            <ul class="space-y-1">
                @forelse ($ringkasan['pelanggaran'] as $kategori => $total)
                    <li class="flex justify-between"><span>{{ ucfirst($kategori) }}</span><span class="font-semibold">{{ $total }}</span></li>
                @empty
                    <li class="text-gray-500">Tidak ada data.</li>
                @endforelse
            </ul>
        </x-filament::section>

        <x-filament::section heading="Ringkasan Layanan Lain">
            <ul class="space-y-1">
                <li class="flex justify-between"><span>Home Visit</span><span class="font-semibold">{{ $ringkasan['home_visit'] }}</span></li>
                <li class="flex justify-between"><span>Bimbingan Klasikal</span><span class="font-semibold">{{ $ringkasan['bimbingan_klasikal'] }}</span></li>
                <li class="flex justify-between"><span>Konseling Kelompok</span><span class="font-semibold">{{ $ringkasan['konseling_kelompok'] }}</span></li>
                <li class="flex justify-between"><span>Alih Tangan Kasus</span><span class="font-semibold">{{ $ringkasan['alih_tangan_kasus'] }}</span></li>
            </ul>
        </x-filament::section>

        <x-filament::section heading="Export">
            <x-filament::button wire:click="exportPdf" icon="heroicon-o-document-arrow-down">
                Export PDF
            </x-filament::button>
        </x-filament::section>
    </div>
</x-filament-panels::page>
