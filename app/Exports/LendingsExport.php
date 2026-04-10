<?php

namespace App\Exports;

use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class LendingsExport implements FromCollection, WithHeadings, WithEvents
{
    protected $title = 'Data Lending';

    public function __construct($title = 'Data Lending')
    {
        $this->title = $title;
    }

    public function collection()
    {
        return Lending::with('item', 'user')->orderByDesc('id')->get()->map(function ($lend) {
            return [
                $lend->item->name ?? '-',
                $lend->total,
                $lend->name,
                $lend->ket,
                $lend->created_at ? $lend->created_at->setTimezone('Asia/Jakarta')->format('d F, Y H:i') : '-',
                $lend->returned_at ? $lend->returned_at->setTimezone('Asia/Jakarta')->format('d F, Y H:i') : '-',
                $lend->user->name ?? 'operator',
            ];
        });
    }

    public function headings(): array
    {
        return ['Item', 'Total', 'Name', 'Ket', 'Date', 'Return Date', 'Edited By'];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->insertNewRowBefore(1, 1);
                $sheet->setCellValue('A1', $this->title);
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
            },
        ];
    }
}
