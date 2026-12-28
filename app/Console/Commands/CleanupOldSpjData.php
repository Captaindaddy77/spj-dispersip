<?php

namespace App\Console\Commands;

use App\Models\PengajuanSpj;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupOldSpjData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'spj:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bersihkan draft SPJ yang berumur lebih dari 7 hari dan pengajuan SPJ selesai yang lebih dari 3 hari';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Memulai pembersihan data SPJ...');

        $deletedDrafts = 0;
        $deletedSelesai = 0;

        // 1. Bersihkan draft yang berumur lebih dari 7 hari (dihitung dari updated_at)
        $draftThreshold = Carbon::now()->subDays(7);
        $expiredDrafts = PengajuanSpj::where('status', PengajuanSpj::STATUS_DRAFT)
            ->where('updated_at', '<', $draftThreshold)
            ->get();

        foreach ($expiredDrafts as $draft) {
            if ($draft->bukti_pembayaran && Storage::disk('public')->exists($draft->bukti_pembayaran)) {
                Storage::disk('public')->delete($draft->bukti_pembayaran);
            }
            $draft->delete();
            $deletedDrafts++;
        }

        // 2. Bersihkan pengajuan selesai yang berumur lebih dari 3 hari (dihitung dari tanggal_finalisasi atau updated_at)
        $selesaiThreshold = Carbon::now()->subDays(3);
        $oldCompletedSpj = PengajuanSpj::where('status', PengajuanSpj::STATUS_SELESAI)
            ->where(function ($q) use ($selesaiThreshold) {
                $q->where('tanggal_finalisasi', '<', $selesaiThreshold)
                  ->orWhere(function ($sub) use ($selesaiThreshold) {
                      $sub->whereNull('tanggal_finalisasi')
                          ->where('updated_at', '<', $selesaiThreshold);
                  });
            })
            ->get();

        foreach ($oldCompletedSpj as $spj) {
            if ($spj->bukti_pembayaran && Storage::disk('public')->exists($spj->bukti_pembayaran)) {
                Storage::disk('public')->delete($spj->bukti_pembayaran);
            }
            $spj->delete();
            $deletedSelesai++;
        }

        $this->info("Pembersihan selesai: {$deletedDrafts} draft kadaluwarsa (>7 hari) dan {$deletedSelesai} data selesai (>3 hari) telah dihapus.");

        return Command::SUCCESS;
    }
}
