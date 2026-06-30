<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StandardClausesController extends Controller
{
    public function indexStandardClauses()
    {
        return view('admin.standard.index');
    }
    public function createStandardClauses()
    {
        return view('admin.standard.create');
    }
}
