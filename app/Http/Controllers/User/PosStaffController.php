<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\User\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PosStaffController extends Controller
{
    private function guardOwnerAccess(): void
    {
        if (!Auth::guard('web')->check() || !is_null(Auth::guard('web')->user()->admin_id)) {
            abort(403);
        }
    }

    private function ownerId(): int
    {
        return (int) Auth::guard('web')->user()->id;
    }

    private function getOrCreatePosStaffRole(): Role
    {
        return Role::query()->updateOrCreate(
            [
                'user_id' => $this->ownerId(),
                'name' => 'POS Staff',
            ],
            [
                'permissions' => json_encode(['Dashboard', 'POS']),
            ]
        );
    }

    private function posStaffQuery()
    {
        return User::query()
            ->where('admin_id', $this->ownerId())
            ->whereHas('role', function ($query) {
                $query->where('user_id', $this->ownerId())
                    ->where(function ($roleQuery) {
                        $roleQuery->where('name', 'POS Staff')
                            ->orWhere('permissions', json_encode(['Dashboard', 'POS']));
                    });
            })
            ->latest('id');
    }

    public function index(Request $request)
    {
        $this->guardOwnerAccess();

        $searchKey = trim((string) $request->input('term', ''));

        $query = $this->posStaffQuery();

        if ($searchKey !== '') {
            $query->where(function ($builder) use ($searchKey) {
                $builder->where('first_name', 'like', '%' . $searchKey . '%')
                    ->orWhere('last_name', 'like', '%' . $searchKey . '%')
                    ->orWhere('username', 'like', '%' . $searchKey . '%')
                    ->orWhere('email', 'like', '%' . $searchKey . '%');
            });
        }

        $data['staffMembers'] = $query->get();
        $data['defaultPassword'] = 'Pos123456!';

        return view('user.pos.staff.index', $data);
    }

    public function store(Request $request)
    {
        $this->guardOwnerAccess();

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|max:255',
            'last_name' => 'nullable|max:255',
            'username' => [
                'required',
                'max:255',
                Rule::unique('users', 'username'),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'password' => 'required|min:8|max:255',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            $validator->getMessageBag()->add('error', 'true');

            return response()->json($validator->errors());
        }

        $role = $this->getOrCreatePosStaffRole();

        User::query()->create([
            'role_id' => $role->id,
            'admin_id' => $this->ownerId(),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => (int) $request->status,
            'online_status' => 1,
            'email_verified' => 1,
        ]);

        Session::flash('success', 'Staf POS berhasil ditambahkan.');

        return 'success';
    }

    public function update(Request $request)
    {
        $this->guardOwnerAccess();

        $staff = $this->posStaffQuery()->where('id', $request->staff_id)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|integer',
            'first_name' => 'required|max:255',
            'last_name' => 'nullable|max:255',
            'username' => [
                'required',
                'max:255',
                Rule::unique('users', 'username')->ignore($staff->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($staff->id),
            ],
            'password' => 'nullable|min:8|max:255',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            $validator->getMessageBag()->add('error', 'true');

            return response()->json($validator->errors());
        }

        $staff->first_name = $request->first_name;
        $staff->last_name = $request->last_name;
        $staff->username = $request->username;
        $staff->email = $request->email;
        $staff->status = (int) $request->status;

        if ($request->filled('password')) {
            $staff->password = Hash::make($request->password);
        }

        $staff->save();

        Session::flash('success', 'Staf POS berhasil diperbarui.');

        return 'success';
    }

    public function delete(Request $request)
    {
        $this->guardOwnerAccess();

        $staff = $this->posStaffQuery()->where('id', $request->staff_id)->firstOrFail();
        $staff->delete();

        Session::flash('success', 'Staf POS berhasil dihapus.');

        return back();
    }
}