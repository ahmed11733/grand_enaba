<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>
<table>
    <thead>
    <tr>

        <th style="text-align: center;color: #ffbc22;background:#e9edf1 ; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.identifier')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background:#e9edf1 ; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.order_type')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.order_number')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.user_name')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.provider_name')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.address')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.status')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.total')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.provider_total')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.app_total')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.user_collected_money')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.delivery_cost')}}
        </th>
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{__('admin.ordered_at')}}
        </th>
        @foreach($services as $service)
        <th style="text-align: center;color: #ffbc22;background: #e9edf1; font-size: 12px; font-weight: 800; font-family: 'Segoe UI Semilight';">
            {{$service->name}}
        </th>
        @endforeach

    </tr>
    </thead>
    <tbody>
    @foreach($orders as $order)
        <tr>

            <td style="text-align: center; font-family: 'Segoe UI Semilight';">{{$order->id}}</td>
            <td style="text-align: center; font-family: 'Segoe UI Semilight';">{{__('admin.'.$order->order_type)}}</td>

            <td style="text-align: center; font-family: 'Segoe UI Semilight';">{{$order->order_number}}</td>
            <td style="text-align: center; font-family: 'Segoe UI Semilight';">
                {{$order->user->name}}
            </td>


            <td style="text-align: center; font-family: 'Segoe UI Semilight';">
                @if($order->provider)
                    <a>{{$order->provider->name}}</a>
                @else
                    {{__('admin.not-accepted-yet')}}
                @endif
            </td>
            <td>{{$order->address->address}}</td>

            <td style="text-align: center; font-family: 'Segoe UI Semilight';">
                {{__('admin.'.$order->status->status)}}
            </td>
            <td style="text-align: center; font-family: 'Segoe UI Semilight';">{{$order->total}}</td>
            <td style="text-align: center; font-family: 'Segoe UI Semilight';">{{$order->provider_total}}</td>
            <td style="text-align: center; font-family: 'Segoe UI Semilight';">{{$order->app_total}}</td>
            <td style="text-align: center; font-family: 'Segoe UI Semilight';">{{$order->user_collected_money}}</td>
            <td style="text-align: center; font-family: 'Segoe UI Semilight';"> <span class="badge badge-danger">
          {{$order->delivery_cost}}
                                        </span>
            </td>
            <td style="text-align: center; font-family: 'Segoe UI Semilight';">{{$order->ordered_at}}</td>
            <td style="text-align: center; font-family: 'Segoe UI Semilight';">{{$order->created_at}}</td>
            @foreach($services as $service)

                @if(in_array($service->id,$order->services()->pluck('service_id')->toArray()) )
                    <td style="text-align: center; font-family: 'Segoe UI Semilight';"><span>&#10004;</span>
                    </td>
                @else
                    <td style="text-align: center; font-family: 'Segoe UI Semilight';"><span>&#10006;</span></td>
                @endif


            @endforeach


        </tr>
    @endforeach
    </tbody>
</table>
</html>
