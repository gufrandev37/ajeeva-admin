<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        /* ================= STATIC DATA ================= */

        $roles = [
            ['id'=>1,'name'=>'SuperAdmin','twoFA'=>true,'notifyOnLogin'=>true],
            ['id'=>2,'name'=>'Finance Head','twoFA'=>false,'notifyOnLogin'=>false],
            ['id'=>3,'name'=>'Marketing Manager','twoFA'=>false,'notifyOnLogin'=>false],
            ['id'=>4,'name'=>'Order Processor','twoFA'=>false,'notifyOnLogin'=>false],
            ['id'=>5,'name'=>'Inventory Executive','twoFA'=>false,'notifyOnLogin'=>false],
            ['id'=>6,'name'=>'Custom Support','twoFA'=>false,'notifyOnLogin'=>false],
            ['id'=>7,'name'=>'Affiliate Manager','twoFA'=>false,'notifyOnLogin'=>false],
        ];

        $modules = [
            "Admin",
            "Inventory",
            "Marketing",
            "Order",
            "Setting",
            "Support"
        ];

        $users = [
            ['email'=>'admin@gmail.com','role'=>'SuperAdmin'],
            ['email'=>'finance@gmail.com','role'=>'Finance Head'],
            ['email'=>'marketing@gmail.com','role'=>'Marketing Manager'],
            ['email'=>'order@gmail.com','role'=>'Order Processor'],
            ['email'=>'inventory@gmail.com','role'=>'Inventory Executive'],
            ['email'=>'support@gmail.com','role'=>'Custom Support'],
            ['email'=>'affiliate@gmail.com','role'=>'Affiliate Manager'],
        ];

        $actions = ['view','add','edit','delete'];

        return view('admin.dashboard.admin.index', compact(
            'roles',
            'modules',
            'users',
            'actions'
        ));

        /*
        ================= DYNAMIC VERSION (Later) =================

        $roles = Role::all();
        $modules = Module::pluck('name');
        $users = User::with('role')->get();
        $actions = ['view','add','edit','delete'];

        return view('admin.rbac.index', compact(
            'roles','modules','users','actions'
        ));
        */
    }
}