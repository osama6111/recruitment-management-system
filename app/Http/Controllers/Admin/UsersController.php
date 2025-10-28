<?php

namespace App\Http\Controllers\Admin;
    
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('permission:Users', ['only' => ['index']]);
        $this->middleware('permission:Create User', ['only' => ['create', 'store']]);
        $this->middleware('permission:Edit User', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Delete User', ['only' => ['destroy']]);
        $this->middleware('permission:Show User', ['only' => ['show']]);

    }
   
    public function index(Request $request)
    {
        $users = User::latest()->paginate(5);
        return view('pages.users.index',compact('users'));
    }

    public function create()
    {
        $roles = Role::pluck('name','name')->all();
        return view('pages.users.create',compact('roles'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);
    
        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
    
        $user = User::create($input);
        $user->assignRole($request->input('roles'));
    
        return redirect()->route('users.index')->with('success','User created successfully');
    }
    
    public function show($id)
    {
        $user = User::find($id);

        return view('pages.users.show',compact('user'));
    }
    
    // public function edit($id)
    // {
    //     $users = User::find($id);
    //     $roles = Role::pluck('name','name')->all();
    //     $AllRoles = Role::all();
    //     $userRole = $users->roles->pluck('name','name')->all();
    
    //     return view('pages.users.edit',compact('users','roles','userRole','AllRoles'));
    // }

    public function edit($id)
{
    $users = User::find($id);
    $roles = Role::select('name')->distinct()->pluck('name', 'name')->all();
    $AllRoles = Role::distinct()->get();
    $userRole = $users->roles()->distinct()->pluck('name', 'name')->all();

    return view('pages.users.edit', compact('users', 'roles', 'userRole', 'AllRoles'));
}


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
            'password' => 'nullable|same:confirm-password',
            'roles' => 'required'
        ]);
        
    
        $input = $request->all();
        if(!empty($input['password'])){ 
            $input['password'] = Hash::make($input['password']);
        }else{
            $input = Arr::except($input,array('password'));    
        }
    
        $user = User::find($id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id',$id)->delete();
    
        $user->assignRole($request->input('roles'));
    
        return redirect()->route('users.index')->with('success','User updated successfully');
    }
    
    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->route('users.index')->with('success','User deleted successfully');
    }
}