<?php

namespace App\Helpers;

class Constant
{
    const YES_NO = [
        'Yes' => 1,
        'No' => 2
    ];

    const ACCOUNT_TYPE = [
        'User' => 1,
        'Agent' => 2,
        'Admin' => 3
    ];
    const ACCOUNT_STRING_TYPE_MESSAGES = [
         1 => 'agents',
         2 => 'users'
    ];

    const ACCOUNT_STRING_TYPE = [
        1 => 'users',
        2 => 'agents'
    ];

    const STATUS = [
        'Active' => 1,
        'Not active' => 2,
    ];


    const USER_VERIFIED = [
        'Verified' => 1,
        'Not verified' => 2
    ];

   const REPLACEMENT_STATUS = [
       'Pending' => 1,
       'Rejected' => 2,
       'Started' => 3,
       'Finished' => 4,
       'Cancelled' => 5 ,
       'Coming' => 6 ,
       'Accepted' => 7,
   ];

   const CONTACT_TYPE = [
        'Contact us' => 1,
        'Complaint and suggestions' => 2
    ];

    const SETTING_KEYS = [
        'About us' => 1,
        'Terms conditions' => 2,
        'Privacy' => 3
    ];

    const VERIFICATION_OBJECTIVE = [
        'Verify' => 1,
        'Reset' => 2,
    ];

    const VERIFICATION_INFORMATION_TYPE = [
        'Email' => 1,
        'Phone' => 2
    ];

    const VERIFICATION_USED = [
        'Used' => 1,
        'Not used' => 2,
    ];

    const FILTER_AGENTS_ORDER_BY = [
        'Nearest' => 1,
        'Furthest' => 2,
        'Highest rate' => 3,
        'Lowest rate'  => 4,
        'Highest replacements' => 5,
        'Lowest replacements'  => 6,
    ];

   const NOTIFICATION_TYPE = [
       'Payment' => 1 ,
       'Message' => 2 ,
       'Replacement' => 3,
       'Admin'  => 4
   ];

    const USERS_PROFILE_IMAGES_FOLDER_NAME = 'users_profile';
    const AGENTS_PROFILE_IMAGES_FOLDER_NAME = 'agents_profile';
    const ADMINS_PROFILE_IMAGES_FOLDER_NAME = 'admins_profile';
    const AGENTS_PERSONAL_CARD_IMAGES_FOLDER_NAME = 'agents_personal_cards';
    const AGENTS_EDUCATIONAL_DEGREE_IMAGES_FOLDER_NAME = 'agents_educational_degree';
    const MESSAGES_MEDIA_FOLDER_NAME = 'chat_messages_media';


}
