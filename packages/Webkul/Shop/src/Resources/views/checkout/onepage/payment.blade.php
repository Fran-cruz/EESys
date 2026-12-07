{!! view_render_event('bagisto.shop.checkout.onepage.payment_methods.before') !!}

<v-payment-methods
    :methods="paymentMethods"
    @payment-method-selected="setSelectedPaymentMethod"
    @proof-changed="transferProofSaved = $event"
    @processing="stepForward"
    @processed="stepProcessed"
>
    <x-shop::shimmer.checkout.onepage.payment-method />
</v-payment-methods>

{!! view_render_event('bagisto.shop.checkout.onepage.payment_methods.after') !!}

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-payment-methods-template"
    >
        <div class="mb-7 max-md:last:!mb-0">
            <template v-if="! methods">
                <!-- Payment Method shimmer Effect -->
                <x-shop::shimmer.checkout.onepage.payment-method />
            </template>
    
            <template v-else>
                {!! view_render_event('bagisto.shop.checkout.onepage.payment_method.accordion.before') !!}

                <!-- Accordion Blade Component -->
                <x-shop::accordion class="overflow-hidden !border-b-0 max-md:rounded-lg max-md:!border-none max-md:!bg-gray-100">
                    <!-- Accordion Blade Component Header -->
                    <x-slot:header class="px-0 py-4 max-md:p-3 max-md:text-sm max-md:font-medium max-sm:p-2">
                        
                        <div class="flex items-center justify-between">
                            <h2 class="text-2xl font-medium max-md:text-base">
                                @lang('shop::app.checkout.onepage.payment.payment-method')
                            </h2>
                        </div>
                    </x-slot>
    
                    <!-- Accordion Blade Component Content -->
                    <x-slot:content class="mt-8 !p-0 max-md:mt-0 max-md:rounded-t-none max-md:border max-md:border-t-0 max-md:!p-4">
                        <div class="flex flex-wrap gap-7 max-md:gap-4 max-sm:gap-2.5">
                            <div 
                                class="relative cursor-pointer max-md:max-w-full max-md:flex-auto"
                                v-for="(payment, index) in methods"
                            >
                                {!! view_render_event('bagisto.shop.checkout.payment-method.before') !!}

                                <input 
                                    type="radio" 
                                    name="payment[method]" 
                                    :value="payment.payment"
                                    :id="payment.method"
                                    class="peer hidden"
                                    @change="store(payment)"
                                >
    
                                <label 
                                    :for="payment.method" 
                                    class="icon-radio-unselect peer-checked:icon-radio-select absolute top-5 cursor-pointer text-2xl text-navyBlue ltr:right-5 rtl:left-5"
                                >
                                </label>

                                <label 
                                    :for="payment.method" 
                                    class="block w-[190px] cursor-pointer rounded-xl border border-zinc-200 p-5 max-md:flex max-md:w-full max-md:gap-5 max-md:rounded-lg max-sm:gap-4 max-sm:px-4 max-sm:py-2.5"
                                >
                                    {!! view_render_event('bagisto.shop.checkout.onepage.payment-method.image.before') !!}

                                    <img
                                        class="max-h-11 max-w-14"
                                        :src="payment.image"
                                        width="55"
                                        height="55"
                                        :alt="payment.method_title"
                                        :title="payment.method_title"
                                    />

                                    {!! view_render_event('bagisto.shop.checkout.onepage.payment-method.image.after') !!}

                                    <div>
                                        {!! view_render_event('bagisto.shop.checkout.onepage.payment-method.title.before') !!}

                                        <p class="mt-1.5 text-sm font-semibold max-md:mt-1 max-sm:mt-0">
                                            @{{ payment.method_title }}
                                        </p>
                                        
                                        {!! view_render_event('bagisto.shop.checkout.onepage.payment-method.title.after') !!}

                                        {!! view_render_event('bagisto.shop.checkout.onepage.payment-method.description.before') !!}

                                        <p class="mt-2.5 text-xs font-medium text-zinc-500 max-md:mt-1 max-sm:mt-0">
                                            @{{ payment.description }}
                                        </p> 

                                        {!! view_render_event('bagisto.shop.checkout.onepage.payment-method.description.after') !!}
    
                                    </div>
                                </label>

                                {!! view_render_event('bagisto.shop.checkout.payment-method.after') !!}

                                <!-- Todo implement the additionalDetails -->
                                {{-- \Webkul\Payment\Payment::getAdditionalDetails($payment['method'] --}}
                            </div>
                        </div>

                        <!-- Tarjeta: cobro aparte -->
                        <div v-if="selected == 'cardoffline'" class="mt-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
                            <p class="font-semibold">El cobro con tarjeta se hace aparte</p>
                            <p class="mt-1">Tu pedido se registra sin cobrarte en línea. Nos comunicaremos contigo (WhatsApp o llamada) para cobrar con tarjeta o enviarte un enlace de pago antes de despachar.</p>
                        </div>

                        <!-- Transferencia: comprobante -->
                        <div v-if="selected == 'moneytransfer'" class="mt-6 rounded-xl border border-zinc-200 p-4 text-sm">
                            @php($bankInfo = core()->getConfigData('sales.payment_methods.moneytransfer.mailing_address'))
                            @if ($bankInfo)
                                <p class="font-semibold">Datos para transferir</p>
                                <p class="mb-3 mt-1 whitespace-pre-line">{{ $bankInfo }}</p>
                            @endif

                            <p class="font-semibold">Adjunta la imagen de tu transferencia</p>

                            <input
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="mt-2 block w-full text-sm"
                                @change="pickProof"
                            >

                            <template v-if="preview">
                                <img :src="preview" alt="Comprobante" class="mt-3 max-h-72 rounded-lg border border-zinc-200 object-contain">

                                <label class="mt-3 flex cursor-pointer items-start gap-2">
                                    <input type="checkbox" v-model="confirmed" class="mt-1">
                                    <span>Estoy seguro de que esta es la imagen correcta de mi transferencia.</span>
                                </label>

                                <button
                                    type="button"
                                    class="mt-3 rounded-lg bg-navyBlue px-5 py-2 font-semibold text-white disabled:opacity-50"
                                    :disabled="! confirmed || uploading"
                                    @click="saveProof"
                                >
                                    @{{ uploading ? 'Guardando...' : 'Guardar comprobante' }}
                                </button>
                            </template>

                            <p v-if="proofError" class="mt-2 text-red-600">@{{ proofError }}</p>

                            <p v-if="saved" class="mt-3 font-semibold text-green-700">
                                ✓ Comprobante guardado. Ya puedes realizar tu pedido.
                            </p>
                        </div>
                    </x-slot>
                </x-shop::accordion>

                {!! view_render_event('bagisto.shop.checkout.onepage.payment_method.accordion.after') !!}
            </template>
        </div>
    </script>

    <script type="module">
        app.component('v-payment-methods', {
            template: '#v-payment-methods-template',

            props: {
                methods: {
                    type: Object,
                    required: true,
                    default: () => null,
                },
            },

            emits: ['payment-method-selected', 'processing', 'processed', 'proof-changed'],

            data() {
                return {
                    selected: null,
                    file: null,
                    preview: null,
                    confirmed: false,
                    uploading: false,
                    saved: false,
                    proofError: null,
                };
            },

            methods: {
                pickProof(event) {
                    const file = event.target.files[0];

                    this.proofError = null;
                    this.confirmed = false;
                    this.setSaved(false);

                    if (! file) {
                        this.file = null;
                        this.preview = null;

                        return;
                    }

                    if (! ['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                        this.proofError = 'Elige una imagen JPG, PNG o WEBP.';
                        event.target.value = '';

                        return;
                    }

                    if (file.size > 5 * 1024 * 1024) {
                        this.proofError = 'La imagen no puede pesar más de 5 MB.';
                        event.target.value = '';

                        return;
                    }

                    this.file = file;
                    this.preview = URL.createObjectURL(file);
                },

                saveProof() {
                    if (! this.file || ! this.confirmed) {
                        return;
                    }

                    const form = new FormData();

                    form.append('proof', this.file);
                    form.append('confirm', '1');

                    this.uploading = true;
                    this.proofError = null;

                    this.$axios.post("{{ route('shop.checkout.transfer_proof.store') }}", form)
                        .then(() => this.setSaved(true))
                        .catch(error => {
                            const errors = error.response?.data?.errors;

                            this.proofError = errors
                                ? Object.values(errors)[0][0]
                                : (error.response?.data?.message || 'No se pudo guardar la imagen. Intenta de nuevo.');
                        })
                        .finally(() => this.uploading = false);
                },

                setSaved(value) {
                    this.saved = value;

                    this.$emit('proof-changed', value);
                },

                store(selectedMethod) {
                    this.selected = selectedMethod.method;

                    if (selectedMethod.method == 'moneytransfer') {
                        this.setSaved(false);

                        this.$axios.get("{{ route('shop.checkout.transfer_proof.show') }}")
                            .then(response => {
                                if (response.data.saved) {
                                    this.preview = response.data.url;
                                    this.confirmed = true;
                                    this.setSaved(true);
                                }
                            })
                            .catch(() => {});
                    }

                    this.$emit('payment-method-selected', selectedMethod.method);

                    this.$emit('processing', 'review');

                    this.$axios.post("{{ route('shop.checkout.onepage.payment_methods.store') }}", {
                            payment: selectedMethod
                        })
                        .then(response => {
                            this.$emit('processed', response.data.cart);

                            // Used in mobile view. 
                            if (window.innerWidth <= 768) {
                                window.scrollTo({
                                    top: document.body.scrollHeight,
                                    behavior: 'smooth'
                                });
                            }
                        })
                        .catch(error => {
                            this.$emit('processing', 'payment');

                            if (error.response.data.redirect_url) {
                                window.location.href = error.response.data.redirect_url;
                            }
                        });
                },
            },
        });
    </script>
@endPushOnce
