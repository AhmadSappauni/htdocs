<div class="p-4 rounded shadow bg-white w-60">
    <img src="{{ $avatar }}" class="w-16 h-16 rounded-full mx-auto mb-2" alt="Avatar">
    <h2 class="text-lg font-bold text-center">{{ $name }}</h2>
    <p class="text-sm text-gray-500 text-center">{{ $email }}</p>
    <div class="mt-3">
        {{ $slot }}
    </div>
</div>