<!-- Phone -->
<x-shop::form.control-group>
    <x-shop::form.control-group.label class="required">
        Teléfono
    </x-shop::form.control-group.label>

    <x-shop::form.control-group.control
        type="tel"
        class="px-6 py-4 max-md:py-3 max-sm:py-2"
        name="phone"
        rules="required|regex:/^(?:\+504)?[0-9]{8}$/"
        :value="old('phone')"
        label="Teléfono"
        placeholder="99999999 o +50499999999"
        aria-label="Teléfono"
        aria-required="true"
    />

    <x-shop::form.control-group.error control-name="phone" />
</x-shop::form.control-group>
