@component('layouts.store', ['title' => $title ?? 'Pengaturan akun'])
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        {{ $slot }}
    </div>
@endcomponent
