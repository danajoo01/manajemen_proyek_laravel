<!-- Primary Button -->
@if ($type === 'primary')
<button type="{{ $buttonType ?? 'button' }}" class="btn btn-primary">
    @if ($icon)
    <i class="{{ $icon }}"></i>
    @endif
    {{ $slot }}
</button>

<!-- Success Button -->
@elseif ($type === 'success')
<button type="{{ $buttonType ?? 'button' }}" class="btn btn-success">
    @if ($icon)
    <i class="{{ $icon }}"></i>
    @endif
    {{ $slot }}
</button>

<!-- Danger Button -->
@elseif ($type === 'danger')
<button type="{{ $buttonType ?? 'button' }}" class="btn btn-danger" onclick="confirmDelete(event)">
    @if ($icon)
    <i class="{{ $icon }}"></i>
    @endif
    {{ $slot }}
</button>

<!-- Warning Button -->
@elseif ($type === 'warning')
<button type="{{ $buttonType ?? 'button' }}" class="btn btn-warning">
    @if ($icon)
    <i class="{{ $icon }}"></i>
    @endif
    {{ $slot }}
</button>

<!-- Secondary Button -->
@else
<button type="{{ $buttonType ?? 'button' }}" class="btn btn-secondary">
    @if ($icon)
    <i class="{{ $icon }}"></i>
    @endif
    {{ $slot }}
</button>
@endif
