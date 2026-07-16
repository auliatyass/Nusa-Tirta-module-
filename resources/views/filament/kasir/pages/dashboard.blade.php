<x-filament-panels::page>
    <style>
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            text-align: center;
            text-decoration: none;
            display: block;
            transition: all 0.2s;
        }
        .menu-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e5e7eb;
            text-align: center;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            display: block;
        }
        .menu-card:hover {
            border-color: #d97706;
            box-shadow: 0 4px 12px rgba(217,119,6,0.15);
            transform: translateY(-2px);
        }
    </style>

    {{-- HERO --}}
    <div style="background: linear-gradient(135deg, #92400e 0%, #d97706 50%, #fbbf24 100%); border-radius: 16px; padding: 36px; color: white; margin-bottom: 24px; position: relative; overflow: hidden;">
        <div style="display:flex; align-items:center; gap:20px;">
            <div style="background:rgba(255,255,255,0.2); border-radius:50%; width:72px; height:72px; display:flex; align-items:center; justify-content:center; font-size:32px; flex-shrink:0;">
                💰
            </div>
            <div>
                <p style="margin:0; font-size:15px; opacity:0.85;">{{ $this->sapaan }},</p>
                <h1 style="margin:4px 0; font-size:28px; font-weight:700;">{{ $this->namaKasir }}</h1>
		<span style="background:rgba(255,255,255,0.2); border-radius:20px; padding:4px 14px; font-size:12px; font-weight:600;">💰 Kasir Desa</span>
                <p style="margin:4px 0 0 0; font-size:13px; opacity:0.75;">
                    {{ now()->translatedFormat('l, d F Y') }} &nbsp;|&nbsp;
                    Desa: {{ $this->tenant->NAME ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- STATISTIK DINAMIS --}}
    @php $stats = $this->activeStats; $statCount = count($stats); @endphp
    @if($statCount > 0)
    <div style="display: grid; grid-template-columns: repeat({{ $statCount }}, 1fr); gap: 16px; margin-bottom: 24px;">
        @foreach($stats as $stat)
        <a href="{{ $stat['link'] }}" class="stat-card"
            onmouseover="this.style.borderColor='{{ $stat['color'] }}'"
            onmouseout="this.style.borderColor='#e5e7eb'">
            <div style="font-size:32px; margin-bottom:8px;">{{ $stat['icon'] }}</div>
            <div style="font-size:{{ is_numeric($stat['value']) ? '26' : '20' }}px; font-weight:700; color:{{ $stat['color'] }};">
                {{ $stat['value'] }}
            </div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">{{ $stat['label'] }}</div>
            <div style="font-size:11px; color:{{ $stat['color'] }}; margin-top:6px; font-weight:600;">{{ $stat['link_label'] }}</div>
        </a>
        @endforeach
    </div>
    @endif

    {{-- MENU CEPAT DINAMIS --}}
    @php $menus = $this->activeMenus; $menuCount = count($menus); @endphp
    @if($menuCount > 0)
    <h3 style="font-size:16px; font-weight:700; color:#111827; margin-bottom:12px;">Menu Cepat</h3>
    <div style="display: grid; grid-template-columns: repeat({{ $menuCount }}, 1fr); gap: 16px; margin-bottom: 24px;">
        @foreach($menus as $menu)
        <a href="{{ $menu['url'] }}" class="menu-card">
            <div style="font-size:36px; margin-bottom:12px;">{{ $menu['icon'] }}</div>
            <div style="font-weight:700; color:#111827; font-size:14px;">{{ $menu['label'] }}</div>
            <div style="font-size:12px; color:#6b7280; margin-top:4px;">{{ $menu['desc'] }}</div>
        </a>
        @endforeach
    </div>
    @endif

</x-filament-panels::page>