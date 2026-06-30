<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FillFormClausesController extends Controller
{
    public function indexfillFormClauses()
    {
        return view('admin.fillform.index');
    }
    public function createfillFormClauses()
    {
        return view('admin.fillform.create');
    }
}
