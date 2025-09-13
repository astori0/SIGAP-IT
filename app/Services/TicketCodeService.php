<?php
// app/Services/TicketCodeService.php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TicketCodeService {
  public function nextCode(): string {
    return DB::transaction(function () {
      $today = Carbon::today()->toDateString(); // YYYY-MM-DD
      $row = DB::table('ticket_daily_counters')->lockForUpdate()->where('ticket_date', $today)->first();
      if(!$row){
        DB::table('ticket_daily_counters')->insert(['ticket_date'=>$today,'seq'=>0,'created_at'=>now(),'updated_at'=>now()]);
        $row = DB::table('ticket_daily_counters')->lockForUpdate()->where('ticket_date', $today)->first();
      }
      $seq = $row->seq + 1;
      DB::table('ticket_daily_counters')->where('ticket_date',$today)->update(['seq'=>$seq,'updated_at'=>now()]);
      $ymd = now()->format('Ymd');
      $nn  = str_pad((string)$seq, 2, '0', STR_PAD_LEFT); // ubah ke 3-4 jika volume tinggi
      return "KF{$ymd}{$nn}";
    });
  }
}
