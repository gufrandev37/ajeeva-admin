@extends('admin.layouts.app')

@section('title','Coupons')

@section('content')

<div class="p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Coupons</h4>

        <a href="{{ route('admin.coupons.create') }}"
           class="btn btn-success px-4">
            + Add New Coupon
        </a>
    </div>

    {{-- TABLE CARD --}}
    <div class="card shadow-sm border-0 rounded-3">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    {{-- HEADER --}}
                    <thead class="table-light">
                        <tr class="text-muted small text-uppercase">
                            <th>Sr No.</th>
                            <th>Code</th>
                            <th>Discount</th>
                            <th>Min Order</th>
                            <th>Max Discount</th>
                            <th>Start Date</th>
                            <th>Expiry Date</th>
                            <th>Visibility</th>
                            <th>Platform</th>
                            <th>First Purchase</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    {{-- BODY --}}
                    <tbody>

                        @forelse($coupons as $coupon)
                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $coupon->code }}</strong>
                            </td>

                            {{-- DISCOUNT --}}
                            <td>
                                @if($coupon->discount_type == 'percentage')
                                    {{ $coupon->discount_value }}%
                                @else
                                    ₹{{ $coupon->discount_value }}
                                @endif
                            </td>

                            {{-- MIN ORDER --}}
                            <td>₹{{ $coupon->min_order_value }}</td>

                            {{-- MAX --}}
                            <td>
                                {{ $coupon->max_discount 
                                    ? '₹'.$coupon->max_discount 
                                    : 'No Limit' }}
                            </td>

                            {{-- DATES --}}
                            <td>{{ \Carbon\Carbon::parse($coupon->start_date)->format('m/d/Y, h:i A') }}</td>
                            <td>{{ \Carbon\Carbon::parse($coupon->expiry_date)->format('m/d/Y, h:i A') }}</td>

                            {{-- VISIBILITY --}}
                            <td class="text-uppercase">{{ $coupon->visibility }}</td>

                            {{-- PLATFORM --}}
                            <td class="text-uppercase">{{ $coupon->platform }}</td>

                            {{-- FIRST PURCHASE --}}
                            <td>
                                {{ $coupon->first_purchase_only ? 'Yes' : 'No' }}
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="badge bg-{{ $coupon->is_active ? 'success':'secondary' }}">
                                    {{ $coupon->is_active ? 'Active':'Inactive' }}
                                </span>
                            </td>

                            {{-- ACTION --}}
                            <td class="text-center">

                                <a href="{{ route('admin.coupons.edit',$coupon->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.coupons.destroy',$coupon->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this coupon?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>

                            </td>

                        </tr>

                        @empty
                        <tr>
                            <td colspan="12" class="text-center py-4 text-muted">
                                No Coupons Found
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

        </div>

        {{-- PAGINATION --}}
        <div class="card-footer d-flex justify-content-end">
            {{ $coupons->links() }}
        </div>

    </div>

</div>

@endsection