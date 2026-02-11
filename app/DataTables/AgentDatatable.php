<?php

namespace App\DataTables;

use App\Helpers\Constant;
use App\Models\User;
use Carbon\Carbon;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DatatableTrait;


class AgentDatatable extends DataTable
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
            ->addColumn('actions', 'admin.pages.agents.datatable.actions')
            ->addColumn('image', function ($agent) {
                $image = $agent->image();
                return view('admin.pages.agents.datatable.image', compact('image'));
            })
            ->editColumn('name', function ($request) {
                return $request->name? $request->name : '_';
            })
            ->editColumn('email', function ($request) {
                return $request->email? $request->email : '_';
            })

            ->editColumn('created_at', function ($request) {
                return $request->created_at?->format('Y-m-d H:i');
            })
            ->editColumn('phone', function ($request) {
                return $request->country_code.$request->phone;
            })
            ->editColumn('avg_rate', function ($request) {
                return $request->avg_rate ? round($request->avg_rate, 1) : '_' ;
            })
            ->rawColumns(['actions' ,'image','created_at', 'name' , 'email']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        return User::where('account_type','=',Constant::ACCOUNT_TYPE['Agent'])
            ->where('verified' , Constant::USER_VERIFIED['Verified'])
            ->when(request()->from || request()->to, function ($query) {
                $from=Carbon::parse(request()->from)->format('Y-m-d H:i');
                $to=Carbon::parse(request()->to)->format('Y-m-d H:i');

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
            ->orderBy('created_at' , 'desc');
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
            ['name' => 'image', 'data' => 'image', 'title' => __('Image'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'name', 'data' => 'name', 'title' => __('Name'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'email', 'data' => 'email', 'title' => __('Email'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'phone', 'data' => 'phone', 'title' => __('Phone'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'avg_rate', 'data' => 'avg_rate', 'title' => __('Rate')],
            ['name' => 'created_at', 'data' => 'created_at', 'title' => __('Created at'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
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
        return 'ContactUs_' . date('YmdHis');
    }
}
