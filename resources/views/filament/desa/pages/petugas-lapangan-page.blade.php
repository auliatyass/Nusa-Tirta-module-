<x-filament-panels::page>
    @if($petugas)
        <div style="background: white; border-radius: 12px; padding: 32px; border: 1px solid #e5e7eb;">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
                <div style="background: #fef3c7; border-radius: 50%; width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; font-size: 28px;">
                    🔧
                </div>
                <div>
                    <h2 style="margin: 0; font-size: 22px; font-weight: 700; color: #111827;">{{ $petugas->NAME }}</h2>
                    <p style="margin: 0; font-size: 14px; color: #6b7280;">Petugas Lapangan Desa</p>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                <div style="background: #f9fafb; border-radius: 8px; padding: 16px;">
                    <p style="margin: 0 0 4px 0; font-size: 12px; color: #6b7280;">Username</p>
                    <p style="margin: 0; font-size: 15px; font-weight: 600; color: #111827;">{{ $petugas->username }}</p>
                </div>
                <div style="background: #f9fafb; border-radius: 8px; padding: 16px;">
                    <p style="margin: 0 0 4px 0; font-size: 12px; color: #6b7280;">Status</p>
                    <p style="margin: 0; font-size: 15px; font-weight: 600; color: #d97706;">Aktif</p>
                </div>
                <div style="background: #f9fafb; border-radius: 8px; padding: 16px;">
                    <p style="margin: 0 0 4px 0; font-size: 12px; color: #6b7280;">Password Default</p>
                    <p style="margin: 0; font-size: 15px; font-weight: 600; color: #111827;">123456789</p>
                </div>
            </div>
            
        </div>
    @else
        <div style="background: white; border-radius: 12px; padding: 48px; border: 1px solid #e5e7eb; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 16px;">🔧</div>
            <h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">Belum Ada Petugas Lapangan</h3>
            <p style="margin: 0; font-size: 14px; color: #6b7280;">Silakan pilih warga dari menu Data Warga untuk dijadikan petugas lapangan.</p>
        </div>
    @endif
</x-filament-panels::page>