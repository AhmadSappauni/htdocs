@php
    $componentName = $user->isAdmin ? 'admin-badge' : 'user-card';
@endphp

<x-dynamic-component :component="$componentName" :name="$user->name" :email="$user->email" :avatar="$user->avatar">
    <a href="/profile/budi" class="text-blue-500 text-sm text-center block mt-2">Lihat Profil</a>
</x-dynamic-component>