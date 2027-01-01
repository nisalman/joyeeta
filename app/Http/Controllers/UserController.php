<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserFromRequest;
use App\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('user.view', ['users' => User::latest('id')->get()]);
    }

    public function create()
    {
        return view('user.form', ['user' => new User()]);
    }

    public function store(UserFromRequest $request)
    {
        $user = new User();
        $user->status = 1;
        $this->fill($user, $request)->save();

        return redirect()->route('user.index')->with('successMsg', 'User Successfully Saved');
    }

    public function edit($id)
    {
        return view('user.form', ['user' => User::findOrFail($id)]);
    }

    public function update(UserFromRequest $request, $id)
    {
        $this->fill(User::findOrFail($id), $request)->save();

        return redirect()->route('user.index')->with('successMsg', 'User Successfully Updated');
    }

    public function deactivated(Request $request, $id)
    {
        if ($request->user()->id == $id) {
            toastr()->error('You cannot deactivate your own account.');

            return redirect()->back();
        }

        return $this->setStatus($id, 0, 'User Successfully Deactivated');
    }

    public function reactivated($id)
    {
        return $this->setStatus($id, 1, 'User Successfully Reactivated');
    }

    private function setStatus($id, int $status, string $message)
    {
        $user = User::findOrFail($id);
        $user->status = $status;
        $user->save();

        return redirect()->back()->with('successMsg', $message);
    }

    private function fill(User $user, UserFromRequest $request): User
    {
        $user->name = $request->name;
        $user->mobile = $request->number;
        $user->email = $request->email;
        $user->address = $request->address;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        // The form has no super admin option, so saving one must not demote them
        if (! $user->isSuperAdmin()) {
            $user->user_role_id = (int) $request->userType;
            $user->role_name = User::ROLES[$user->user_role_id];
        }

        return $user;
    }
}
