<?php

namespace App\Http\Controllers\Api\V100\Agent;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Profile\UpdateProfileRequest;
use App\Http\Resources\User\UserResource;
use App\Http\Traits\ImageTrait;
use App\Models\User;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function update(UpdateProfileRequest $request){

        $user = User::find(auth('sanctum')->id());

        $user->update([
            'phone'             => $request->phone ? $request->phone : $user->phone,
            'email'             => $request->email ? $request->email : $user->email,
            'name'              => $request->name,
            'date_of_birth'     => $request->date_of_birth,
        ]);

        if ($request->profile_image) { // Right delete image ?
            if (auth()->user()->hubFiles()->exists()) {
                deleteImage(auth()->user()->hubFiles->get_folder_file(), auth()->user()->hubFiles());
            }

            if ($user->account_type == Constant::ACCOUNT_TYPE['User']){
                $folderName = Constant::USERS_PROFILE_IMAGES_FOLDER_NAME;
            }else{
                $folderName = Constant::AGENTS_PROFILE_IMAGES_FOLDER_NAME;
            }

            storeImage([
                'value'             => $request->profile_image,
                'folderName'        => $folderName,
                'model'             => $user,
                'saveInDatabase'    => true
            ]);
        }

        return RespondActive::success('The action ran successfully!', new UserResource($user));
    }


//    public function delete(){
//
//        $user = User::find(auth()->user()->id);
//        $user->delete();
//
//        return RespondActive::success('The action ran successfully!');
//    }

}
