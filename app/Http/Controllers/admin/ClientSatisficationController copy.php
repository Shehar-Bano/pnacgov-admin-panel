<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ClientSatisficationRequest;
use App\Models\ClientSatisfication;
use App\Models\User;
use App\Models\UserDetail;

class ClientSatisficationController extends Controller
{
    public function clientSatisficationIndex()
    {
        $user_id = auth()->id();
        $user = ClientSatisfication::where('userDetail', function($query) use ($user_id){
            $query->where('user_id', $user_id);
        })->first();
        // dd($user->userDetail->designation);
        return view('admin.client_satisfied.index', compact('user'));
    }


    public function clientSatisficationStore($id)
    {
        // dd($request->all());

        $data = $request->validated();
        $data['user_id'] = auth()->id();
        ClientSatisfication::create($data);

        return redirect()->back()->with('success', 'Client Satisfaction Form submitted successfully.');
    }
}

