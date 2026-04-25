@extends('admin.layouts.app')

@section('content')

<div class="p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-weight:600; font-size:20px;">
            Notification Campaign History
        </h4>

        <button onclick="openModal()" 
                style="background:#ff3b3b; color:white; border:none; padding:8px 18px; border-radius:8px; font-size:14px;">
            + Create Notification
        </button>
    </div>

    <!-- CARD -->
    <div style="background:white; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">

        <table class="table mb-0">

            <thead style="background:#f8f9fb; font-size:13px; color:#6c757d;">
                <tr>
                    <th style="padding:14px;">S.NO</th>
                    <th>ICON / TITLE</th>
                    <th>MESSAGE</th>
                    <th>PLATFORM</th>
                    <th>TYPE</th>
                    <th>CUSTOMERS</th>
                    <th>STATUS</th>
                    <th class="text-center">ACTION</th>
                </tr>
            </thead>

            <tbody style="font-size:14px;">

                @foreach($notifications as $index => $n)
                <tr style="border-top:1px solid #f1f1f1;">

                    <td style="padding:16px;">
                        {{ $notifications->firstItem() + $index }}
                    </td>

                    <!-- TITLE -->
                    <td>
                        <div style="display:flex; gap:10px;">

                            <!-- IMAGE -->
                            @if($n->image)
                                <img src="{{ asset('storage/'.$n->image) }}" 
                                     style="width:40px; height:40px; border-radius:6px; object-fit:cover;">
                            @else
                                <div style="width:40px; height:40px; border:2px solid #ccc; border-radius:6px;"></div>
                            @endif

                            <div>
                                <div style="font-weight:600;">
                                    {{ $n->title }}
                                </div>
                                <small style="color:#888;">
                                    {{ optional($n->created_at)->format('d/m/Y, h:i A') }}
                                </small>
                            </div>
                        </div>
                    </td>

                    <!-- MESSAGE -->
                    <td style="color:#555;">
                        {{ $n->message }}
                    </td>

                    <!-- PLATFORM -->
                    <td>{{ ucfirst($n->platform ?? 'app') }}</td>

                    <!-- TYPE -->
                    <td>
                        {{ $n->type == 'send_now' ? 'Send Now' : 'Scheduled' }}
                    </td>

                    <!-- CUSTOMERS -->
                    <td>{{ $n->customers ?? 0 }}</td>

                    <!-- STATUS -->
                    <td>
                        @if($n->status == 'pending')
                            <span style="background:#f1f3f5; padding:5px 12px; border-radius:20px; font-size:12px;">
                                Pending
                            </span>
                        @elseif($n->status == 'sent')
                            <span style="background:#d1f7e5; color:#1abc9c; padding:5px 12px; border-radius:20px; font-size:12px;">
                                Sent
                            </span>
                        @endif
                    </td>

                    <!-- ACTION -->
                    <td class="text-center">
                        <div style="display:flex; gap:8px; justify-content:center;">

                            <!-- SEND -->
                         @if($n->status != 'sent')
    <a href="{{ route('admin.notifications.send',$n->id) }}"
       onclick="return confirm('Send this notification now?')"
       style="background:#e6f7ee; color:#2ecc71; padding:6px 10px; border-radius:50%;">
        ▶
    </a>
@else
    <span style="background:#eee; color:#999; padding:6px 10px; border-radius:50%;">
        ✔
    </span>
@endif

                            <!-- EDIT -->
                            <a href="{{ route('admin.notifications.edit',$n->id) }}"
                               style="background:#e8f0fe; color:#3b82f6; padding:6px 10px; border-radius:50%;">
                                ✎
                            </a>

                            <!-- DELETE -->
                            <form action="{{ route('admin.notifications.destroy',$n->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button style="background:#fdecea; color:#e74c3c; border:none; padding:6px 10px; border-radius:50%;">
                                    🗑
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @endforeach

            </tbody>

        </table>

        <!-- PAGINATION -->
        <div class="p-3">
            {{ $notifications->links() }}
        </div>

    </div>
