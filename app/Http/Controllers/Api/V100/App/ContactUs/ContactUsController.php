<?php

namespace App\Http\Controllers\Api\V100\App\ContactUs;


use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\ContactUs\SetContactUsRequest;
use App\Models\ContactUs;
use App\Services\RespondActive;

class ContactUsController extends Controller
{
    public function store(SetContactUsRequest $request){

        ContactUs::create($request->validated());
        return RespondActive::success('Message Sent, we will contact you soon.');
    }
}
