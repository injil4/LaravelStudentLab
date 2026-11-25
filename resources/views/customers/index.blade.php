@extends('layouts.pos')

@section('title', 'Customer Records')

@section('content')
    <style>
        .customer-row-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .customer-row-actions form {
            margin: 0;
        }

        .customer-row-actions .button,
        .customer-row-actions button {
            min-height: 40px;
            padding: 10px 16px;
            font-size: 14px;
        }

        .customer-row-actions .delete-button {
            background: #be123c;
            color: white;
            box-shadow: none;
        }

        .customer-row-actions .delete-button:hover {
            background: #9f1239;
        }
    </style>

    <div class="page-header">
        <h1>Customer Records</h1>

        <a class="button" href="{{ route('customers.create') }}">
            Create Customer
        </a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->full_name }}</td>
                        <td>{{ $customer->email }}</td>

                        <td>
                            <div class="customer-row-actions">
                                <a
                                    class="button secondary"
                                    href="{{ route('customers.edit', $customer) }}"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('customers.destroy', $customer) }}"
                                    onsubmit="return confirm('Delete this customer?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="delete-button"
                                        aria-label="Delete customer {{ $customer->full_name }}"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            No customers yet. Create your first customer.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection