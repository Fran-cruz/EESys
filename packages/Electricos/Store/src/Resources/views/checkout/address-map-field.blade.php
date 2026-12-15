<div class="mb-4" data-checkout-map
    ::data-address-id="address.id"
    ::data-lat="address.additional && address.additional.latitude"
    ::data-lng="address.additional && address.additional.longitude">
    <label class="mb-1.5 block text-sm font-medium text-zinc-500">Ubicación de entrega en el mapa (opcional)</label>

    <div style="display: flex; gap: 8px; margin-bottom: 8px;">
        <input type="text" data-map-query placeholder="Buscar dirección o lugar (ej. Colonia Sitraterco, La Ceiba)" style="flex: 1; min-width: 0; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 12px;">
        <button type="button" data-map-search style="border: 1px solid #0f4c81; background: #0f4c81; color: #fff; border-radius: 8px; padding: 8px 14px; font-weight: 600;">Buscar</button>
    </div>

    <div data-map-canvas style="height: 240px; width: 100%; border-radius: 8px; border: 1px solid #e2e8f0; z-index: 0;"></div>

    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px;">
        <button type="button" data-map-locate style="border: 1px solid #0f4c81; color: #0f4c81; border-radius: 8px; padding: 8px 14px; font-weight: 600; background: #fff;">Usar mi ubicación</button>
        <button type="button" data-map-clear style="border: 1px solid #94a3b8; color: #475569; border-radius: 8px; padding: 8px 14px; background: #fff;">Quitar ubicación</button>
    </div>

    <p data-map-hint style="margin-top: 6px; font-size: 12px; color: #64748b;">Toca el mapa para colocar el punto o usa tu ubicación. Puedes continuar sin ubicación.</p>
</div>
