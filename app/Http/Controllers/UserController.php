<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Throwable;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $user = new User();

        return view('users.form', compact('user'));
    }

    public function store(Request $request)
    {
        $this->saveUser($request, new User());

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->saveUser($request, $user);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $avatar = $user->avatar;

        $user->delete();

        if ($avatar) {
            Storage::disk('public')->delete($avatar);
        }

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    private function saveUser(Request $request, User $user): void
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($user),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'password' => [
                $user->exists ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        unset($validated['avatar']);

        // Map the form's full_name field to Laravel's standard name field.
        $validated['name'] = $validated['full_name'];

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $oldAvatar = $user->avatar;
        $newAvatar = null;

        try {
            if ($request->hasFile('avatar')) {
                $newAvatar = $this->prepareAvatar(
                    $request->file('avatar')
                );

                $validated['avatar'] = $newAvatar;
            }

            $user->fill($validated);
            $user->save();
        } catch (Throwable $exception) {
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }

            throw $exception;
        }

        if ($newAvatar && $oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }
    }

    private function prepareAvatar(UploadedFile $file): string
    {
        try {
            $manager = new ImageManager(new Driver());

            $picture = $manager
                ->read($file->getPathname())
                ->cover(300, 300)
                ->toJpeg(85);
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'avatar' => 'Unable to prepare this picture. Try another JPG, PNG, or WEBP image.',
            ]);
        }

        $path = 'avatars/' . Str::uuid() . '.jpg';

        $saved = Storage::disk('public')->put(
            $path,
            (string) $picture
        );

        if (!$saved) {
            throw ValidationException::withMessages([
                'avatar' => 'The picture could not be saved. Please try again.',
            ]);
        }

        return $path;
    }
}