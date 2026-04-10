<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class UsersExport implements FromCollection, WithHeadings, WithEvents
{
    protected $users;
    protected $title = 'Data Akun';

    public function __construct($users, $title = 'Data Akun')
    {
        $this->users = $users;
        $this->title = $title;
    }

    public function collection()
    {
        return $this->users->map(function ($u) {
            return [
                $u->name,
                $u->email,
                $u->plain_password ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['Name', 'Email', 'Password'];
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
