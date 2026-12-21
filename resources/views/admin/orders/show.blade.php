@extends('admin.layouts.app')

@section('content')
    <x-admin.page-breadcrumb title="Commande {{ $order->number }}" :breadcrumbs="['Commandes' => route('admin.orders.index'), $order->number => null]" />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        {{-- Main --}}
        <div class="xl:col-span-2 space-y-6">
            {{-- Order items --}}
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 md:px-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Articles</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-800">
                                <th class="px-5 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400">Produit</th>
                                <th class="px-5 py-3 text-center text-sm font-medium text-gray-500 dark:text-gray-400">Qte</th>
                                <th class="px-5 py-3 text-right text-sm font-medium text-gray-500 dark:text-gray-400">P.U.</th>
                                <th class="px-5 py-3 text-right text-sm font-medium text-gray-500 dark:text-gray-400">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr class="border-b border-gray-100 dark:border-gray-800 last:border-0">
                                    <td class="px-5 py-4">
                                        <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $item->product_name }}</div>
                                        @if ($item->sku)
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $item->sku }}</div>
                                        @endif
                                        @foreach($item->addons as $addon)
                                            <div class="text-xs mt-1 {{ $addon->addon_type === 'personalization' ? 'text-brand-500 dark:text-brand-400 font-medium' : 'text-gray-500 dark:text-gray-400' }}">
                                                {{ $addon->addon_label }} : {{ $addon->addon_value }}
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="px-5 py-4 text-sm text-center text-gray-700 dark:text-gray-300">{{ $item->quantity }}</td>
                                    <td class="px-5 py-4 text-sm text-right text-gray-700 dark:text-gray-300">{{ number_format($item->unit_price, 2, ',', ' ') }} &euro;</td>
                                    <td class="px-5 py-4 text-sm text-right font-medium text-gray-700 dark:text-gray-300">{{ number_format($item->total, 2, ',', ' ') }} &euro;</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t border-gray-200 dark:border-gray-800">
                            <tr>
                                <td colspan="3" class="px-5 py-3 text-sm text-right text-gray-500 dark:text-gray-400">Sous-total</td>
                                <td class="px-5 py-3 text-sm text-right text-gray-700 dark:text-gray-300">{{ number_format($order->subtotal, 2, ',', ' ') }} &euro;</td>
                            </tr>
                            @if ($order->discount_total > 0)
                                <tr>
                                    <td colspan="3" class="px-5 py-2 text-sm text-right text-gray-500 dark:text-gray-400">Remise</td>
                                    <td class="px-5 py-2 text-sm text-right text-error-500">-{{ number_format($order->discount_total, 2, ',', ' ') }} &euro;</td>
                                </tr>
                            @endif
                            @if ($order->shipping_total > 0)
                                <tr>
                                    <td colspan="3" class="px-5 py-2 text-sm text-right text-gray-500 dark:text-gray-400">Livraison</td>
                                    <td class="px-5 py-2 text-sm text-right text-gray-700 dark:text-gray-300">{{ number_format($order->shipping_total, 2, ',', ' ') }} &euro;</td>
                                </tr>
                            @endif
                            <tr class="border-t border-gray-200 dark:border-gray-800">
                                <td colspan="3" class="px-5 py-3 text-sm text-right font-semibold text-gray-800 dark:text-white/90">Total</td>
                                <td class="px-5 py-3 text-sm text-right font-bold text-gray-800 dark:text-white/90">{{ number_format($order->total, 2, ',', ' ') }} &euro;</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Billing / Shipping --}}
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 md:px-6 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Adresses</h3>
                    <a href="{{ route('admin.orders.edit-addresses', $order) }}" class="text-sm text-brand-500 hover:underline flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Modifier
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-6 p-5 sm:grid-cols-2 md:p-6">
                    <div>
                        <h4 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-3">Facturation</h4>
                        <div class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                            <p class="font-medium text-gray-800 dark:text-white/90">{{ $order->billing_first_name }} {{ $order->billing_last_name }}</p>
                            <p>{{ $order->billing_address_1 }}</p>
                            @if ($order->billing_address_2) <p>{{ $order->billing_address_2 }}</p> @endif
                            <p>{{ $order->billing_postcode }} {{ $order->billing_city }}</p>
                            <p>{{ $order->billing_country }}</p>
                            @if ($order->billing_phone) <p>Tel: {{ $order->billing_phone }}</p> @endif
                            <p>{{ $order->billing_email }}</p>
                        </div>
                    </div>

                    @if ($order->shipping_first_name)
                        <div>
                            <h4 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-3">Livraison</h4>
                            <div class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                                <p class="font-medium text-gray-800 dark:text-white/90">{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</p>
                                <p>{{ $order->shipping_address_1 }}</p>
                                @if ($order->shipping_address_2) <p>{{ $order->shipping_address_2 }}</p> @endif
                                <p>{{ $order->shipping_postcode }} {{ $order->shipping_city }}</p>
                                <p>{{ $order->shipping_country }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Status --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Statut</h3>
                <x-admin.badge :status="$order->status" />
                <a href="{{ route('admin.orders.edit', $order) }}" class="mt-4 block text-sm text-brand-500 hover:underline">Modifier le statut</a>

                <form method="POST" action="{{ route('admin.orders.resend-emails', $order) }}" class="mt-3">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 hover:text-brand-500 dark:text-gray-400 flex items-center gap-1.5" onclick="return confirm('Renvoyer les emails de confirmation ?')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Renvoyer les emails
                    </button>
                </form>

                @if($order->tracking_number || $order->shipped_at)
                    <form method="POST" action="{{ route('admin.orders.resend-shipped-email', $order) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-brand-500 dark:text-gray-400 flex items-center gap-1.5" onclick="return confirm('Renvoyer au client l\'email d\'expédition avec le numéro de suivi ?')">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                            </svg>
                            Renvoyer l'email d'expédition
                        </button>
                    </form>
                @endif
            </div>

            {{-- Payment --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Paiement</h3>
                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                    <p><span class="font-medium">Methode :</span> {{ $order->payment_method ?? '—' }}</p>
                    @if ($order->paid_at)
                        <p><span class="font-medium">Paye le :</span> {{ $order->paid_at->format('d/m/Y H:i') }}</p>
                    @endif
                    @if ($order->stripe_payment_intent_id)
                        <p class="break-all"><span class="font-medium">Stripe :</span> {{ $order->stripe_payment_intent_id }}</p>
                    @endif
                </div>
                @if ($order->paid_at)
                    <a href="{{ route('admin.orders.invoice', $order) }}" class="mt-3 inline-flex items-center gap-1.5 text-sm text-brand-500 hover:underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Télécharger la facture
                    </a>
                @endif
            </div>

            {{-- Tracking --}}
            @if ($order->tracking_number)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Suivi</h3>
                    @php
                        $trackingUrl = $order->tracking_url ?? match(strtolower($order->tracking_carrier ?? '')) {
                            'colissimo' => 'https://www.laposte.fr/outils/suivre-vos-envois?code=' . $order->tracking_number,
                            'chronopost' => 'https://www.chronopost.fr/tracking-no-powerful/tracking/searchByRef?liession=on&searchType=ref&shipNumber=' . $order->tracking_number,
                            'mondial relay', 'mondialrelay' => 'https://www.mondialrelay.fr/suivi-de-colis/?NumeroExpedition=' . $order->tracking_number,
                            default => null,
                        };
                    @endphp
                    <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        @if ($order->tracking_carrier) <p><span class="font-medium">Transporteur :</span> {{ $order->tracking_carrier }}</p> @endif
                        <p>
                            <span class="font-medium">N° suivi :</span>
                            @if ($trackingUrl)
                                <a href="{{ $trackingUrl }}" target="_blank" class="text-brand-500 hover:underline">{{ $order->tracking_number }} <svg class="inline w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg></a>
                            @else
                                {{ $order->tracking_number }}
                            @endif
                        </p>
                    </div>
                </div>
            @endif

            {{-- Expédition --}}
            @if (in_array($order->status, ['processing', 'shipped']) && $order->shipping_key !== 'pickup')
                @if ($order->shipping_key === 'colissimo')
                    {{-- Colissimo : saisie manuelle du suivi --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                        <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Expédition Colissimo</h3>

                        @if ($order->tracking_number)
                            <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                <p><span class="font-medium">N° suivi :</span> {{ $order->tracking_number }}</p>
                                <a href="https://www.laposte.fr/outils/suivre-vos-envois?code={{ $order->tracking_number }}" target="_blank" class="inline-flex items-center gap-1 text-brand-500 hover:underline text-sm">
                                    Suivre sur La Poste
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                        @else
                            <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="shipped">
                                <input type="hidden" name="tracking_carrier" value="Colissimo">
                                <div class="mb-3">
                                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Numéro de suivi Colissimo</label>
                                    <input type="text" name="tracking_number" required placeholder="Ex : 6A12345678901"
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm py-2 px-3">
                                </div>
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Marquer expédiée
                                </button>
                            </form>
                        @endif
                    </div>
                @else
                    {{-- Boxtal (Mondial Relay, Chronopost, etc.) --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                        <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Boxtal</h3>

                        @if ($order->boxtal_shipping_order_id)
                            <div class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
                                <p><span class="font-medium">ID expédition :</span> {{ $order->boxtal_shipping_order_id }}</p>

                                @if ($order->boxtal_label_url)
                                    <a href="{{ $order->boxtal_label_url }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        Voir / imprimer l'étiquette
                                    </a>
                                @else
                                    <a href="https://shipping.boxtal.com/fr/fr/centrale-expeditions/mes-commandes" target="_blank" class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Étiquette en préparation — voir sur Boxtal
                                    </a>
                                @endif

                                <form method="POST" action="{{ route('admin.orders.reset-shipment', $order) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-error-500 hover:underline" onclick="return confirm('Dissocier cette expédition Boxtal ? (ne l\'annule pas sur Boxtal)')">
                                        Dissocier l'expédition
                                    </button>
                                </form>
                            </div>
                        @else
                            <form method="POST" action="{{ route('admin.orders.create-shipment', $order) }}">
                                @csrf
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                                    @if ($order->relay_network === 'MONR_NETWORK')
                                        Mondial Relay
                                    @elseif ($order->relay_network === 'CHRP_NETWORK')
                                        Chronopost
                                    @else
                                        {{ $order->shipping_method ?? 'Expédition' }}
                                    @endif
                                    @if ($order->relay_point_code)
                                        <br><span class="text-xs">Relais : {{ $order->relay_point_code }}</span>
                                    @endif
                                </p>

                                @php $pkg = config('shipping.boxtal.default_package'); @endphp
                                <div class="space-y-2 mb-3">
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-xs text-gray-500 dark:text-gray-400">Poids (kg)</label>
                                            <input type="number" name="weight" step="0.01" value="{{ $pkg['weight'] }}" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm py-1.5 px-2" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500 dark:text-gray-400">Longueur (cm)</label>
                                            <input type="number" name="length" value="{{ $pkg['length'] }}" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm py-1.5 px-2" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500 dark:text-gray-400">Largeur (cm)</label>
                                            <input type="number" name="width" value="{{ $pkg['width'] }}" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm py-1.5 px-2" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500 dark:text-gray-400">Hauteur (cm)</label>
                                            <input type="number" name="height" value="{{ $pkg['height'] }}" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm py-1.5 px-2" required>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition-colors" onclick="return confirm('Créer l\'expédition Boxtal pour cette commande ?')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                    Créer l'expédition Boxtal
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            @endif

            {{-- Avoirs --}}
            @if ($order->creditNotes->count())
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Avoirs</h3>
                    <div class="space-y-3">
                        @foreach ($order->creditNotes as $note)
                            <div class="rounded-lg bg-purple-50 dark:bg-purple-500/10 p-3 text-sm">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-medium text-purple-700 dark:text-purple-400">{{ $note->number }}</span>
                                    <span class="font-bold text-purple-700 dark:text-purple-400">{{ number_format($note->amount, 2, ',', ' ') }} &euro;</span>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $note->created_at->format('d/m/Y H:i') }}</p>
                                @if ($note->reason)
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">{{ $note->reason }}</p>
                                @endif
                                @if ($note->stripe_refunded)
                                    <p class="text-xs text-success-600 dark:text-success-400 mt-1">Remboursé via Stripe ({{ $note->stripe_refund_id }})</p>
                                @else
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Remboursement hors Stripe</p>
                                @endif
                                <a href="{{ route('admin.credit-notes.download', $note) }}" class="inline-flex items-center gap-1 text-xs text-brand-500 hover:underline mt-2">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Télécharger le PDF
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Remboursement --}}
            @if (in_array($order->status, ['processing', 'shipped', 'completed']) && $order->paid_at)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Remboursement</h3>
                    <form method="POST" action="{{ route('admin.orders.refund', $order) }}"
                        x-data="{ stripeRefund: {{ $order->stripe_payment_intent_id ? 'true' : 'false' }}, showConfirm: false, confirmed: false }"
                        @submit.prevent="if (confirmed) { $el.submit() } else { showConfirm = true }">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Montant (€)</label>
                                <input type="number" name="amount" step="0.01" min="0.01" max="{{ $order->total }}" value="{{ $order->total }}" required
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm py-2 px-3">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Motif</label>
                                <input type="text" name="reason" placeholder="Retour produit, erreur..."
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm py-2 px-3">
                            </div>
                            @if ($order->stripe_payment_intent_id)
                                <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <input type="checkbox" name="stripe_refund" value="1" checked x-model="stripeRefund"
                                        class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                                    Rembourser via Stripe
                                </label>
                            @endif
                        </div>
                        <button type="submit" class="mt-4 w-full inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-medium text-white transition-colors" style="background-color: #dc2626;" onmouseover="this.style.backgroundColor='#b91c1c'" onmouseout="this.style.backgroundColor='#dc2626'">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                            </svg>
                            Rembourser et créer l'avoir
                        </button>

                        {{-- Modale de confirmation --}}
                        <div x-show="showConfirm" x-cloak class="fixed inset-0 z-50 flex items-center justify-center" style="background-color: rgba(0,0,0,0.5);">
                            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-xl p-6 max-w-md w-full mx-4" @click.outside="showConfirm = false">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center" style="background-color: #fef2f2;">
                                        <svg class="w-5 h-5" style="color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Confirmer le remboursement</h3>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Vous allez créer un avoir pour la commande <strong>{{ $order->number }}</strong>.</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Cette action est <strong>irréversible</strong>.</p>
                                <template x-if="stripeRefund">
                                    <p class="text-sm font-medium mt-2 mb-4" style="color: #dc2626;">Le client sera remboursé via Stripe.</p>
                                </template>
                                <div class="flex gap-3 mt-5">
                                    <button type="button" @click="showConfirm = false" class="flex-1 rounded-lg border border-gray-200 dark:border-gray-700 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                        Annuler
                                    </button>
                                    <button type="button" @click="confirmed = true; showConfirm = false; $nextTick(() => $el.closest('form').submit())" class="flex-1 rounded-lg px-4 py-2.5 text-sm font-medium text-white transition-colors" style="background-color: #dc2626;">
                                        Confirmer le remboursement
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            @endif

            {{-- Gift wrap --}}
            @if ($order->gift_wrap)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Boîte / sac cadeau</h3>
                    <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <p><span class="font-medium">Type :</span> {{ $order->gift_type === 'boite' ? 'Boîte cadeau' : 'Sac cadeau' }}</p>
                        @if ($order->gift_message)
                            <p><span class="font-medium">Message :</span></p>
                            <p class="whitespace-pre-line">{{ $order->gift_message }}</p>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Customer note --}}
            @if ($order->customer_note)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Note client</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $order->customer_note }}</p>
                </div>
            @endif

            {{-- Date --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Date</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>

@endsection
