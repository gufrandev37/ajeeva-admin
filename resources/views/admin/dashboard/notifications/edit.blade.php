@extends('admin.layouts.app')

@section('content')

<div style="padding:20px;">

    <div style="width:800px; max-height:90vh; overflow-y:auto;
                margin:0 auto; background:white; border-radius:12px;
                padding:20px;">

        <!-- HEADER -->
        <div style="display:flex; justify-content:space-between;">
            <h5 style="font-weight:600;">Edit Notification</h5>
            <a href="{{ route('admin.notifications.index') }}" style="text-decoration:none;">✕</a>
        </div>

        <!-- FORM -->
        <form action="{{ route('admin.notifications.update', $notification->id) }}" 
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- PLATFORM -->
            <input type="hidden" name="platform" id="platformInput" value="{{ $notification->platform ?? 'app' }}">

            <!-- TABS -->
            <div style="display:flex; gap:20px; margin-top:10px; border-bottom:1px solid #eee;">
                <span onclick="setPlatform('app', this)" 
                      class="tab {{ $notification->platform == 'app' ? 'active' : '' }}"
                      style="cursor:pointer;">
                    App
                </span>

                <span onclick="setPlatform('web', this)" 
                      class="tab {{ $notification->platform == 'web' ? 'active' : '' }}"
                      style="cursor:pointer;">
                    Web
                </span>
            </div>

            <!-- IMAGE -->
            <label for="imageUpload" 
                   style="margin-top:15px; border:2px dashed #ddd; border-radius:10px;
                          text-align:center; padding:25px; color:#888; display:block; cursor:pointer;">

                <div id="previewText">
                    {{ $notification->image ? 'Change Image' : '⬆ Click to upload' }}
                </div>

                <input type="file" id="imageUpload" name="image" hidden onchange="previewImage(event)">
            </label>

            @if($notification->image)
                <img src="{{ asset('storage/'.$notification->image) }}" 
                     id="previewImg"
                     style="width:100%; margin-top:10px; border-radius:10px;">
            @else
                <img id="previewImg" style="display:none; width:100%; margin-top:10px; border-radius:10px;">
            @endif

            <!-- INPUTS -->
            <input type="text" name="title" class="form-control mt-3" 
                   value="{{ $notification->title }}" placeholder="Notification Heading">

            <textarea name="message" class="form-control mt-2"
                      placeholder="Notification Body">{{ $notification->message }}</textarea>

            <!-- TYPE -->
            <div style="margin-top:10px;">
                <button type="button" onclick="setType('send_now', this)" 
                        class="type-btn {{ $notification->type == 'send_now' ? 'active' : '' }}">
                    Send Now
                </button>

                <button type="button" onclick="setType('scheduled', this)" 
                        class="type-btn {{ $notification->type == 'scheduled' ? 'active' : '' }}">
                    Scheduled
                </button>
            </div>

            <input type="hidden" name="type" id="typeInput" value="{{ $notification->type }}">

            <!-- SCHEDULE -->
            <div id="scheduleField" 
                 style="{{ $notification->type == 'scheduled' ? '' : 'display:none;' }}">
                <input type="datetime-local" name="scheduled_at" 
                       value="{{ $notification->scheduled_at }}"
                       class="form-control mt-2">
            </div>

            <!-- JEWELLERY -->
            <input type="text" name="jewellery_type" class="form-control mt-2"
                   value="{{ $notification->jewellery_type }}" placeholder="Jewellery Type">

            <input type="text" name="purity" class="form-control mt-2"
                   value="{{ $notification->purity }}" placeholder="Purity">

            <input type="text" name="weight_range" class="form-control mt-2"
                   value="{{ $notification->weight_range }}" placeholder="Weight Range">

            <input type="number" name="price_change" class="form-control mt-2"
                   value="{{ $notification->price_change }}" placeholder="Price Change">

            <!-- BUTTONS -->
            <div style="display:flex; gap:10px; margin-top:15px;">
                <a href="{{ route('admin.notifications.index') }}" 
                   class="btn btn-light w-50">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary w-50">
                    Update Campaign
                </button>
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
function setType(type,btn){
    document.getElementById('typeInput').value=type;

    document.querySelectorAll('.type-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');

    document.getElementById('scheduleField').style.display =
        (type==='scheduled')?'block':'none';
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

function previewImage(event){
    const file = event.target.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e){
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewImg').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>

@endsection