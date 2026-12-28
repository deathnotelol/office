<?php

// namespace App\Http\Controllers;

// use App\Models\User;
// use Illuminate\Http\Request;
// use Spatie\Permission\Models\Role;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;

// class UserController extends Controller
// {
//     public function __construct()
//     {
//         $this->middleware('permission:view user', ['only' => ['index']]);
//         $this->middleware('permission:create user', ['only' => ['create','store']]);
//         $this->middleware('permission:update user', ['only' => ['update','edit']]);
//         $this->middleware('permission:delete user', ['only' => ['destroy']]);
//     }

    
//     public function index()
//     {
//         $user = Auth::user();
    
//         if ($user->hasRole('super-admin')) {
//             $users = User::all(); // Full access
//         } else {
//             $users = User::where('id', $user->id)->get(); // Only their own account
//         }
    
//         return view('role-permission.user.index', ['users' => $users]);
//     }


//     public function create()
//     {
//         $roles = Role::pluck('name', 'name')->all();
//         return view('role-permission.user.create', ['roles' => $roles]);
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'email' => 'required|email|max:255|unique:users,email',
//             'password' => 'required|string|min:8|max:20',
//             'roles' => 'required'
//         ]);

//         $user = User::create([
//             'name' => $request->name,
//             'email' => $request->email,
//             'password' => Hash::make($request->password),
//         ]);

//         $user->syncRoles($request->roles);

//         return redirect('/users')->with('status', 'User created successfully with roles');
//     }

//     public function edit(User $user)
//     {
//         $roles = Role::pluck('name', 'name')->all();
//         $userRoles = $user->roles->pluck('name', 'name')->all();
//         return view('role-permission.user.edit', [
//             'user' => $user,
//             'roles' => $roles,
//             'userRoles' => $userRoles
//         ]);
//     }

//     public function update(Request $request, User $user)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'password' => 'nullable|string|min:8|max:20',
//             'roles' => 'required'
//         ]);

//         // အကယ်၍ login ဝင်ထားသော user သည် super-admin မဟုတ်ဘဲ, 
//         // ရွေးချယ်လိုက်သော roles ထဲတွင် 'super-admin' ပါနေလျှင် (သို့မဟုတ် ကိုယ့်အကောင့်ကို super-admin ပေးလျှင်) တားမြစ်ရန်
//         if (!Auth::user()->hasRole('super-admin')) {
//             if (in_array('super-admin', $request->roles)) {
//                 return redirect()->back()->with('error', 'You do not have permission to assign the Super Admin role.');
//             }
//         }

//         $data = [
//             'name' => $request->name,
//             'email' => $request->email,
//         ];

//         if (!empty($request->password)) {
//             $data += [
//                 'password' => Hash::make($request->password),
//             ];
//         }

//         $user->update($data);
//         $user->syncRoles($request->roles);

//         return redirect('/users')->with('status', 'User Updated Successfully with roles');
//     }

//     public function destroy($userId)
//     {
//         $user = User::findOrFail($userId);
//         $user->delete();

