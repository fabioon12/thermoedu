<?php

namespace App\Exports;

use App\Models\NilaiPostPre;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
class NilaiExport implements FromCollection, WithHeadings
{

    public function collection()
    {
        return NilaiPostPre::with(['user', 'elearning', 'materi'])->get()->map(function ($nilai) {
            return [
                'ID' => $nilai->id,
                'Nama' => optional($nilai->user)->username ?? '-',
                'Mata Pelajaran' => optional($nilai->elearning)->mata_pelajaran ?? '-',
                'Materi' => optional($nilai->materi)->urutan ?? '-',
                'Tipe' => $nilai->type ?? '-',
                'Nilai' => $nilai->nilai_exercise ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Nama', 'Mata Pelajaran', 'Materi', 'Tipe', 'Nilai'];
    }
}
