<div {{ $attributes->merge(['class' => 'card w-96 bg-white/20 shadow-md h-fit']) }}>
   <!-- Time + Date Header -->
   <div class="p-3">
      <div 
         x-data="clock" 
         x-init="initClock()"
         class="bg-info/60 text-center py-3 rounded-lg"
      >
         <p x-text="time" class="text-3xl font-semibold">00 : 00</p>
         
         <p x-text="date" class="text-lg text-white">
            Senin, 01 Jan 1970
         </p>
      </div>
   </div>

   <!-- Profile Section -->
   <div class="card-body items-center text-center">
      <div class="relative">
         <div class="avatar">
            <div class="w-16 rounded-full ring ring-base-100 ring-offset-base-100 ring-offset-2">
               <img src="{{ $avatar ?? 'https://ui-avatars.com/api/?name=User&background=random' }}" />
            </div>
         </div>
         <!-- Online Indicator -->
         <span class="absolute right-2 top-2 w-3 h-3 bg-green-400 rounded-full border border-base-300"></span>
      </div>

      <h2 class="font-semibold mt-2">{{ $name ?? 'User' }}</h2>

      <div class="divider my-2"></div>
      <p class="text-sm text-gray-400 mb-2">Detail Interview</p>

      <!-- Stats Boxes -->
      <div class="grid grid-cols-2 gap-3 w-full">
         <div class="bg-base-200 rounded-lg p-2 text-center">
            <p class="text-xl font-semibold">{{ $total1 ?? 0 }}</p>
            <p class="text-xs text-gray-400">{{ $totalText1?? '' }}</p>
         </div>
         <div class="bg-base-200 rounded-lg p-2 text-center">
            <p class="text-xl font-semibold">{{ $total2 ?? 0 }}</p>
            <p class="text-xs text-gray-400">{{ $totalText2?? '' }}</p>
         </div>
      </div>
   </div>
</div>

@script
   <script>
      Alpine.data("clock", () => {
         return {
               time: '00 : 00 : 00',
               date: 'Loading...',

               // Fungsi untuk memformat tanggal ke format Indonesia (l, d F Y)
               formatDate(now) {
                  const options = { 
                     weekday: 'long', 
                     day: '2-digit', 
                     month: 'long', 
                     year: 'numeric' 
                  };
                  // Menggunakan 'id-ID' untuk mendapatkan nama hari dan bulan dalam Bahasa Indonesia
                  return now.toLocaleDateString('id-ID', options);
               },

               // Fungsi utama untuk memperbarui waktu dan tanggal
               updateClock() {
                  const now = new Date();

                  // Format Waktu (HH : MM : SS)
                  const hours = now.getHours().toString().padStart(2, '0');
                  const minutes = now.getMinutes().toString().padStart(2, '0');
                  const seconds = now.getSeconds().toString().padStart(2, '0');
                  
                  this.time = `${hours} : ${minutes} : ${seconds}`;
                  this.date = this.formatDate(now);
               },

               // Fungsi inisialisasi yang dipanggil oleh x-init
               initClock() {
                  // Panggil fungsi segera saat komponen dimuat
                  this.updateClock(); 
                  
                  // Set interval untuk memperbarui setiap 1 detik
                  setInterval(() => {
                     this.updateClock();
                  }, 1000);
               }
         }
      })
   </script>
@endscript
