<?php

namespace App\Filament\Widgets;

use App\Models\Agenda;
use App\Models\SuratMasuk;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends BaseWidget
{
    // Agar widget ini update otomatis setiap 15 detik
    protected static ?string $pollingInterval = '15s';

    // Agar widget ini tampil di urutan paling atas
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $user = Auth::user();
        
        // Kita paksa string jadi huruf kecil semua biar aman
        $role = strtolower($user->role); 

        // --- KONTEN KHUSUS ADMIN ---
        if ($role === 'admin') {
            return [
                Stat::make('Total Pegawai', User::where('role', 'pegawai')->count())
                    ->description('User aktif dalam sistem')
                    ->icon('heroicon-m-users')
                    ->color('primary'),
                
                Stat::make('Total Surat Masuk', SuratMasuk::count())
                    ->icon('heroicon-m-inbox')
                    ->color('success'),

                Stat::make('Total Agenda', Agenda::count())
                    ->icon('heroicon-m-calendar'),
            ];
        }

        // --- KONTEN KHUSUS PIMPINAN ---
        if ($role === 'pimpinan') {
            $suratPending = SuratMasuk::where('status', 'diterima')->count();

            return [
                Stat::make('Perlu Disposisi', $suratPending)
                    ->description('Surat masuk menunggu arahan')
                    ->color($suratPending > 0 ? 'danger' : 'success')
                    ->icon('heroicon-m-pencil-square'),

                Stat::make('Agenda Bulan Ini', Agenda::whereMonth('tanggal', now()->month)->count())
                    ->color('info'),
            ];
        }

        // --- KONTEN KHUSUS PEGAWAI ---
        if ($role === 'pegawai') {
            $agendaSaya = Agenda::where('user_id', $user->id)
                ->where('status', 'dijadwalkan')
                ->count();

            return [
                Stat::make('Agenda Saya', $agendaSaya)
                    ->description('Kegiatan mendesak')
                    ->color('warning'),

                Stat::make('Surat Diinput', SuratMasuk::where('user_id', $user->id)->count())
                    ->color('gray'),
            ];
        }

        // --- DEFAULT (JIKA ROLE TIDAK COCOK) ---
        return [
             Stat::make('Halo', $user->name)
                ->description('Role Anda: ' . $role)
                ->color('gray'),
        ];
    }
}