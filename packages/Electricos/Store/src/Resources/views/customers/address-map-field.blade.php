@php
    $point = isset($address) ? ($address->additional ?? []) : [];
    $lat = is_numeric($point['latitude'] ?? null) ? (float) $point['latitude'] : '';
    $lng = is_numeric($point['longitude'] ?? null) ? (float) $point['longitude'] : '';
@endphp

<div class="mb-4" data-address-map data-lat="{{ $lat }}" data-lng="{{ $lng }}">
    <label class="mb-1.5 block text-sm font-medium text-zinc-500">Ubicación de entrega en el mapa (opcional)</label>

    <input type="hidden" name="latitude" value="{{ $lat }}" data-map-lat>
    <input type="hidden" name="longitude" value="{{ $lng }}" data-map-lng>

    <div data-map-canvas style="height: 260px; width: 100%; border-radius: 8px; border: 1px solid #e2e8f0; z-index: 0;"></div>

    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px;">
        <button type="button" data-map-locate style="border: 1px solid #0f4c81; color: #0f4c81; border-radius: 8px; padding: 8px 14px; font-weight: 600; background: #fff;">Usar mi ubicación</button>
        <button type="button" data-map-clear style="border: 1px solid #94a3b8; color: #475569; border-radius: 8px; padding: 8px 14px; background: #fff;">Quitar ubicación</button>
    </div>

    <p data-map-hint style="margin-top: 6px; font-size: 12px; color: #64748b;">Toca el mapa para colocar el punto o usa tu ubicación. Puedes guardar la dirección sin ubicación.</p>
</div>
