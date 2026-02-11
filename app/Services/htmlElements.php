<?php

namespace App\Services;

/***
 * Class htmlElements
 * @package App\Services
 */
class htmlElements
{
    /* Input Title */
    const inputTitleName                = 'Name';
    const inputTitleTitle               = 'Title';
    const inputTitlePhone               = 'Phone';
    const inputTitleEmail               = 'Email';
    const inputTitlePassword            = 'Password';
    const inputTitleVerifyPassword      = 'Verify password';
    const inputTitleCity                = 'City';
    const inputTitleRegion              = 'Region';
    const inputTitleAddress             = 'Address';
    const inputTitleRevenue             = 'Revenue';
    const inputTitleExpense             = 'Expense';
    const inputTitleNotes               = 'Notes';
    const inputTitleIsFree              = 'Is free';
    const inputTitlePeriod              = 'Period';
    const inputTitlePeriodType          = 'Period type';
    const inputTitlePrice               = 'Price';
    const inputTitlePriceBefore         = 'Price before';
    const inputTitleDescription         = 'Description';
    const inputTitleContent             = 'Content';
    const inputTitleImage               = 'Image';
    const inputTitleFile                = 'File';
    const inputTitleCompanyName         = 'Company name';
    const inputTitleCompanyPhone        = 'Company phone';
    const inputTitleCompanyEmail        = 'Company email';
    const inputTitleCompanyAddress      = 'Company address';
    const inputTitleCurrency            = 'Currency';
    const inputTitleQuestion            = 'Question';
    const inputTitleAnswer              = 'Answer';
    const inputTitleCorrectAnswer       = 'Correct answer';

    /* Input Type */
    const inputTypeText                 = 'text';
    const inputTypeEmail                = 'email';
    const inputTypeNumber               = 'number';
    const inputTypePassword             = 'password';
    const inputTypeFile                 = 'file';
    const inputTypeDate                 = 'date';
    const inputTypeTime                 = 'time';
    const inputTypeDateTime             = 'datetime-locale';
    const inputTypeTextArea             = 'textarea';
    const inputTypeCheckBox             = 'checkbox';

    /* Input Name */
    const inputNameName                 = 'name';
    const inputNameTitle                = 'title';
    const inputNamePhone                = 'phone';
    const inputNameEmail                = 'email';
    const inputNamePassword             = 'password';
    const inputNameVerifyPassword       = 'password_confirmation';
    const inputNameCity                 = 'city';
    const inputNameRegion               = 'region';
    const inputNameAddress              = 'address';
    const inputNameRevenue              = 'revenues';
    const inputNameExpense              = 'expenses';
    const inputNameNotes                = 'notes';
    const inputNameIsFree               = 'is_free';
    const inputNamePeriod               = 'period';
    const inputNamePeriodType           = 'period_type';
    const inputNamePrice                = 'price';
    const inputNamePriceBefore          = 'price before';
    const inputNameDescription          = 'description';
    const inputNameContent              = 'content';
    const inputNameText                 = 'text';
    const inputNameImage                = 'image';
    const inputNameFile                 = 'file';
    const inputNameCompanyName          = 'company_name';
    const inputNameCompanyPhone         = 'company_phone';
    const inputNameCompanyEmail         = 'company_email';
    const inputNameCompanyAddress       = 'company_address';
    const inputNameCurrency             = 'currency';
    const inputNameQuestion             = 'question';
    const inputNameAnswer               = 'answer';
    const inputNameCorrectAnswer        = 'correct_answer';


    const PERMISSIONS  = [
            'HOME'                      => 'home',
            'ADMINS'                    => 'admins',
            'STUDENTS'                  => 'students',
            'INSTRUCTORS'               => 'instructors',
            'AVATARS'                   => 'avatars',
            'COUNTRIES'                 => 'countries',
            'EDUCATIONAL STAGES'        => 'educational_stages',
            'GRADES'                    => 'grades',
            'SUBJECTS'                  => 'subjects',
            'CLASSES'                   => 'classes',
            'CHAPTERS'                  => 'chapters',
            'QUESTIONS'                 => 'questions',
            'SLIDERS'                   => 'sliders',
            'EXAMS'                     => 'exams',
            'SETTINGS'                  => 'settings',
            'NOTIFICATIONS'             => 'notifications',
            'CONTACT US'                => 'contact_us',
            'COMPLAIN SUGGESTION'       => 'complain_suggestion',
    ];
}
