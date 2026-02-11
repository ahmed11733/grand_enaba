<?php

namespace App\DataTables;

use App\Helpers\Constant;
use App\Models\User;
use Carbon\Carbon;
use Yajra\DataTables\Services\DataTable;
use App\Traits\DatatableTrait;

class UserDatatable extends DataTable
{
    use DatatableTrait;

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('actions', function ($user) {
                // Check if the user has not taken the free Umrah yet
                return view('admin.pages.users.datatable.actions', compact('user'))->render();
            })
            ->addColumn('image', function ($user) {
                $image = $user->image();
                return view('admin.pages.users.datatable.image', compact('image'));
            })
            ->editColumn('created_at', function ($request) {
                return $request->created_at?->format('Y-m-d H:i');
            })
            ->editColumn('phone', function ($request) {
                return $request->country_code . $request->phone;
            })
            ->editColumn('name', function ($request) {
                return $request->name ?: '_';
            })
            ->editColumn('email', function ($request) {
                return $request->email ?: '_';
            })
            ->addColumn('referrals_count', function ($user) {
                return $user->referrals_count ?? 0;
            })
            ->addColumn('free_umrah', function ($user) {
                return $user->free_umrah == 1 ? 'لم يحصل على العمرة المجانية بعد' : 'حصل على العمرة المجانية';
            })
            ->rawColumns(['actions', 'image', 'created_at', 'phone', 'name', 'email', 'referrals_count', 'free_umrah']);
    }

    public function query()
    {
        return User::where('account_type', Constant::ACCOUNT_TYPE['User'])
            ->withCount('referrals')
            ->when(request()->from || request()->to, function ($query) {
                $from = request()->from ? Carbon::parse(request()->from)->format('Y-m-d H:i') : null;
                $to = request()->to ? Carbon::parse(request()->to)->format('Y-m-d H:i') : null;

                if ($from && $to) {
                    $query->whereBetween('created_at', [$from, $to]);
                } elseif ($from) {
                    $query->whereDate('created_at', '>=', $from);
                } elseif ($to) {
                    $query->whereDate('created_at', '<=', $to);
                }
            })
            ->orderBy('created_at', 'desc');
    }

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
                'buttons' => [$hideButtonsArray],
                'order' => [[1, 'desc']],
                'language' => ['url' => '//cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json'],
            ]);
    }

    protected function getColumns()
    {
        return [
            ['name' => 'id', 'data' => 'id', 'title' => 'ID'],
            ['name' => 'image', 'data' => 'image', 'title' => 'Image', 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
            ['name' => 'name', 'data' => 'name', 'title' => 'Name', 'orderable' => false, 'searchable' => true],
            ['name' => 'email', 'data' => 'email', 'title' => 'Email', 'orderable' => false, 'searchable' => true],
            ['name' => 'phone', 'data' => 'phone', 'title' => 'Phone', 'orderable' => false, 'searchable' => true],
            ['name' => 'referrals_count', 'data' => 'referrals_count', 'title' => 'عدد المستخدمين المدعويين', 'orderable' => false, 'searchable' => false],
            ['name' => 'free_umrah', 'data' => 'free_umrah', 'title' => 'العمرة المجانية', 'orderable' => false, 'searchable' => false],
            ['name' => 'created_at', 'data' => 'created_at', 'title' => 'تاريخ الإنشاء', 'orderable' => false, 'searchable' => true],
            ['name' => 'actions', 'data' => 'actions', 'title' => 'التحكم', 'exportable' => false, 'printable' => false, 'orderable' => false, 'searchable' => true],
        ];
    }

    protected function filename()
    {
        return 'User_' . date('YmdHis');
    }
}
