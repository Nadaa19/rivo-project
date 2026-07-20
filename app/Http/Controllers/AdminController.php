<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use App\Models\Cat;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $admins= Admin::all();
        return view('dashboard.pages.admins.view',compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.pages.admins.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request)
    {
        $admin=$request->except('_token');
        $admin['img']=$request->file('img')->store('images/admins','public');
        Admin::create($admin);

        return to_route('admin.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        $roles=Admin::all();
        return view('dashboard.pages.admins.edit',compact('admin','roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {

        $adminData=$request->except('_token');
        if($request->hasFile('img')){
            unlink(storage_path('app/public/'.$admin->img));
            $adminData['img']=$request->file('img')->store('images/admins','public');
        }
        $admin->update($adminData);
        return to_route('admin.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        unlink(storage_path('app/public/'.$admin->img));
        $admin->delete();
        return to_route('admin.index');
    }
}
