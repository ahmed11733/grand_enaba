<?php

namespace App\DataTables;
use App\Models\Setting;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DatatableTrait;


class SettingDataTable extends DataTable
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
            ->addColumn('image', 'admin.pages.settings.datatable.image')
            ->addColumn('actions', function ($setting) {
                $type = $this->type;
                $id = $setting->id;
                return view('admin.pages.settings.datatable.actions', compact('type', 'id'));
            })

            ->rawColumns(['actions'])
            ->editColumn('text', function ($request) {
                return $request->text;
            })
            ->rawColumns(['actions' ,'text', 'image']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query()
    {
        return Setting::where('type',$this->type);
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
            ['name' => 'app_type', 'data' => 'app_type', 'title' => __('App Key')],
            ['name' => 'image', 'data' => 'image', 'title' => __('Image'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => false],
            ['name' => 'text', 'data' => 'text', 'title' => __('Text'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => false],
            ['name' => 'actions', 'data' => 'actions', 'title' => __('Actions'), 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => false],      ];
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
