@extends('admin.layouts.app')

@section('content')

<div class="p-4">

    <!-- HEADER -->
    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">Notification Templates</h2>

        <!-- CREATE BUTTON -->
        <button onclick="openCreateModal()"
            class="bg-red-500 text-white px-4 py-2 rounded">
            + Create Template
        </button>
    </div>

    <!-- TABLE -->
    <table class="w-full bg-white rounded shadow">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Trigger</th>
                <th>Platform</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($templates as $item)
            <tr>

                <td>
                    <img src="{{ asset('storage/'.$item->image) }}" width="50">
                </td>

                <td>{{ $item->name }}</td>
                <td>{{ $item->trigger }}</td>
                <td>{{ $item->platform }}</td>

                <td>
                    {{ $item->status }}
                </td>

                <td class="flex gap-2">

                    <!-- EDIT BUTTON -->
                    <button onclick="editData({{ $item }})"
                        class="text-green-500">✏</button>

                    <!-- DELETE -->
                    <form action="{{ route('admin.notification-templates.destroy',$item->id) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500">🗑</button>
                    </form>

                </td>

            </tr>
        @endforeach
        </tbody>
    </table>

</div>

<!-- ========================= -->
<!-- MODAL -->
<!-- ========================= -->

<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">

    <div class="bg-white p-6 w-[500px] rounded-xl shadow-lg">

        <h2 class="text-xl font-semibold mb-4" id="modalTitle">
            Create Notification Template
        </h2>

        <form id="form" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="method">

            <!-- TITLE -->
            <label class="block text-sm font-medium">Title</label>
            <input type="text" name="name" id="name"
                class="w-full border rounded p-2 mb-3"
                placeholder="Enter notification title">

            <!-- MESSAGE -->
            <label class="block text-sm font-medium">Notification Text</label>
            <textarea name="message" id="message"
                class="w-full border rounded p-2 mb-3"
                placeholder="Enter notification message"></textarea>

            <!-- IMAGE -->
            <label class="block text-sm font-medium">Image (Optional)</label>
            <input type="file" name="image" class="mb-3">

            <!-- TRIGGER -->
            <label class="block text-sm font-medium">Trigger</label>
            <select name="trigger" id="trigger"
                class="w-full border rounded p-2 mb-3">
                <option value="">Select trigger</option>
                <option value="order_confirmation">Order Confirmation</option>
                <option value="order_shipped">Order Shipped</option>
                <option value="order_delivered">Order Delivered</option>
                <option value="cart_abandoned">Cart Abandoned</option>
                <option value="wishlist_offer">Wishlist Offer</option>
                <option value="price_drop">Gold Price Drop</option>
                <option value="new_collection">New Jewellery Collection</option>
                <option value="festival_offer">Festival Offer</option>
                <option value="making_charge_discount">Making Charge Discount</option>
                <option value="flash_sale">Flash Sale</option>
            </select>

            <!-- PLATFORM -->
            <label class="block text-sm font-medium">Platform</label>
            <div class="flex gap-4 mb-3">
                <label><input type="radio" name="platform" value="web"> Web</label>
                <label><input type="radio" name="platform" value="app"> App</label>
                <label><input type="radio" name="platform" value="both" checked> Both</label>
            </div>

            <!-- STATUS -->
            <label class="block text-sm font-medium">Status</label>
            <select name="status" id="status"
                class="w-full border rounded p-2 mb-4">
                <option value="active">Active</option>
                <option value="disabled">Disabled</option>
            </select>

            <!-- BUTTONS -->
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()"
                    class="px-4 py-2 border rounded">
                    Cancel
                </button>

                <button type="submit"
                    class="bg-red-500 text-white px-4 py-2 rounded">
                    Save Template
                </button>
            </div>

        </form>

    </div>
</div>
<!-- ========================= -->
<!-- SCRIPT -->
<!-- ========================= -->

<script>

function openCreateModal(){
    document.getElementById('modal').classList.remove('hidden');

    document.getElementById('modalTitle').innerText = "Create";

    document.getElementById('form').action = "{{ route('admin.notification-templates.store') }}";
    document.getElementById('method').value = "";

    document.getElementById('form').reset();
}
function editData(data){

    document.getElementById('modal').classList.remove('hidden');

    document.getElementById('modalTitle').innerText = "Edit Notification Template";

    document.getElementById('form').action = "/admin/notification-templates/" + data.id;
    document.getElementById('method').value = "PUT";

    document.getElementById('name').value = data.name;
    document.getElementById('message').value = data.message;
    document.getElementById('trigger').value = data.trigger;
    document.getElementById('status').value = data.status;

    // platform radio
    document.querySelectorAll('input[name="platform"]').forEach(r => {
        r.checked = (r.value === data.platform);
    });
}

function closeModal(){
    document.getElementById('modal').classList.add('hidden');
}

</script>

@endsection