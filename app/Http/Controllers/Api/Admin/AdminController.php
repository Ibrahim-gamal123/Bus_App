<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Http\Resources\AdminResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AdminController extends Controller
{
    use ApiResponseTrait;

    // ✅ استرجاع جميع الإداريين (محمي)
    public function index()
    {
        $admins = AdminResource::collection(Admin::all());
        return $this->successResponse($admins, 'Admins retrieved successfully.');
    }

    // ✅ استرجاع بيانات إداري معين (محمي)
    public function show($id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return $this->errorResponse('Admin not found', 404);
        }
        return $this->successResponse(new AdminResource($admin), 'Admin retrieved successfully.');
    }

    // ✅ إنشاء إداري جديد (يُسمح به فقط بدون تسجيل دخول)
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'password' => 'required|string|min:8',
            'phone_number' => 'nullable|string|max:15',
            'admin_image' => 'nullable|string|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422);
        }

        $data = $request->all();
        $data['password'] = Hash::make($data['password']);

        $admin = Admin::create($data);
        $token = JWTAuth::fromUser($admin);

        return $this->successResponse([
            'admin' => new AdminResource($admin),
            'token' => $token
        ], 'Admin created successfully.', 201);
    }

    // ✅ تحديث بيانات الإداري (محمي)
    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'password' => 'nullable|string|min:8',
            'phone_number' => 'nullable|string|max:15',
            'admin_image' => 'nullable|string|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422);
        }

        $admin = Admin::findOrFail($id);

        // التأكد أن المستخدم الحالي هو نفسه الذي يقوم بالتحديث
        if (auth()->id() !== $admin->id) {
            return $this->errorResponse('Unauthorized access', 403);
        }

        $validated = $validator->validated();
        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $admin->update($validated);
        return $this->successResponse(new AdminResource($admin), 'Admin updated successfully.');
    }

    // ✅ حذف الإداري (محمي)
    public function destroy($id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return $this->errorResponse('Admin not found', 404);
        }

        // التأكد أن المستخدم الحالي هو نفسه الذي يقوم بالحذف
        if (auth()->id() !== $admin->id) {
            return $this->errorResponse('Unauthorized access', 403);
        }

        $admin->delete();
        return $this->successResponse(null, 'Admin deleted successfully.', 200);
    }

    
}
