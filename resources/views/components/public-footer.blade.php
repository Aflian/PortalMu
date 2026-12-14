<footer class="mt-auto bg-muhammadiyah-green text-white">
    <div class="mx-auto grid max-w-7xl gap-6 px-page-margin py-7 sm:px-6 md:grid-cols-[minmax(0,1fr)_auto] md:items-center">
        <div>
            <p class="font-title text-title-md font-semibold">Portal Berita Muhammadiyah Bangkinang Kota</p>
            <p class="mt-1 max-w-2xl font-body text-body-sm leading-5 text-white">Warta, layanan, dan informasi persyarikatan untuk warga Bangkinang Kota.</p>
        </div>
        <nav aria-label="Navigasi footer" class="flex flex-wrap gap-x-5 gap-y-1 font-label text-label-md font-medium">
            <a href="{{ route('public.map') }}" class="inline-flex min-h-11 items-center underline-offset-4 hover:underline">Peta AUM</a>
            <a href="{{ route('public.agenda') }}" class="inline-flex min-h-11 items-center underline-offset-4 hover:underline">Agenda</a>
            <a href="{{ route('public.documents') }}" class="inline-flex min-h-11 items-center underline-offset-4 hover:underline">Pustaka</a>
        </nav>
    </div>
    <div class="border-t border-white/25 py-3 text-center font-body text-xs text-white">© {{ now()->year }} PCM Bangkinang Kota</div>
</footer>
