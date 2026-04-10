@props([
    'title' => '',
    'value' => 0,
    'icon' => 'fas fa-chart-bar',
    'bgColor' => 'primary',
    'colSize' => 'col-xl-3 col-md-6'
])

<div class="{{ $colSize }}">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="bg-{{ $bgColor }} bg-gradient rounded-3 p-3">
                        <i class="{{ $icon }} text-white fa-2x"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h6 class="text-muted mb-1">{{ $title }}</h6>
                    <h3 class="mb-0 fw-bold">{{ $value }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
