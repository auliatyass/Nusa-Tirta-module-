<x-filament-panels::page>
@verbatim
<style>
    .feature-pool { background: #f8fafc; border-radius: 12px; padding: 20px; border: 2px dashed #e2e8f0; margin-bottom: 24px; }
    .feature-pool-title { font-size: 15px; font-weight: 700; color: #374151; margin-bottom: 14px; }
    .features-wrap { display: flex; flex-wrap: wrap; gap: 10px; min-height: 60px; }
    .feature-chip {
        display: inline-flex; align-items: center; gap: 8px;
        background: white; border: 2px solid #e2e8f0;
        border-radius: 30px; padding: 8px 16px;
        font-size: 13px; font-weight: 600; color: #374151;
        cursor: grab; user-select: none;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.06);
    }
    .feature-chip:hover { border-color: #6366f1; box-shadow: 0 4px 12px rgba(99,102,241,0.2); transform: translateY(-1px); }
    .feature-chip.dragging { opacity: 0.5; transform: rotate(3deg); }
    .role-card { background: white; border-radius: 12px; border: 2px solid #e2e8f0; margin-bottom: 16px; overflow: hidden; }
    .role-card.drag-over { border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.1); }
    .role-header { padding: 16px 20px; display: flex; align-items: center; gap: 12px; }
    .role-body { padding: 16px 20px; min-height: 80px; background: #fafafa; }
    .role-features-wrap { display: flex; flex-wrap: wrap; gap: 10px; min-height: 50px; }
    .role-chip {
        display: inline-flex; align-items: center; gap: 8px;
        border-radius: 30px; padding: 8px 14px;
        font-size: 13px; font-weight: 600; color: white;
        transition: all 0.2s;
    }
    .remove-btn {
        background: rgba(255,255,255,0.3); border: none; border-radius: 50%;
        width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 12px; font-weight: 700; color: white;
        transition: all 0.2s;
    }
    .remove-btn:hover { background: rgba(255,255,255,0.5); }
    .empty-drop { color: #9ca3af; font-size: 13px; font-style: italic; padding: 10px 0; }
</style>
@endverbatim

{{-- POOL FITUR --}}
<div class="feature-pool" id="feature-pool">
    <div class="feature-pool-title">🎯 Semua Fitur Tersedia — Drag ke role yang ingin diberi akses</div>
    <div class="features-wrap" id="pool-features">
        @foreach($allFeatures as $key => $feature)
            <div class="feature-chip"
                draggable="true"
                data-menu-key="{{ $key }}"
                id="chip-{{ $key }}"
                ondragstart="dragStart(event, '{{ $key }}')"
                ondragend="dragEnd(event)">
                {{ $feature['icon'] }} {{ $feature['label'] }}
                <span style="font-size:11px; background:#f1f5f9; border-radius:10px; padding:2px 8px; color:#6b7280;">{{ $feature['panel'] }}</span>
            </div>
        @endforeach
    </div>
</div>

{{-- ROLE CARDS --}}
@foreach($roles as $roleKey => $roleData)
    <div class="role-card" id="role-{{ $roleKey }}"
        ondragover="dragOver(event)"
        ondragleave="dragLeave(event)"
        ondrop="drop(event, '{{ $roleKey }}')">

        <div class="role-header" style="background: {{ $roleData['color'] }}15; border-bottom: 1px solid {{ $roleData['color'] }}30;">
            <div style="font-size:28px;">{{ $roleData['icon'] }}</div>
            <div>
                <div style="font-size:16px; font-weight:700; color:#111827;">{{ $roleData['label'] }}</div>
                <div style="font-size:12px; color:#6b7280;">
                    {{ count($rolePermissions[$roleKey]) }} fitur aktif
                </div>
            </div>
        </div>

        <div class="role-body">
            <div class="role-features-wrap">
                @if(count($rolePermissions[$roleKey]) > 0)
                    @foreach($rolePermissions[$roleKey] as $menuKey)
                        @if(isset($allFeatures[$menuKey]))
                            <div class="role-chip" style="background: {{ $roleData['color'] }};">
                                {{ $allFeatures[$menuKey]['icon'] }} {{ $allFeatures[$menuKey]['label'] }}
                                <button class="remove-btn"
                                    wire:click="removePermission('{{ $roleKey }}', '{{ $menuKey }}')"
                                    title="Hapus akses">✕</button>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="empty-drop">📭 Belum ada fitur — drag fitur dari atas ke sini</div>
                @endif
            </div>
        </div>
    </div>
@endforeach

<script>
    let draggedKey = null;

    function dragStart(event, menuKey) {
        draggedKey = menuKey;
        event.target.classList.add('dragging');
        event.dataTransfer.effectAllowed = 'copy';
    }

    function dragEnd(event) {
        event.target.classList.remove('dragging');
    }

    function dragOver(event) {
        event.preventDefault();
        event.dataTransfer.dropEffect = 'copy';
        event.currentTarget.classList.add('drag-over');
    }

    function dragLeave(event) {
        event.currentTarget.classList.remove('drag-over');
    }

    function drop(event, roleKey) {
        event.preventDefault();
        event.currentTarget.classList.remove('drag-over');
        if (!draggedKey) return;
        @this.call('addPermission', roleKey, draggedKey);
        draggedKey = null;
    }

    function reloadWithAnimation() {
        document.body.style.transition = 'opacity 0.3s ease';
        document.body.style.opacity = '0';
        setTimeout(() => { window.location.reload(); }, 350);
    }

    // Coba semua cara untuk menangkap event
    document.addEventListener('DOMContentLoaded', function () {

        // Cara 1: livewire:initialized
        document.addEventListener('livewire:initialized', function () {
            Livewire.on('navigation-updated', reloadWithAnimation);
        });

        // Cara 2: langsung daftarkan jika Livewire sudah ada
        if (typeof Livewire !== 'undefined') {
            Livewire.on('navigation-updated', reloadWithAnimation);
        }

        // Cara 3: window event
        window.addEventListener('navigation-updated', reloadWithAnimation);
    });
</script>
</x-filament-panels::page>