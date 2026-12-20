<div class="card w-100">
    @if(isset($title))
        <div class="card-header">
            {{ $title }}
        </div>
    @endif

    <div class="card-body d-flex flex-column">
        {{ $slot }} 
    </div>
</div>