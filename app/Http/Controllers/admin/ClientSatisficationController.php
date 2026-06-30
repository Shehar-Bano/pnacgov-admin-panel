<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CertificationGeneral;
use App\Models\ClientSatisfication;
use App\Models\User;
use Illuminate\Http\Request;

class ClientSatisficationController extends Controller
{
    // public function clientSatisficationIndex($id)
    // {
    //     $application = CertificationGeneral::where('id', $id)->first();
    //     $user = User::with('userDetail')->where('id', $application->user_id)->first();
    //     $client = ClientSatisfication::where('user_id', $user->id)->first();

    //     return view('admin.client_satisfied.index', compact('client', 'application', 'user'));
    // }

    public function clientSatisficationIndex($id)
    {
        // dd($id);
        // $application = CertificationGeneral::with('user.userDetail', 'user.clientSatisfactions')->findOrFail($id);
        // $user = $application->user;
        // $client = $user->clientSatisfactions->first();

        $application = CertificationGeneral::with('user.userDetail', 'user.clientSatisfactions')->findOrFail($id);
        $user = $application->user;
        $client = $user?->clientSatisfactions->first() ?? null;

        return view('admin.client_satisfied.index', compact('application', 'user', 'client'));
    }


    public function clientSatisficationDetail($id)
    {
        $client = ClientSatisfication::with('user.userDetail')->where('id', $id)->first();

        return view('admin.client_satisfied.detail', compact('client'));
    }
}