//         return redirect('/users')->with('status', 'User Delete Successfully');
//     }
// }

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view user', ['only' => ['index']]);
        $this->middleware('permission:create user', ['only' => ['create','store']]);
        $this->middleware('permission:update user', ['only' => ['update','edit']]);
        $this->middleware('permission:delete user', ['only' => ['destroy']]);
    }

    /**
     * Helper: လက်ရှိ Login ဝင်ထားသော user ရဲ့ အဆင့်အလိုက် 
     * ရွေးချယ်ခွင့်ရှိသော role များကို သတ်မှတ်ပေးခြင်း (Hierarchy)
     */
    private function getAllowedRoles($currentUser)
    {
        // Role တွေရဲ့ အဆင့်သတ်မှတ်ချက် (အမြင့်ဆုံးမှ အနိမ့်ဆုံးသို့)
        $hierarchy = [
            'super-admin'     => 5,
            'director'        => 4,
            'deputy-director' => 3,
            'officer'         => 2,
            'staff'           => 1,
            'dispatch'        => 1,
        ];

        // လက်ရှိ user ရဲ့ အမြင့်ဆုံး role ကို ရှာမည် (admin တွင် role တစ်ခုထاب့မက ရှိနိုင်သဖြင့် highest ကို ယူရန်)
        $userRoles = $currentUser->roles->pluck('name')->toArray();
        $currentUserLevel = 0;
        foreach ($userRoles as $rName) {
            if (isset($hierarchy[$rName]) && $hierarchy[$rName] > $currentUserLevel) {
                $currentUserLevel = $hierarchy[$rName];
            }
        }

        // super-admin ဖြစ်မှသာ super-admin အပါအဝင် အောက်အဆင့်အားလုံးကို မြင်ရမည်
        // အခြား role များအတွက် မိမိထက် အဆင့်နိမ့်သော သို့မဟုတ် ညီမျှသော role များကို ပြန်ထုတ်ပေးမည် 
        // (သို့မဟုတ် မိမိအောက်အဆင့်များကိုသာ ပေးချင်လျှင် $currentUserLevel > $level ဟု ပြောင်းနိုင်သည်)
        $allowedRoles = [];
        foreach ($hierarchy as $role => $level) {
            // ဥပမာ - ကိုယ့်ထက် အဆင့်မမြင့်သော role များကိုသာ ခွင့်ပြုရန်
            if ($currentUserLevel >= $level) {
                $allowedRoles[$role] = $role;
            }
        }

        return $allowedRoles;
    }

    public function index()
    {
        $user = Auth::user();
    
        if ($user->hasRole('super-admin')) {
            $users = User::all(); // Full access
        } else {
            // လိုအပ်ပါက ကိုယ့်အောက်အဆင့် user များကိုသာ ပြသရန် query ထပ်မံကြပ်မတ်နိုင်ပါသည်
            $users = User::where('id', $user->id)->get(); 
        }
    
        return view('role-permission.user.index', ['users' => $users]);
    }

    public function create()
    {
        $loginUser = Auth::user();
        $roles = $this->getAllowedRoles($loginUser);

        return view('role-permission.user.create', ['roles' => $roles]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:20',
            'roles'    => 'required|array'
        ]);

        $loginUser = Auth::user();
        $allowedRoles = $this->getAllowedRoles($loginUser);

        // Request လုပ်လာတဲ့ roles တွေထဲမှာ ကိုယ်ပိုင်ဆိုင်ခွင့်မရှိတဲ့ (အဆင့်မြင့်တဲ့) role တွေ ပါဝင်နေခြင်းရှိမရှိ စစ်ဆေးခြင်း
        foreach ($request->roles as $role) {
            if (!array_key_exists($role, $allowedRoles)) {
                return redirect()->back()->withInput()->with('error', 'You do not have permission to assign this role.');
            }
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->syncRoles($request->roles);

        return redirect('/users')->with('status', 'User created successfully with roles');
    }

    public function edit(User $user)
    {
        $loginUser = Auth::user();
        
        // Login ဝင်ထားသူ ပေးပိုင်ခွင့်ရှိသော role များကိုသာ ယူမည်
        $roles = $this->getAllowedRoles($loginUser);
        $userRoles = $user->roles->pluck('name', 'name')->all();

        return view('role-permission.user.edit', [
            'user'      => $user,
            'roles'     => $roles,
            'userRoles' => $userRoles
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'password' => 'nullable|string|min:8|max:20',
            'roles'    => 'required|array'
        ]);

        $loginUser = Auth::user();
        $allowedRoles = $this->getAllowedRoles($loginUser);

        // Security Check: မိမိပေးပိုင်ခွင့်မရှိသော role (ဥပမာ - ကိုယ့်ထက်အဆင့်မြင့်သော role) များကို တားမြစ်ရန်
        foreach ($request->roles as $role) {
            if (!array_key_exists($role, $allowedRoles)) {
                return redirect()->back()->withInput()->with('error', 'You do not have permission to assign one or more of the selected roles.');
            }
        }

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if (!empty($request->password)) {
            $data += [
                'password' => Hash::make($request->password),
            ];
        }

        $user->update($data);
        $user->syncRoles($request->roles);

        return redirect('/users')->with('status', 'User Updated Successfully with roles');
    }

    public function destroy($userId)
    {
        $user = User::findOrFail($userId);
        $user->delete();

        return redirect('/users')->with('status', 'User Delete Successfully');
    }
}