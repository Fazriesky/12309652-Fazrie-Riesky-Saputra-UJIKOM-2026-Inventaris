@props([
    'id' => 'modal',
    'title' => 'Modal Title',
    'size' => 'modal-dialog-centered'
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog {{ $size }}">
        <div class="modal-content">
            <div class="modal-body p-0">
                <h5 class="modal-title" id="{{ $id }}Label">{{ $title }}</h5>

                {{ $slot }}
            </div>
        </div>
    </div>
</div>
