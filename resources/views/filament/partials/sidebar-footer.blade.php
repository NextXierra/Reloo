<div class="reloo-sidebar-footer">
    <a
        href="{{ url('/') }}"
        target="_blank"
        class="reloo-sidebar-store-link"
    >
        <span>Lihat toko publik</span>
        <x-unslop-icon name="external_link" size="15" style="color:#85858B;" />
    </a>

    @auth
        <div style="display:flex;align-items:center;justify-content:space-between;padding:4px 8px;">
            <span style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px;line-height:16px;font-weight:500;color:#EDEDED;">
                {{ auth()->user()->name ?? 'Admin Reloo' }}
            </span>

            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button
                    type="submit"
                    class="reloo-sidebar-logout-btn"
                >
                    Keluar
                </button>
            </form>
        </div>
    @endauth
</div>
