<?php

namespace App\Services\Willbeagent;

use App\Helpers\Constant;
use App\Http\Resources\Advertisement\AdvertisementResource;
use App\Http\Resources\Category\CategoryResource;
use App\Models\Advertisement;
use App\Models\Category;
use App\Models\Playground;

class PlaygroundService
{
    /**
     * Return the users with type store based on parameters.
     *
     * @param  Array  $data ['search', 'store_id', 'country_id', 'city_ids', 'category_id', 'sub_category_id', 'properties',
     *                       'usersActionsType', 'premium', 'random', 'max_price', 'min_price', 'followings',
     *                       'max_rate', 'min_rate', 'orderByKey', 'orderBySort', 'limit', 'paginate']
     */

    public static function playgroundsBasedOnParameters($data)
    {
        $playgrounds = Playground::with( 'hubFiles', 'services','products','rate')
            ->when($data['has_discount'] ?? false, function ($query) use ($data) {
                $query->where('has_discount', $data['has_discount']);
            })
            ->when($data['types'] ?? false, function ($query) use ($data) {
                $query->whereIn('type', $data['types']);
            })
            ->when($data['city_ids'] ?? false, function ($query) use ($data) {
                $query->whereIn('city_id', $data['city_ids']);
            })
            ->when($data['service_ids'] ?? false, function ($query) use ($data) {
                $query->whereHas('services' , function ($query) use ($data){
                   $query->whereIn('service_id', $data['service_ids']);
                });
            })


            ->when($data['orderByKey'] ?? false && $data['orderBySort'] ?? false, function ($query) use($data) {
                $query->orderBy($data['orderByKey'], $data['orderBySort']);
            });


        if ($data['paginate'] ?? false) {
            return $playgrounds->paginate($data['limit']);
        }



        return $playgrounds->take($data['limit'])->get();
    }

}
