@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')

<style>
    /* =========================================
       LENDAXIS - EDIT CUSTOMER
       Sharp Navy UI
    ========================================= */

    .customer-edit-page {
        --edit-navy: #1e3a8a;
        --edit-navy-dark: #172f70;
        --edit-border: #d7deea;
        --edit-muted: #64748b;
        --edit-surface: #ffffff;
        --edit-background: #f8fafc;

        max-width: 1152px;
        margin: 0 auto;
        padding: 0;
        color: #172033;
    }

    .customer-edit-page,
    .customer-edit-page * {
        box-sizing: border-box;
    }

    .customer-edit-page .edit-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 12px;
        color: var(--edit-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .customer-edit-page .edit-breadcrumbs a {
        color: var(--edit-navy);
        text-decoration: none;
        transition: color .15s ease;
    }

    .customer-edit-page .edit-breadcrumbs a:hover {
        color: var(--edit-navy-dark);
        text-decoration: underline;
    }

    .customer-edit-page .breadcrumb-separator {
        color: #a0aabd;
    }

    .customer-edit-page .edit-heading {
        margin: 0;
        color: #172033;
        font-size: 23px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.45px;
    }

    .customer-edit-page .edit-description {
        margin-top: 5px;
        color: var(--edit-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .customer-edit-page .edit-header {
        margin-bottom: 22px;
    }

    /* Keep form content compact and consistent */
    .customer-edit-page input,
    .customer-edit-page select,
    .customer-edit-page textarea {
        border-radius: 6px;
        border: 1px solid var(--edit-border);
        transition: border-color .15s ease;
    }

    .customer-edit-page input:focus,
    .customer-edit-page select:focus,
    .customer-edit-page textarea:focus {
        border-color: var(--edit-navy) !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .customer-edit-page button,
    .customer-edit-page a {
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }

    /* Dark mode */
    .dark .customer-edit-page {
        --edit-border: #334155;
        --edit-muted: #94a3b8;
        --edit-surface: #111827;
        --edit-background: #0f172a;

        color: #e2e8f0;
    }

    .dark .customer-edit-page .edit-heading {
        color: #f1f5f9;
    }

    .dark .customer-edit-page .edit-breadcrumbs {
        color: #94a3b8;
    }

    .dark .customer-edit-page .edit-breadcrumbs a {
        color: #93c5fd;
    }

    .dark .customer-edit-page .edit-breadcrumbs a:hover {
        color: #bfdbfe;
    }

    .dark .customer-edit-page input,
    .dark .customer-edit-page select,
    .dark .customer-edit-page textarea {
        background-color: #111827;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .customer-edit-page input:focus,
    .dark .customer-edit-page select:focus,
    .dark .customer-edit-page textarea:focus {
        border-color: #60a5fa !important;
    }

    @media (max-width: 640px) {
        .customer-edit-page .edit-heading {
            font-size: 21px;
        }

        .customer-edit-page .edit-header {
            margin-bottom: 18px;
        }
    }
</style>

<div class="customer-edit-page space-y-5">

    <div class="edit-header">
        <div class="edit-breadcrumbs">
            <a href="{{ route('customers.index') }}">Customers</a>

            <span class="breadcrumb-separator">/</span>

            <a href="{{ route('customers.show', $customer) }}">
                {{ $customer->customer_number }}
            </a>

            <span class="breadcrumb-separator">/</span>

            <span>Edit</span>
        </div>

        <h1 class="edit-heading">Edit customer</h1>

        <p class="edit-description">
            Update {{ $customer->full_name }}'s information.
        </p>
    </div>

    @include('customers._form', [
        'formAction' => route('customers.update', $customer),
        'customer' => $customer
    ])

</div>
@endsection