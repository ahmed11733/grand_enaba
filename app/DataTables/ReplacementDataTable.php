<?php

namespace App\DataTables;

use App\Helpers\Constant;
use App\Models\Order;
use App\Models\Rate;
use App\Models\Replacement;
use App\Models\Setting;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DatatableTrait;
use Carbon\Carbon;



class ReplacementDataTable extends DataTable
{
    use DatatableTrait;
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('actions', function ($replacement) {
                return view('admin.pages.replacements.datatable.actions', compact('replacement'));
            })
            ->editColumn('date', function ($request) {
                return $request->date ? Carbon::parse($request->date)->format('Y-m-d H:i') : '-';
            })
            ->editColumn('price', function ($request) {
                return $request->price .' '. __('Riyal');
            })
            ->addColumn('status', function ($replacement) {
                return $replacement->status ? __(array_search($replacement->status->status , Constant::REPLACEMENT_STATUS)) : '-' ;
            })
            ->editColumn('created_at', function ($request) {
                return $request->created_at?->format('Y-m-d H:i');
            })
//            ->addColumn('rate', function ($replacement) {
//                $rate =  $replacement->rate ? $replacement->rate : null;
//                return view('admin.pages.replacements.datatable.rate', compact('rate'));
//            })
            ->rawColumns(['actions' , 'status' , 'date' , 'rate' , 'created_at']);
    }



    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        return Replacement::with('user', 'agent' , 'rate')
            ->whereHas('user')
            ->whereHas('agent')
//            ->when(request()->from || request()->to, function ($query) {
//                if (request()->from && $this->to) {
//                    $query->whereBetween('created_at', [request()->from, request()->to]);
//                }
//                if (request()->from) {
//                    $query->where('created_at', '>=', request()->from);
//                }
//                if (request()->to) {
//                    $query->where('created_at', '<=', request()->to);
//                }
//            })

            ->when(request()->from || request()->to, function ($query) {
                $from=Carbon::parse(request()->from)->format('Y-m-d');
                $to=Carbon::parse(request()->to)->format('Y-m-d');

                if (request()->from && request()->to) {
                    $query->whereBetween('created_at', [$from, $to]);
                }
                if (request()->from) {
                    $query->whereDate('created_at', '>=', $from);
                }
                if (request()->to) {
                    $query->whereDate('created_at', '<=', $to);
                }
            })

            ->orderBy('date', 'desc');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        $hideButtonsArray = array_column($this->getColumns(), 'title');
        $hideButtonsArray = $this->makeHideButtons($hideButtonsArray);
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->parameters([
                'scrollX' => true,
                'ordering' => false,
                'buttons' =>
                [
                    $hideButtonsArray
                ],
                'order' => [
                    [1, 'desc']
                ],
                'language' => ['url' => '//cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json']
            ]);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            ['name' => 'id', 'data' => 'id', 'title' => __('Id')],
            ['name' => 'name', 'data' => 'name', 'title' => __('Replacement Name')],
            ['name' => 'user.name', 'data' => 'user.name', 'title' => __('User name')],
            ['name' => 'agent.name', 'data' => 'agent.name', 'title' => __('Agent name')],
            ['name' => 'price', 'data' => 'price', 'title' => __('Price'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'status', 'data' => 'status', 'title' => __('Status'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'date', 'data' => 'date', 'title' => __('Replacement date'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
//            ['name' => 'rate.rate', 'data' => 'rate.rate', 'title' => __('User rate')],
            ['name' => 'created_at', 'data' => 'created_at', 'title' => __('Created at'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => false],
            ['name' => 'actions', 'data' => 'actions', 'title' => __('Actions'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'Order_' . date('YmdHis');
    }
}
