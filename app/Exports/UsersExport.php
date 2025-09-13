<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        // PENTING: harus return Collection, jangan null!
        return User::select('id','name','email','role','is_active','created_at')
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return ['ID','Nama','Email','Role','Aktif','Dibuat'];
    }

    public function map($u): array
    {
        return [
            $u->id,
            $u->name,
            $u->email,
            $u->role,
            $u->is_active ? 'Ya' : 'Tidak',
            optional($u->created_at)->format('Y-m-d H:i'),
        ];
    }
}
