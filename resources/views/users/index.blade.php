@extends('layouts.pos')

@section('title', 'User Accounts')

@section('content')
    <style>
        .user-avatar {
            display: block;
            width: 56px;
            height: 56px;
            min-width: 56px;
            object-fit: cover;
            border: 2px solid #f9a8d4;
            border-radius: 50%;
            background: #fff0f6;
        }

        .user-row-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .user-row-actions form {
            margin: 0;
        }

        .user-row-actions .button,
        .user-row-actions button {
            min-height: 40px;
            padding: 10px 16px;
            font-size: 14px;
        }

        .user-row-actions .delete-button {
            background: #be123c;
            color: white;
            box-shadow: none;
        }

        .user-row-actions .delete-button:hover {
            background: #9f1239;
        }
    </style>

    <div class="page-header">
        <h1>User Accounts</h1>

        <a class="button" href="{{ route('users.create') }}">
            Create User
        </a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Picture</th>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            @if ($user->avatar)
                                <img
                                    class="user-avatar"
                                    src="{{ asset('storage/' . $user->avatar) }}"
                                    alt="Profile picture of {{ $user->full_name ?? $user->name }}"
                                    width="56"
                                    height="56"
                                >
                            @else
                                <svg
                                    class="user-avatar"
                                    viewBox="0 0 64 64"
                                    role="img"
                                    aria-label="No profile picture uploaded"
                                >
                                    <rect
                                        width="64"
                                        height="64"
                                        fill="#fff0f6"
                                    />

                                    <circle
                                        cx="32"
                                        cy="23"
                                        r="12"
                                        fill="#f9a8d4"
                                    />

                                    <path
                                        d="M12 58c0-13 8-21 20-21s20 8 20 21"
                                        fill="#f9a8d4"
                                    />
                                </svg>
                            @endif
                        </td>

                        <td>{{ $user->id }}</td>

                        <td>
                            {{ $user->username ?? 'Not set' }}
                        </td>

                        <td>
                            {{ $user->full_name ?? $user->name }}
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <div class="user-row-actions">
                                <a
                                    class="button secondary"
                                    href="{{ route('users.edit', $user) }}"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('users.destroy', $user) }}"
                                    onsubmit="return confirm('Delete this user account?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="delete-button"
                                        aria-label="Delete user {{ $user->username ?? $user->name }}"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            No users yet. Create your first user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection