<?php

namespace App\DataTables;

use App\Helpers\Constant;
use App\Models\Coupon;
use App\Models\User;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DatatableTrait;
use Illuminate\Support\Facades\Auth;

class AdminsDatatable extends DataTable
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
            ->addColumn('image', function ($admin) {
                $image = $admin->image();
                return view('admin.pages.admins.datatable.image', compact('image'));
            })
            ->addColumn('actions', 'admin.pages.admins.datatable.actions')
            ->editColumn('created_at', function ($request) {
                return $request->created_at?->format('Y-m-d H:i');
            })
            ->rawColumns(['actions' ,'image','created_at']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        return User::where('account_type',Constant::ACCOUNT_TYPE['Admin'])
//            ->where('id', '!=', Auth::guard('admin')->user()->id)
            ->whereDoesntHave('roles',
                fn ($user) => $user->where('name', 'Super Admin')
            )
            ->with('roles');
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
            ['name' => 'name', 'data' => 'name', 'title' => __('Name')],
            ['name' => 'email', 'data' => 'email', 'title' => __('Email')],
            ['name' => 'phone', 'data' => 'phone', 'title' => __('Phone')],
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
        return 'User_' . date('YmdHis');
    }
}
