@extends('admin.layouts.app')

@section('title', isset($coupon) ? 'Edit Coupon' : 'Add Coupon')

@section('content')

<div class="p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">
            {{ isset($coupon) ? 'Edit Coupon' : 'Add Coupon' }}
        </h4>

        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <form action="{{ isset($coupon) ? route('admin.coupons.update',$coupon->id) : route('admin.coupons.store') }}" method="POST">
                @csrf
                @if(isset($coupon))
                    @method('PUT')
                @endif

                <div class="row">

                    {{-- TITLE --}}
                    <div class="col-md-6 mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $coupon->title ?? '') }}">
                    </div>

                    {{-- CODE --}}
                    <div class="col-md-6 mb-3">
                        <label>Code</label>
                        <input type="text" name="code" class="form-control"
                               value="{{ old('code', $coupon->code ?? '') }}">
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control">{{ old('description', $coupon->description ?? '') }}</textarea>
                    </div>

                    {{-- DISCOUNT TYPE --}}
                    <div class="col-md-4 mb-3">
                        <label>Discount Type</label>
                        <select name="discount_type" class="form-control">
                            <option value="percentage"
                                {{ old('discount_type', $coupon->discount_type ?? '') == 'percentage' ? 'selected' : '' }}>
                                Percentage
                            </option>
                            <option value="fixed"
                                {{ old('discount_type', $coupon->discount_type ?? '') == 'fixed' ? 'selected' : '' }}>
                                Fixed
                            </option>
                        </select>
                    </div>

                    {{-- DISCOUNT VALUE --}}
                    <div class="col-md-4 mb-3">
                        <label>Discount Value</label>
                        <input type="number" step="0.1" name="discount_value" class="form-control"
                               value="{{ old('discount_value', $coupon->discount_value ?? '') }}">
                    </div>

                    {{-- MAX DISCOUNT --}}
                    <div class="col-md-4 mb-3">
                        <label>Max Discount</label>
                        <input type="number" step="0.1" name="max_discount" class="form-control"
                               value="{{ old('max_discount', $coupon->max_discount ?? '') }}">
                    </div>

                    {{-- MIN ORDER --}}
                    <div class="col-md-4 mb-3">
                        <label>Min Order Value</label>
                        <input type="number" step="0.1" name="min_order_value" class="form-control"
                               value="{{ old('min_order_value', $coupon->min_order_value ?? 0) }}">
                    </div>

                    {{-- APPLICABLE --}}
                    <div class="col-md-4 mb-3">
                        <label>Applicable On</label>
                        <select name="applicable_on" class="form-control">
                            @foreach(['all','gold','silver','diamond','making_charges'] as $type)
                                <option value="{{ $type }}"
                                    {{ old('applicable_on', $coupon->applicable_on ?? '') == $type ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_',' ',$type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PLATFORM --}}
                    <div class="col-md-4 mb-3">
                        <label>Platform</label>
                        <select name="platform" class="form-control">
                            @foreach(['web','app','both'] as $p)
                                <option value="{{ $p }}"
                                    {{ old('platform', $coupon->platform ?? 'both') == $p ? 'selected' : '' }}>
                                    {{ ucfirst($p) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- USAGE --}}
                    <div class="col-md-4 mb-3">
                        <label>Total Usage Limit</label>
                        <input type="number" name="total_usage_limit" class="form-control"
                               value="{{ old('total_usage_limit', $coupon->total_usage_limit ?? '') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Usage Per User</label>
                        <input type="number" name="usage_per_user" class="form-control"
                               value="{{ old('usage_per_user', $coupon->usage_per_user ?? '') }}">
                    </div>

                    {{-- VISIBILITY --}}
                    <div class="col-md-4 mb-3">
                        <label>Visibility</label>
                        <select name="visibility" class="form-control">
                            <option value="public"
                                {{ old('visibility', $coupon->visibility ?? '') == 'public' ? 'selected' : '' }}>
                                Public
                            </option>
                            <option value="private"
                                {{ old('visibility', $coupon->visibility ?? '') == 'private' ? 'selected' : '' }}>
                                Private
                            </option>
                        </select>
                    </div>

                    {{-- FIRST PURCHASE --}}
                    <div class="col-md-4 mb-3">
                        <label>First Purchase Only</label>
                        <select name="first_purchase_only" class="form-control">
                            <option value="0"
                                {{ old('first_purchase_only', $coupon->first_purchase_only ?? 0) == 0 ? 'selected' : '' }}>
                                No
                            </option>
                            <option value="1"
                                {{ old('first_purchase_only', $coupon->first_purchase_only ?? 0) == 1 ? 'selected' : '' }}>
                                Yes
                            </option>
                        </select>
                    </div>

                    {{-- DATE --}}
                    <div class="col-md-4 mb-3">
                        <label>Start Date</label>
                        <input type="datetime-local" name="start_date" class="form-control"
                        value="{{ old('start_date', isset($coupon) ? \Carbon\Carbon::parse($coupon->start_date)->format('Y-m-d\TH:i') : '') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Expiry Date</label>
                        <input type="datetime-local" name="expiry_date" class="form-control"
                        value="{{ old('expiry_date', isset($coupon) ? \Carbon\Carbon::parse($coupon->expiry_date)->format('Y-m-d\TH:i') : '') }}">
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-4 mb-3">
                        <label>Status</label>
                <select name="is_active" class="form-control">
    <option value="1"
        {{ old('is_active', $coupon->is_active ?? 1) == 1 ? 'selected' : '' }}>
        Active
    </option>
    <option value="0"
        {{ old('is_active', $coupon->is_active ?? 1) == 0 ? 'selected' : '' }}>
        Inactive
    </option>
</select>
                    </div>

                </div>

                <button class="btn btn-success mt-3">
                    {{ isset($coupon) ? 'Update Coupon' : 'Save Coupon' }}
                </button>

            </form>

        </div>
    </div>

</div>

@endsection