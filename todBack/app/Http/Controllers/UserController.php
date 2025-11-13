<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function getUsers()
    {
        return DataTables::of(
        DB::table('users')->select('name', 'email', 'admin', 'confirmed')
    )->make(true);
    }
}
