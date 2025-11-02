<div class="flex gap-8">
    <div class="min-h-screen bg-base-200 flex flex-col items-start py-8 flex-1 mb-16">
        <div class="flex gap-6 mb-16">
            <x-button-card 
                icon="c-plus" 
                label="Setelan Interview" 
                :active="true" 
                :link="route('dashboard.setting')" />
            <x-button-card 
                icon="m-calendar-date-range" 
                label="Mulai Interview" 
                :active="true" 
                wireClick="startInterview" />
        </div>
        
        <!-- Jadwal Interview Section -->
        <h2 class="text-2xl font-bold text-center mb-6">Jadwal Interview</h2>

        <div class="flex flex-wrap gap-6 w-full mb-16">
            <x-interview-card
                title="Interview BKN ASN"
                date="13 Agustus 2025"
                time="09.00 - 15.00"
                button-text="Daftar"
                button-style="btn-info text-white"
                class="min-w-72 flex-1"
            />

            <x-interview-card
                title="Interview Lainnya"
                date="30 Agustus 2025"
                time="09.00 - 15.00"
                button-text="Masuk"
                button-style="btn-neutral text-white"
                class="min-w-72 flex-1"
            />
        </div>

        <h2 class="text-2xl font-bold text-center mb-6">History</h2>

        <div class="flex flex-wrap gap-6 w-full">
            <x-interview-card
                title="Interview BKN ASN"
                date="13 Agustus 2025"
                time="09.00 - 15.00"
                button-text="Lihat Hasil"
                button-style="btn-outline"
                class="min-w-72 flex-1"
            />
            <x-interview-card
                title="Interview BKN ASN"
                date="13 Agustus 2025"
                time="09.00 - 15.00"
                button-text="Lihat Hasil"
                button-style="btn-outline"
                class="min-w-72 flex-1"
            />
            <x-interview-card
                title="Interview BKN ASN"
                date="13 Agustus 2025"
                time="09.00 - 15.00"
                button-text="Lihat Hasil"
                button-style="btn-outline"
                class="min-w-72 flex-1"
            />
        </div>
    </div>

    <div class="flex justify-center py-8">
        <x-user-stats-card
            name="{{ Auth::user()->name }}"
            avatar="{{ 'storage/'.Auth::user()->profile_photo_path }}"
            total1="10"
            totalText1="Total Interview Bulan Ini"
            total2="92"
            totalText2="Total Peserta Lolos"
            time="20 : 32"
            date="Wednesday , 26 October 2025"
            class="sticky sticky-top top-20 lg:top-12"
        />
    </div>
</div>