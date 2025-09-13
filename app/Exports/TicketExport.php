<?php
namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\{FromCollection,WithHeadings,WithMapping,ShouldAutoSize};

class TicketExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{

    public function __construct(
        protected ?string $term=null,
        protected ?string $status=null,
        protected ?string $priority=null,
        protected ?string $date_from=null,
        protected ?string $date_to=null
    ){}

    public function query(){
        return Ticket::query()->with('user','category')
        ->when($this->term, fn($x)=>$x->where(fn($w)=>$w->where('code','like',"%{$this->term}%")->orWhere('subject','like',"%{$this->term}%")))
        ->when($this->status, fn($x)=>$x->where('status',$this->status))
        ->when($this->priority, fn($x)=>$x->where('priority',$this->priority))
        ->when($this->date_from, fn($x)=>$x->whereDate('created_at','>=',$this->date_from))
        ->when($this->date_to, fn($x)=>$x->whereDate('created_at','<=',$this->date_to));
    }

    public function collection() { return Ticket::with(['user','category'])->latest()->get(); }
    public function headings(): array {
        return ['Kode','Tanggal','Pengadu','Kategori','Subjek','Prioritas','Status'];
    }
    public function map($t): array {
        return [
        $t->code,
        $t->created_at->format('Y-m-d H:i'),
        optional($t->user)->name,
        optional($t->category)->name,
        $t->subject,
        $t->priority,
        $t->status->value,
        ];
    }
}
