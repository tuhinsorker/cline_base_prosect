<?php

namespace Modules\UserManagement\Http\Controllers;

use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\DB;
use Modules\UserManagement\Http\DataTables\UserListDataTable;
use Modules\UserManagement\Http\Requests\PasswordChangeRequest;
use Modules\UserManagement\Support\ProtectedRoles;

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read_user_list')->only('userList', 'index');
        $this->middleware('permission:create_user_list')->only('userCreate', 'userStore');
        $this->middleware('permission:update_user_list')->only('userEdit', 'userUpdate');
        $this->middleware('permission:delete_user_list')->only('userDelete');
        // The user picker on the activity log page; it lists every user's name.
        $this->middleware('permission:read_activity_log|read_user_list')->only('getUserByAjax');
    }



    public function update(Request $request)
    {
        $id = Auth::user()->id;

        // Failing here returns 422 with the field errors instead of a 500 from the database.
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'contact_no' => 'nullable|string|max:20',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $profileUpdate = User::findOrFail($id);

            $profileUpdate->full_name = $request->full_name;
            $profileUpdate->email     = $request->email;
            // The form field is contact_no; the users column is "contact".
            $profileUpdate->contact = $request->contact_no;

            $this->updateSignature($profileUpdate, $request);

            $profileUpdate->save();

            DB::commit();

            $route = route('myProfile');
            return response()->json([
                'message' => __('language.profile_updated'),
                'route' => $route,
                'user' => $profileUpdate->only(['full_name', 'email', 'contact']),
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            // FIX 2: dd() was BEFORE rollback and logging — it dies immediately,
            // so rollback, activity log, and the error response never ran.
            // Removed dd(); use proper logging instead.
            activity()
                ->causedBy(auth()->user())
                ->log('Profile update error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => __('Something went wrong'),
            ], 500);
        }
    }

    /**
     * Update the user's signature file.
     */
    private function updateSignature($model, $request)
    {
        // FIX 3: Was doing a redundant second DB query just to get $old.
        // $model already IS the user record — use it directly.
        $old = $model->signature;

        if ($request->hasFile('signature')) {
            // FIX 4: Was deleting the old file TWICE via two different mechanisms.
            // deleteFile() AND manual unlink() — pick one. Using Storage::delete() for consistency.
            if ($old) {
                Storage::disk('public')->delete($old);
            }

            $requestFile = $request->file('signature');
            $name = time() . '.' . uploadExtension($requestFile);
            $path = Storage::disk('public')->putFileAs('signature', $requestFile, $name);
            $model->signature = $path;
        }
    }

    /**
     * Update profile picture.
     */
    public function profilePictureUpdate(Request $request, $id)
    {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        DB::beginTransaction();
        try {
            // Always the signed-in user: the {id} in the URL must not let one user change another's picture.
            $profileUpdate = User::findOrFail(Auth::id());

            if ($request->hasFile('profile_image')) {
                // Delete old file via Storage facade (consistent, avoids path issues)
                if ($profileUpdate->profile_image) {
                    Storage::disk('public')->delete($profileUpdate->profile_image);
                }

                $requestFile = $request->file('profile_image');
                $name = time() . '.' . uploadExtension($requestFile);
                $path = Storage::disk('public')->putFileAs('users', $requestFile, $name);

                // FIX 5: Image::make($request_file) re-reads the original temp file
                // but putFileAs() may have already moved it. Use the stored path instead.
                Image::make(Storage::disk('public')->path($path))
                    ->save(Storage::disk('public')->path($path));

                $profileUpdate->profile_image = $path;
            }

            $profileUpdate->save();
            DB::commit();

            return response()->json([
                'message' => __('language.profile_photo_updated'),
                'url' => url('/public/storage/' . $profileUpdate->profile_image),
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            // FIX 6: "return $e" was BEFORE activity log and error response,
            // so those lines were unreachable dead code. Fixed ordering.
            activity()
                ->causedBy(auth()->user())
                ->log('Profile picture update error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
            ], 500);
        }
    }

    /**
     * Update cover image.
     */
    public function coverImageUpdate(Request $request, $id)
    {
        $request->validate([
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        DB::beginTransaction();
        try {
            // Always the signed-in user, whatever {id} the URL carries.
            $profileUpdate = User::findOrFail(Auth::id());

            if ($request->hasFile('cover_image')) {
                // Delete old file cleanly
                if ($profileUpdate->cover_image) {
                    Storage::disk('public')->delete($profileUpdate->cover_image);
                }

                $requestFile = $request->file('cover_image');
                $name = time() . '.' . uploadExtension($requestFile);
                $path = Storage::disk('public')->putFileAs('users', $requestFile, $name);

                // FIX 7: Same as profilePictureUpdate — use stored path for Intervention Image
                Image::make(Storage::disk('public')->path($path))
                    ->save(Storage::disk('public')->path($path));

                $profileUpdate->cover_image = $path;
            }

            $profileUpdate->save();
            DB::commit();

            return response()->json(['message' => __('language.cover_image_updated')]);
        } catch (\Exception $e) {
            DB::rollback();

            // FIX 8: Same dead-code issue as profilePictureUpdate — return $e blocked everything.
            activity()
                ->causedBy(auth()->user())
                ->log('Cover image update error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
            ], 500);
        }
    }

    /**
     * Change password.
     */
    public function updatePassword(PasswordChangeRequest $request)
    {
        // Wrong current password
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return response()->json([
                'status'  => false,
                'field'   => 'current_password',
                'message' => __('language.old_password_message'),
            ], 422);
        }

        // New password must differ from current
        if (Hash::check($request->password, Auth::user()->password)) {
            return response()->json([
                'status'  => false,
                'field'   => 'password',
                'message' => __('language.same_password_message'),
            ], 422);
        }

        $user           = User::find(Auth::id());
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'status'  => true,
            'message' => __('language.password_changed_message'),
        ]);
    }

    /**
     * User list.
     */
    public function userList(UserListDataTable $dataTable)
    {
        $roleList = ProtectedRoles::assignableRoles();
        return $dataTable->render('usermanagement::user-management.user-list', compact('roleList'));
    }
    //store user
    public function userStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'full_name' => 'required',
                'email' => 'required|email|unique:users,email',
                'contact_no' => 'required',
                'password' => 'required|min:6',
                'role_id' => ['required', $this->assignableRolesRule()],
                'user_type_id' => 'required',
                'profile_image' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ],
            [
                'full_name.required' => 'The full name field is required.',
                'email.required' => 'The email field is required.',
                'email.email' => 'The email must be a valid email address.',
                'email.unique' => 'The email has already been taken.',
                'contact_no.required' => 'The mobile field is required.',
                'user_type_id.required' => 'The User Type field is required.',
                'password.required' => 'The password field is required.',
                'password.min' => 'The password must be at least 6 characters.',
                'role_id.required' => 'The role field is required.',
                'profile_image.image' => 'The profile image must be an image.',
                'profile_image.mimes' => 'The profile image must be a file of type: jpeg, png, jpg, gif, svg.',
                'profile_image.max' => 'The profile image may not be greater than 2048 kilobytes.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation Error',
                'errors' => $validator->errors(),
            ]);
        }

        $user = new User();
        $user->user_type_id = $request->user_type_id;
        $user->is_active = $request->status;
        $user->full_name = $request->full_name;
        $user->email = $request->email;
        $user->contact = $request->contact_no;

        if ($request->hasFile('profile_image')) {
            $request_file          = $request->file('profile_image');
            $name  = time() . '.' . uploadExtension($request_file);
            if (!file_exists(public_path('storage/users'))) {
                mkdir(public_path('storage/users'), 0777, true);
            }
            $path  = Storage::disk('public')->putFileAs('users', $request_file, $name);
            Image::make($request_file)->save(public_path('storage/' . $path));
            $user->profile_image = $path;
        }
        $user->password = Hash::make($request->password);
        $user->save();
        // Form values are strings; Spatie reads a string as a role *name*, so pass ids as ints
        $user->assignRole(array_map('intval', (array) $request->role_id));

        return response()->json(['status' => 'success', 'message' => 'User Created Successfully']);
    }

    //edit user
    public function userEdit(User $user)
    {
        $user = User::with('userRole')->findOrFail($user->id);
        $roleList = ProtectedRoles::assignableRoles();
        return response()->view('usermanagement::user-management.user-edit', compact('user', 'roleList'));
    }

    public function userUpdate(Request $request)
    {
        DB::beginTransaction();
        try {

            $validator = Validator::make($request->all(), [
                'full_name' => 'required',
                'email' => 'required|email|unique:users,email,' . $request->id,
                'contact_no' => 'required',
                'user_type_id' => 'required',
                'role_id' => ['required', $this->assignableRolesRule()],
                'password' => 'nullable|min:6',
                'profile_image' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ], [
                'role_id.required' => 'The Role field is required.',
                'full_name.required' => 'The full name field is required.',
                'email.required' => 'The email field is required.',
                'email.email' => 'The email must be a valid email address.',
                'email.unique' => 'The email has already been taken.',
                'contact_no.required' => 'The mobile field is required.',
                'user_type_id.required' => 'The User Type field is required.',
                'password.min' => 'The password must be at least 6 characters.',
                'profile_image.image' => 'The profile image must be an image.',
                'profile_image.mimes' => 'The profile image must be a file of type: jpeg, png, jpg, gif, svg.',
                'profile_image.max' => 'The profile image may not be greater than 2048 kilobytes.',


            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation Error',
                    'errors' => $validator->errors(),
                ]);
            }

            $user = User::with(['userRole'])->findOrFail($request->id);
            if (!ProtectedRoles::canManageUser($user)) {
                DB::rollback();
                return response()->json(['status' => 'fail', 'message' => __('language.cannot_manage_super_admin')], 403);
            }

            $user->full_name = $request->full_name;
            $user->user_type_id = $request->user_type_id;
            $user->is_active = $request->status;
            $user->email = $request->email;
            $user->contact = $request->contact_no;

            if ($request->password != null) {
                $user->password = Hash::make($request->password);
            }

            if ($request->hasFile('profile_image')) {

                $destination = public_path('storage/' . $user->profile_image ?? null);

                if ($user->profile_image != null && file_exists($destination)) {
                    unlink($destination);
                }

                $request_file          = $request->file('profile_image');
                $name  = time() . '.' . uploadExtension($request_file);
                //create folder if not exists
                if (!file_exists(public_path('storage/users'))) {
                    mkdir(public_path('storage/users'), 0777, true);
                }
                $path  = Storage::disk('public')->putFileAs('users', $request_file, $name);
                Image::make($request_file)->save(public_path('storage/' . $path));
                $user->profile_image = $path;
            }

            $user->save();

            // Form values are strings; Spatie reads a string as a role *name*, so pass ids as ints
            $user->syncRoles(array_map('intval', (array) $request->role_id));


            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'User Updated Successfully']);
        } catch (\Exception $e) {
            DB::rollback();
            report($e);
            activity()
                ->causedBy(auth()->user()) // The user causing the activity
                ->log('An error occurred: ' . $e->getMessage());
            return response()->json(['status' => 'fail', 'message' => 'Something went wrong!'], 500);
        }
    }

    //delete user
    public function userDelete(Request $request)
    {
        $user = User::with('userRole')->findOrFail($request->id);
        if ($user->id === auth()->id()) {
            return response()->json(['status' => 'fail', 'message' => __('language.cannot_delete_yourself')], 422);
        }
        if (!ProtectedRoles::canManageUser($user)) {
            return response()->json(['status' => 'fail', 'message' => __('language.cannot_manage_super_admin')], 403);
        }
        foreach ($user->userRole as $role) {
            $user->removeRole($role->id);
        }
        $destination = public_path('storage/' . $user->profile_image ?? null);
        if ($user->profile_image != null && file_exists($destination)) {
            unlink($destination);
        }
        $user->delete();
        return response()->json(['status' => 'success', 'message' => 'User Deleted Successfully']);
    }

    /**
     * Rejects role ids the signed-in user may not hand out (e.g. Super Admin).
     */
    private function assignableRolesRule(): \Closure
    {
        return function ($attribute, $value, $fail) {
            $allowed = ProtectedRoles::assignableRoles()->pluck('id')->map(fn ($id) => (string) $id)->all();
            foreach ((array) $value as $roleId) {
                if (!in_array((string) $roleId, $allowed, true)) {
                    $fail(__('language.role_not_assignable'));
                    return;
                }
            }
        };
    }

    //get user by ajax for select2 when search
    public function getUserByAjax(Request $request)
    {
        $data = User::where('full_name', 'LIKE', '%' . $request->input('term', '') . '%')->take(100)->get(['id', 'full_name as text']);
        //append one more data in first position

        $data->prepend(['id' => 0, 'text' => 'All']);
        return ['results' => $data];
    }
}
