<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeSheet;

class ItemsExport implements FromCollection, WithHeadings, WithEvents
{
    protected $items;
    protected $title = 'Data Items';

    public function __construct($items, $title = 'Data Items')
    {
        $this->items = $items;
        $this->title = $title;
    }

    public function collection()
    {
        return $this->items->map(function ($item) {
            return [
                optional($item->category)->name ?? '-',
                $item->name,
                $item->total,
                $item->lending ?? 0,
                $item->repair && $item->repair > 0 ? $item->repair : '-',
                $item->updated_at ? $item->updated_at->format('M d, Y') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['Category', 'Name Item', 'Total', 'Lending', 'Repair Total', 'Last Updated'];
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function(BeforeSheet $event) {
                $event->sheet->insertRows(1);
                $event->sheet->setCellValue('A1', $this->title);
                $event->sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
            },
        ];
    }
}
