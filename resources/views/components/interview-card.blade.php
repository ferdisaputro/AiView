<div {{ $attributes->merge(['class' => 'card bg-white/20 shadow-md mb-4']) }}>
   <div class="card-body relative">
      <div class="absolute -top-3 -left-3 text-xl">📌</div>

      <div class="flex justify-between items-center mb-1">
         <h3 class="card-title text-lg font-semibold text-white capitalize line-clamp-2 text-ellipsis">
            {{ $title }}
         </h3>
         <span class="text-sm text-gray-300">{{ $time }}</span>
      </div>

      <p class="text-sm text-gray-400 mb-2">{{ $date }}</p>

      <div class="card-actions justify-end">
         @if ($buttonText)
            <x-mary-button 
               :label="$buttonText" :link="route('interview.start', 1)" class="btn btn-sm {{ $buttonStyle ?? 'btn-info text-white' }}">
            </x-mary-button>
         @endif
      </div>
   </div>
</div>
