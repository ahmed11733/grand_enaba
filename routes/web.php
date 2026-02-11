<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Http\Request;

@include "admin.php";

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/en', function () {
    return view('en');
});

Route::get('/fr', function () {
    return view('fr');
});

Route::get('/am', function () {
    return view('am');
});

Route::get('/ur', function () {
    return view('ur');
});



Route::get('/test-pusher', function () {
    return view('pusher');
});
Route::get('/test-pusher-function', function () {
    $options = array(
        'cluster' => 'eu',
        'useTLS' => true
    );
    $pusher = new \Pusher\Pusher(
        'e03a9f006f0981db304d',
        'b5056a115046b1bae353',
        '1361041',
        $options
    );


    $data['message'] = 'hello world';

    broadcast(new \App\Events\SendOrderEvent(1));
    return 'true';

});

Route::get('/translations', function () {
    return [
        'Search' => __('Search'),
    ];
});


Route::get('/user/delete', function () {
    return view('delete-user');
})->name('users.delete.show');


Route::post('/user/delete', function (Request $request) {
    $user = User::query()->where('phone', $request->mobile)->first();

    if ($user) {
        $user->delete();
        return response()->json(['message' => 'User deleted successfully']);
    }

    return response()->json(['error' => 'User not found'], 404);
})->name('users.delete');
