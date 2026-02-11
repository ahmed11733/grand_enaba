<?php

namespace App\Http\Controllers\Api\V100\App\Chat;

use App\Events\MyMessagesEvent;
use App\Events\SendMessageEvent;
use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Chat\GetChatMessagesRequest;
use App\Http\Requests\Api\V100\Chat\SetMessageRequest;
use App\Http\Resources\Chat\ConversationResource;
use App\Http\Resources\Chat\MessageResource;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Replacement;
use App\Models\User;
use App\Services\External\Notification;
use App\Services\RespondActive;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function getChats(Request $request)
    {
        $conversations = Conversation::where(function ($query) use ($request) {
                $query->where( 'user_one_id', auth()->user()->id)->orWhere( 'user_two_id', auth()->user()->id );
            })
                ->with('message')
                ->orderBy('created_at','desc')
                ->paginate();
        foreach ($conversations as $conversation) {
            if(auth()->user()->id == $conversation->message->receiver_id) {
                $conversation['user'] = $conversation->message->sender;
            }
            else{
                $conversation['user'] =$conversation->message->receiver;
            }
        }

        $messages = ConversationResource::collection($conversations)->response()->getData();

        return RespondActive::success('The action ran successfully!', $messages);
    }

    public function setMessage(SetMessageRequest $request)
    {

        $conversationForUser =
            Conversation::where(['user_one_id' => auth()->user()->id, 'user_two_id' => $request->user_id])
                ->first();
        $conversationForAgent =
            Conversation::where(['user_one_id' => $request->user_id, 'user_two_id' => auth()->id()])
                ->first();


        if (!$conversationForUser && !$conversationForAgent) {
            $conversationForUser = Conversation::create([
                'user_one_id' => auth()->id(),
                'user_two_id' => $request->user_id
            ]);

        }

        $message = Message::create([
            'conversation_id'   => $conversationForUser?$conversationForUser->id:$conversationForAgent->id,
            'sender_id'         => auth()->id(),
            'receiver_id'       => $request->user_id,
            'replacement_id'    => $request->replacement_id,
            'message'           => $request->message,
        ]);


        if ($request->image) {
            storeImage([
                'value'             => $request->image,
                'folderName'        => Constant::MESSAGES_MEDIA_FOLDER_NAME,
                'model'             => $message,
                'saveInDatabase'    => true
            ]);
        }

//
        broadcast(new SendMessageEvent($message));
        broadcast(new MyMessagesEvent($message,auth()->user()->id));
        broadcast(new MyMessagesEvent($message,$request->user_id));
        $message['user']=$message->sender;
        $message['replacement_status']=$message->replacement->status->status;

           Notification::notify(Constant::ACCOUNT_STRING_TYPE_MESSAGES[auth()->user()->account_type],
                Constant::NOTIFICATION_TYPE['Message'],
                [$request->user_id],
               $request->replacement_id,
               __('New Message'),
               $request->message,
               auth()->user()->name,
               $request->message , $message);

        $message['replacement_id']=(int)$message->replacement_id;
        $message->image = $message->image()?$message->image():null;

//        dd($message->replacement->status->status);
        return RespondActive::success('The action ran successfully!', $message);
    }

    public function getChatMessages(GetChatMessagesRequest $request)
    {
        $data=[];
        $messages = Message::where('replacement_id',request()->replacement_id)
            ->where(function ($query){
            $query->where( ['sender_id' => auth('sanctum')->user()->id, 'receiver_id' => request()->user_id] );
        })->orWhere(function ($query) use ($request) {
                $query->where( ['sender_id' => request()->user_id, 'receiver_id' => auth('sanctum')->user()->id] );
            })->orderBy('created_at','desc');

        $messages->update([ 'read_at' => Carbon::now()]);
        $messages = MessageResource::collection($messages->paginate(10))->response()->getData();

        $user = User::whereId($request->user_id)->first();
        $replacement = Replacement::whereId($request->replacement_id)->first();
        $data['id'] = $user->id;
        $data['name'] = $user->name;
        $data['image'] = $user->image();
        $data['status'] = $replacement->status->status;
        $data['messages']=$messages;

        return RespondActive::success('The action ran successfully!', $data);
    }
}
