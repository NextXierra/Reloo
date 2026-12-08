@component('layouts.store', ['title' => $title ?? 'Reloo · Akun'])
    <div class="max-w-[448px] mx-auto px-4 sm:px-0 pt-16 pb-24">
        <div class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-8 flex flex-col gap-6">
            {{ $slot }}
        </div>
    </div>
@endcomponent
