<?php

namespace App\Services\User;

use App\Helpers\Constant;
use App\Http\Resources\User\StoreResource;
use App\Models\User;

class StoreService
{
       /**
        * Return the users with type store based om paramters.
        *
        * @param  Array  $data ['relations', 'country_id', 'category_id', 'premium', 'followings', 'most_rated', 'limit']
        */
    public static function storesBasedOnParameters($data)
    {
        $stores =
        User::getVerifiedUserBasedOnType(Constant::USER_TYPE['Store'])
        ->where('complete_profile', 1)
        ->when($data['relations'] ?? false, function ($query) use($data) {
            $query->with($data['relations']);
        })
        ->when($data['search'] ?? false, function ($query) use ($data) {
            $query->where('name', 'like', '%' . $data['search'] . '%');
//            ->orWhere('nickname', 'like', '%' . $data['search'] . '%');
        })
        ->when($data['nickname'] ?? false, function ($query) use ($data) {
//            $query->where('nickname', 'like', '%' . $data['nickname'] . '%')
            $query->where('nickname', 'like', '%' . $data['nickname'] . '%');
        })
        ->when($data['country_id'] ?? false, function ($query) use($data) {
            $query->whereHas('city.country', function ($query) use ($data) {
                $query->where('id', $data['country_id']);
            });
        })
        ->when($data['city_ids'] ?? false, function ($query) use ($data) {
            $query->whereIn('city_id', $data['city_ids']);
        })
        ->when($data['area_ids'] ?? false, function ($query) use ($data) {
            $query->whereIn('area_id', $data['area_ids']);
        })
        ->when($data['category_id'] ?? false, function ($query) use($data) {
            $query->whereHas('categories', function ($query) use ($data) {
                $query->where('category_id', $data['category_id']);
            });
//            $query->whereHas('advertisements', fn($query) => $query
//                ->whereHas('subCategory',fn($query)=>$query->where('parent_id', $data['category_id'])
//                )
//            );

        })
        ->when($data['category_ids'] ?? false, function ($query) use($data) {
            $query->whereHas('categories', function ($query) use ($data) {
                $query->whereIn('category_id', $data['category_ids']);
            });
//            $query->whereHas('advertisements', fn($query) => $query
//                ->whereHas('subCategory',fn($query)=>$query->whereIn('parent_id', $data['category_ids'])
//                )
//            );

        })
        ->when($data['premium'] ?? false == Constant::PREMIUM_STATUS['True'], function ($query) use($data) {
            $query->where('premium', Constant::PREMIUM_STATUS['True']);
        })
        ->when($data['followings'] ?? false, function ($query) use($data) {
            $query->whereHas('followings', function ($query) use ($data) {
                $query->where('follower_id', auth('sanctum')->id());
            });
        })
        ->when($data['followers'] ?? false, function ($query) use($data) {
            $query->whereHas('followers', function ($query) use ($data) {
                $query->where('follower_id', auth('sanctum')->id());
            });
        })
        ->when(auth('sanctum')->user(), function ($query) use($data) {
            $query->whereDoesntHave('usersBlockedStores', function ($query) {
                $query->where('user_id', auth('sanctum')->id());
            });
        })
        ->when($data['max_rate'] ?? false && $data['min_rate'] ?? false, function ($query) use ($data) {
            $query->where('average_rate', '>=', $data['min_rate'] )->where('average_rate', '<=', $data['max_rate'] );
        })
        ->when($data['orderByKey'] ?? false && $data['orderBySort'] ?? false, function ($query) use($data) {
            $query->orderBy($data['orderByKey'], $data['orderBySort']);
        })
        ->when($data['story'] ?? false, function ($query) use($data) {
            $query->with('newStories');
        });

        if ($data['paginate'] ?? false) {
            return $stores->paginate($data['limit']);
        }

        return $stores->take($data['limit'])->get();
    }
}
