<?php

namespace App\DataTables;

use App\Helpers\Constant;
use App\Models\User;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DatatableTrait;


class AgentRequestDatatable extends DataTable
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
            ->addColumn('approve', function ($agent) {
                return view('admin.pages.agents.requests.datatable.approve', compact('agent'));
            })
            ->addColumn('files', function ($agent) {
                return view('admin.pages.agents.requests.datatable.actions' , compact('agent'));
            })
            ->addColumn('image', function ($agent) {
                $image = $agent->image();
                return view('admin.pages.agents.requests.datatable.image', compact('image'));
            })
            ->editColumn('created_at', function ($request) {
                return $request->created_at?->format('Y-m-d H:i');
            })
            ->editColumn('name', function ($request) {
                return $request->name? $request->name : '_';
            })
            ->editColumn('email', function ($request) {
                return $request->email? $request->email : '_';
            })
            ->editColumn('phone', function ($request) {
                return $request->country_code.$request->phone;
            })
            ->rawColumns(['files' ,'image','created_at','phone','approve' , 'name' , 'email']);

    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        return User::where('account_type',Constant::ACCOUNT_TYPE['Agent'])
            ->where('verified' , Constant::USER_VERIFIED['Not verified'])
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
//            ['name' => 'name', 'data' => 'name', 'title' => __('Name'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => false],
//            ['name' => 'email', 'data' => 'email', 'title' => __('Email'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => false],
            ['name' => 'phone', 'data' => 'phone', 'title' => __('Phone'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'created_at', 'data' => 'created_at', 'title' => __('Request date'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'approve', 'data' => 'approve', 'title' => __('Approve'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'files', 'data' => 'files', 'title' => __('Files'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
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
