<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClearanceExport implements FromQuery, WithHeadings
{
    protected $startDate;
    protected $endDate;
    protected $searchKeyWord;

    public function __construct($startDate = null, $endDate = null, $searchKeyWord = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->searchKeyWord = $searchKeyWord;
    }

    public function query()
    {
        return DB::table('clearance as c')
            ->selectRaw("
            ROW_NUMBER() OVER (ORDER BY c.created_at DESC) AS row_id,
            DATE_FORMAT(c.datetime, '%Y-%m-%d') AS date,
            c.name,
            c.age,
            c.sex,
            c.amount,
            c.created_at,
            u1.name AS created_by_name,
            c.updated_at,
            u2.name AS updated_by_name
        ")
            ->leftJoin('users as u1', 'u1.id', '=', 'c.created_by')
            ->leftJoin('users as u2', 'u2.id', '=', 'c.updated_by')
            ->where(function ($query1) {
                if ($this->searchKeyWord) {
                    $query1->where('c.name', 'LIKE', '%' . $this->searchKeyWord . '%')
                        ->orWhere('c.age', 'LIKE', '%' . $this->searchKeyWord . '%')
                        ->orWhere('c.sex', 'LIKE', $this->searchKeyWord . '%')
                        ->orWhere('c.amount', 'LIKE', '%' . $this->searchKeyWord . '%');
                }
            })
            ->where(function ($query) {
                if ($this->startDate && $this->endDate) {
                    $query->whereBetween('c.datetime', [$this->startDate,  $this->endDate]);
                }
            })
            ->where('is_active', 1)
            ->orderBy('c.created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            '#',
            'Date',
            'Name',
            'Age',
            'Sex',
            'Amount',
            'Created At',
            'Created By',
            'Updated At',
            'Updated By'
            // 'Created By ID',
            // 'Updated By ID'
        ];
    }
}
