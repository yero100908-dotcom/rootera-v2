<!-- Emergency CTA Banner Section (#0F172A seamless with Footer) -->
<section class="py-12 sm:py-16 bg-[#0F172A] border-t border-slate-800" aria-labelledby="cta-emergency-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-xl bg-slate-900/90 border border-slate-800 p-6 sm:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6 lg:gap-10">
            <div class="space-y-3 max-w-2xl">
                <span class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md text-[11px] font-bold tracking-wider text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#059669]" aria-hidden="true"></span>
                    <span>Dispatch Teknisi 24 Jam · PT Jawa Jaya Group</span>
                </span>

                <h2 id="cta-emergency-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-tight">
                    Saluran Pipa Mampet atau Meluap Hari Ini?
                </h2>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    Hubungi dispatch Rootera Plumbing untuk pengerjaan cepat tanpa membongkar keramik. Melayani cabang aktif 24 jam di seluruh Pulau Jawa (6 Provinsi, 119 Kota/Kabupaten), Provinsi Lampung (15 wilayah), dan Palembang Raya.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row lg:flex-col gap-3 w-full lg:w-auto lg:min-w-[290px] shrink-0">
                <a href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text=Halo%20Rootera%20Plumbing,%20saya%20butuh%20layanan%20penanganan%20pipa%20mampet"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 bg-[#059669] hover:bg-[#047857] text-white text-xs sm:text-sm font-bold rounded-lg transition-colors">
                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.53 1.951.815 2.791.815 3.182 0 5.768-2.587 5.768-5.766z"/></svg>
                    <span>Panggil Teknisi via WhatsApp 24 Jam</span>
                </a>
                <a href="{{ route('layanan') }}"
                   class="w-full inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white rounded-lg py-3 px-5 text-xs sm:text-sm font-semibold transition-colors">
                    <span>Lihat Pilihan Layanan &rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>
