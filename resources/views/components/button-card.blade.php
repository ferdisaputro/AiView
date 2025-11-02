@props(['icon' => 'fa-solid fa-plus', 'label' => 'Button', 'active' => false, 'link' => '#'])

<x-button
   :link="$link"
   class="flex flex-col items-center justify-center h-fit px-7 py-3 rounded-xl border transition-all duration-300
      {{ $active ? 'border-blue-400 bg-blue-500/10 text-blue-300' : 'border-gray-500 bg-gray-700/50 hover:border-blue-400 hover:bg-blue-500/10' }}">
   <x-icon :icon="$icon" :name="$icon" class="w-10" />
   <span class="font-semibold text-lg tracking-wide">{{ $label }}</span>
</x-button>
