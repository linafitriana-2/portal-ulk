@props(['institution'])

<footer id="sistem-informasi" class="bg-light-primary text-light-on-primary">
    <div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 pb-8 pt-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12 md:gap-8">
            <div class="flex flex-col gap-4 md:col-span-5">
                <div class="flex items-center gap-3">
                    <x-public.logo variant="dark" class="h-10 w-10 shrink-0" />
                    <span class="font-headline text-title-lg text-light-on-primary">{{ $institution['name'] }}</span>
                </div>
                <p class="max-w-md font-body text-body-md text-light-on-primary-container">
                    {{ $institution['address'] }}.<br>
                    Telp: {{ $institution['phone'] }} · Email: {{ $institution['email'] }}
                </p>
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-gold-accent/30 bg-gold-accent/10 px-3 py-1 font-label text-label-md text-gold-accent">
                    <x-public.icon name="award" class="h-4 w-4" />
                    {{ $institution['accreditation'] }}
                </span>
            </div>

            <div class="flex flex-col gap-3 md:col-span-4">
                <h2 class="font-title text-title-md text-gold-accent">Sistem Informasi Kampus</h2>
                <ul class="grid grid-cols-1 gap-x-4 gap-y-2 font-body text-body-md text-light-on-primary-container sm:grid-cols-2">
                    <li><a href="#" class="transition-colors duration-150 hover:text-gold-accent">SIAKAD Mahasiswa</a></li>
                    <li><a href="#" class="transition-colors duration-150 hover:text-gold-accent">E-Learning Lentera</a></li>
                    <li><a href="#" class="transition-colors duration-150 hover:text-gold-accent">Perpustakaan Digital</a></li>
                    <li><a href="#" class="transition-colors duration-150 hover:text-gold-accent">Repository Riset</a></li>
                    <li><a href="#" class="transition-colors duration-150 hover:text-gold-accent">Portal Dosen &amp; Tendik</a></li>
                    <li><a href="#" class="transition-colors duration-150 hover:text-gold-accent">Tracer Study Alumni</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-3 md:col-span-3">
                <h2 class="font-title text-title-md text-gold-accent">Layanan &amp; Administrasi</h2>
                <ul class="flex flex-col gap-2 font-body text-body-md text-light-on-primary-container">
                    <li><a href="{{ route('public.news.index') }}" class="transition-colors duration-150 hover:text-gold-accent">Pusat Berita &amp; Siaran Pers</a></li>
                    <li><a href="{{ route('public.study-programs') }}" class="transition-colors duration-150 hover:text-gold-accent">Direktori Fakultas &amp; Prodi</a></li>
                    <li><a href="{{ route('public.facilities') }}" class="transition-colors duration-150 hover:text-gold-accent">Informasi Fasilitas Kampus</a></li>
                    <li><a href="#" title="Panel admin akan tersedia pada tahap berikutnya" class="transition-colors duration-150 hover:text-gold-accent">Panel Admin Portal</a></li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-t border-light-primary-container pt-6 font-body text-body-sm text-light-on-primary-container sm:flex-row sm:items-center sm:justify-between">
            <span>&copy; {{ date('Y') }} {{ $institution['name'] }}. Seluruh hak cipta dilindungi.</span>
            <span>Lembaga Pengembangan Teknologi Informasi &amp; Humas</span>
        </div>
    </div>
</footer>
