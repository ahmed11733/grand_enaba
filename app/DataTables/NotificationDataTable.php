<?php

namespace App\DataTables;

use App\Helpers\Constant;
use App\Models\Notification;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DatatableTrait;


class NotificationDataTable extends DataTable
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
            ->addColumn('actions', function ($notification) {
                return view('admin.pages.notifications.datatable.actions', compact('notification'));
            })
            ->editColumn('type', function ($notification) {
                return __(array_search($notification->type, Constant::NOTIFICATION_TYPE)) ;
            })
//            ->addColumn('userType', function ($notification) {
//                return __(array_search($notification->user->account_type, Constant::ACCOUNT_TYPE)) ;
//            })
            ->rawColumns(['actions','userType' ,'type']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        return Notification::with('user')->orderBy('created_at','desc');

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
//            ['name' => 'type', 'data' => 'type', 'title' => __('Notification type')],
            ['name' => 'type', 'data' => 'type', 'title' => __('Notification type'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => false],
//            ['name' => 'userType', 'data' => 'userType', 'title' => __('User type'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => false],
            ['name' => 'title', 'data' => 'title', 'title' => __('Title')],
            ['name' => 'description', 'data' => 'description', 'title' => __('Description')],
            ['name' => 'actions', 'data' => 'actions', 'title' => __('Actions'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => false],
    ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'Notification_' . date('YmdHis');
    }
}
