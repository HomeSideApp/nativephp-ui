@if ($kind === 'chip')
    @if ($icon === null)
        <native:hs-recent-product-chip product-id="{{ $itemId }}" title="{{ $title }}" image-source="{{ $imageSource }}" category-color="{{ $categoryColor }}" :disabled="$disabled" />
    @else
        <native:hs-recent-product-chip product-id="{{ $itemId }}" title="{{ $title }}" icon="{{ $icon }}" image-source="{{ $imageSource }}" category-color="{{ $categoryColor }}" :disabled="$disabled" />
    @endif
@else
    @if ($icon === null)
        <native:hs-product-tile item-id="{{ $itemId }}" title="{{ $title }}" image-source="{{ $imageSource }}" category-color="{{ $categoryColor }}" :disabled="$disabled" />
    @else
        <native:hs-product-tile item-id="{{ $itemId }}" title="{{ $title }}" icon="{{ $icon }}" image-source="{{ $imageSource }}" category-color="{{ $categoryColor }}" :disabled="$disabled" />
    @endif
@endif
