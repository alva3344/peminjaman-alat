<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Peminjaman;
use Carbon\Carbon;

class ExpirePeminjaman extends Command
{
    protected $signature = 'peminjaman:expire';
    protected $description = 'Update peminjaman menunggu menjadi kadaluarsa jika lewat tanggal pinjam';

    public function handle()
    {
        $today = Carbon::today();

        $peminjamans = Peminjaman::where('status', 'menunggu')
            ->whereDate('tgl_pinjam', '<', $today)
            ->with('items')
            ->get();

        $count = 0;
        foreach ($peminjamans as $peminjaman) {
            \Illuminate\Support\Facades\DB::transaction(function () use ($peminjaman) {
                // Kembalikan stok untuk setiap item
                foreach ($peminjaman->items as $item) {
                    \App\Models\Buku::where('id', $item->id_buku)->increment('stok', $item->qty);
                }

                $peminjaman->update([
                    'status' => 'kadaluarsa',
                    'updated_at' => now(),
                ]);
            });
            $count++;
        }

        $this->info("{$count} peminjaman berhasil dikadaluarsakan dan stok telah dikembalikan.");

        return Command::SUCCESS;
    }
}