</div>


<!-- ================= MODAL ================= -->
<div id="notificationModal" 
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(0,0,0,0.6); z-index:999;">

    <div style="width:800px; max-height:90vh; overflow-y:auto;
                margin:40px auto; background:white; border-radius:12px;
                padding:20px;">

        <!-- HEADER -->
        <div style="display:flex; justify-content:space-between;">
            <h5 style="font-weight:600;">Create Notification</h5>
            <span onclick="closeModal()" style="cursor:pointer;">✕</span>
        </div>

        <!-- FORM -->
        <form action="{{ route('admin.notifications.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- PLATFORM -->
            <input type="hidden" name="platform" id="platformInput" value="app">

            <!-- TABS -->
            <div style="display:flex; gap:20px; margin-top:10px; border-bottom:1px solid #eee;">
                <span onclick="setPlatform('app', this)" class="tab active" style="cursor:pointer;">App</span>
                <span onclick="setPlatform('web', this)" class="tab" style="cursor:pointer; color:#999;">Web</span>
            </div>

            <!-- IMAGE -->
            <label for="imageUpload" 
                   style="margin-top:15px; border:2px dashed #ddd; border-radius:10px;
                          text-align:center; padding:25px; color:#888; display:block; cursor:pointer;">
                <div id="previewText">⬆ Click to upload</div>
                <input type="file" id="imageUpload" name="image" hidden onchange="previewImage(event)">
            </label>

            <img id="previewImg" style="display:none; width:100%; margin-top:10px; border-radius:10px;" />

            <!-- INPUTS -->
            <input type="text" name="title" class="form-control mt-3" placeholder="Notification Heading" required>

            <textarea name="message" class="form-control mt-2" placeholder="Notification Body" required></textarea>

            <!-- TYPE -->
            <div style="margin-top:10px;">
                <button type="button" onclick="setType('send_now', this)" class="type-btn active">Send Now</button>
                <button type="button" onclick="setType('scheduled', this)" class="type-btn">Scheduled</button>
            </div>

            <input type="hidden" name="type" id="typeInput" value="send_now">

            <!-- SCHEDULE -->
            <div id="scheduleField" style="display:none;">
                <input type="datetime-local" name="scheduled_at" class="form-control mt-2">
            </div>

            <!-- JEWELLERY -->
            <input type="text" name="jewellery_type" class="form-control mt-2" placeholder="Jewellery Type">
            <input type="text" name="purity" class="form-control mt-2" placeholder="Purity">
            <input type="text" name="weight_range" class="form-control mt-2" placeholder="Weight Range">
            <input type="number" name="price_change" class="form-control mt-2" placeholder="Price Change">

            <!-- BUTTONS -->
            <div style="display:flex; gap:10px; margin-top:15px;">
                <button type="button" onclick="closeModal()" class="btn btn-light w-50">Cancel</button>
                <button type="submit" class="btn btn-primary w-50">Add Campaign</button>
            </div>

        </form>
    </div>
</div>


<style>
.type-btn{
    border:1px solid #ddd;
    padding:6px 14px;
    border-radius:8px;
    background:white;
}
.type-btn.active{
    background:#ff3b3b;
    color:white;
    border:none;
}
</style>

<script>
function openModal(){ document.getElementById('notificationModal').style.display='block'; }
function closeModal(){ document.getElementById('notificationModal').style.display='none'; }

function setType(type,btn){
    document.getElementById('typeInput').value=type;
    document.querySelectorAll('.type-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('scheduleField').style.display =
        (type==='scheduled')?'block':'none';
}

function previewImage(event){
    const file = event.target.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e){
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewImg').style.display = 'block';
            document.getElementById('previewText').style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
}

function setPlatform(value, el){
    document.getElementById('platformInput').value = value;
    document.querySelectorAll('.tab').forEach(t=>{
        t.style.color = '#999';
        t.style.borderBottom = 'none';
    });
    el.style.color = '#2563eb';
    el.style.borderBottom = '2px solid #2563eb';
}
</script>

@endsection