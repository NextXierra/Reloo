<div style="display:flex;flex-direction:column;gap:12px;">
    <a
        href="{{ url('/') }}"
        target="_blank"
        style="height:36px;padding:0 12px;border-radius:8px;background-color:#1E1E21;border:1px solid #232326;color:#EDEDED;font-size:13px;line-height:20px;display:flex;align-items:center;justify-content:space-between;text-decoration:none;"
    >
        <span>Lihat toko publik</span>
        <x-unslop-icon name="external_link" size="15" style="color:#85858B;" />
    </a>

    @auth
        <div style="display:flex;align-items:center;justify-content:space-between;padding:2px 6px;">
            <span style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px;line-height:16px;font-weight:500;color:#EDEDED;">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    style="background:none;border:none;padding:0;font-size:12px;line-height:16px;color:#85858B;cursor:pointer;"
                >
                    Keluar
                </button>
            </form>
        </div>
    @endauth
</div>
