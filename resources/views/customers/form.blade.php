@extends('layouts.pos')

@section('title', $customer->exists ? 'Edit Customer' : 'Create Customer')

@section('content')
    <style>
        .customer-form .floating-field {
            position: relative;
            margin-bottom: 24px;
        }

        .customer-form .floating-field input {
            width: 100%;
            height: 62px;
            padding: 25px 16px 9px;
            border: 1px solid #f9a8d4;
            border-radius: 12px;
            background: #fffafd;
            color: #702544;
            font-family: inherit;
            font-size: 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .customer-form .floating-field label {
            position: absolute;
            top: 20px;
            left: 16px;
            margin: 0;
            color: #9d526f;
            font-size: 15px;
            font-weight: 500;
            line-height: 1.2;
            cursor: text;
            transition: top 0.2s, font-size 0.2s, color 0.2s;
        }

        /* Move the label up when focused or filled */
        .customer-form .floating-field input:focus + label,
        .customer-form .floating-field input:not(:placeholder-shown) + label {
            top: 8px;
            color: #be185d;
            font-size: 11px;
            font-weight: 700;
        }

        .customer-form .floating-field input:focus {
            outline: none;
            border-color: #db2777;
            background: white;
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.12);
        }

        .customer-form .floating-field input[aria-invalid="true"] {
            border-color: #be123c;
        }

        .customer-form .floating-field .error {
            margin-top: 8px;
            color: #be123c;
            font-size: 13px;
        }

        @media (prefers-reduced-motion: reduce) {
            .customer-form .floating-field input,
            .customer-form .floating-field label {
                transition: none;
            }
        }
    </style>

    <div class="page-header">
        <h1>
            {{ $customer->exists ? 'Edit Customer' : 'Create Customer' }}
        </h1>
    </div>

    <form
        class="customer-form"
        method="POST"
        action="{{ $customer->exists
            ? route('customers.update', $customer)
            : route('customers.store') }}"
        novalidate
    >
        @csrf

        @if ($customer->exists)
            @method('PUT')
        @endif

        <div class="floating-field">
            <input
                type="text"
                id="full_name"
                name="full_name"
                value="{{ old('full_name', $customer->full_name) }}"
                placeholder=" "
                maxlength="255"
                autocomplete="name"
                required
                @error('full_name')
                    aria-invalid="true"
                    aria-describedby="full_name_error"
                @enderror
            >

            <label for="full_name">Full Name</label>

            @error('full_name')
                <p class="error" id="full_name_error">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="floating-field">
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $customer->email) }}"
                placeholder=" "
                maxlength="255"
                autocomplete="email"
                required
                @error('email')
                    aria-invalid="true"
                    aria-describedby="email_error"
                @enderror
            >

            <label for="email">Email Address</label>

            @error('email')
                <p class="error" id="email_error">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="actions">
            <button type="submit">
                {{ $customer->exists ? 'Save Changes' : 'Create Customer' }}
            </button>

            <a
                class="button secondary"
                href="{{ route('customers.index') }}"
            >
                Cancel
            </a>
        </div>
    </form>
@endsection