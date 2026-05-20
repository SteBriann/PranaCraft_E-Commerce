<div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
    <section class="flex items-center font-poppins dark:bg-gray-800">
    <div class="justify-center flex-1 max-w-6xl px-4 py-4 mx-auto bg-white border rounded-md dark:border-gray-900 dark:bg-gray-900 md:py-10 md:px-10">
        <div>
            <h1 class="px-4 mb-8 text-2xl font-semibold tracking-wide text-gray-700 dark:text-gray-300">
                Thank you. Your order has been received.
            </h1>

            {{-- Alamat --}}
            <div class="flex border-b border-gray-200 dark:border-gray-700 px-4 mb-8 pb-6">
                <div class="flex flex-col space-y-2">
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-400">
                        {{ $order->address->first_name }} {{ $order->address->last_name }}
                    </p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $order->address->street_address }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ $order->address->city }}, {{ $order->address->state }}, {{ $order->address->zip_code }}
                    </p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $order->address->phone }}</p>
                </div>
            </div>

            {{-- Info Order --}}
            <div class="flex flex-wrap items-center pb-4 mb-10 border-b border-gray-200 dark:border-gray-700">
                <div class="w-full px-4 mb-4 md:w-1/4">
                    <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">Order Number:</p>
                    <p class="text-base font-semibold text-gray-800 dark:text-gray-400">{{ $order->id }}</p>
                </div>
                <div class="w-full px-4 mb-4 md:w-1/4">
                    <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">Date:</p>
                    <p class="text-base font-semibold text-gray-800 dark:text-gray-400">
                        {{ $order->created_at->format('d-m-Y') }}
                    </p>
                </div>
                <div class="w-full px-4 mb-4 md:w-1/4">
                    <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">Total:</p>
                    <p class="text-base font-semibold text-blue-600">
                        {{ Number::currency($order->grand_total, 'IDR') }}
                    </p>
                </div>
                <div class="w-full px-4 mb-4 md:w-1/4">
                    <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">Payment Status:</p>
                    <span class="px-2 py-1 text-sm font-semibold rounded-full
                        {{ $order->payment_status == 'paid'
                            ? 'bg-green-100 text-green-700'
                            : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>

            {{-- Order Details --}}
            <div class="px-4 mb-10">
                <div class="flex flex-col md:flex-row md:space-x-8 space-y-6 md:space-y-0">

                    {{-- Kiri: Rincian Biaya --}}
                    <div class="flex flex-col w-full space-y-4">
                        <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-400">Order details</h2>
                        <div class="flex flex-col space-y-3 pb-4 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex justify-between">
                                <p class="text-base text-gray-800 dark:text-gray-400">Subtotal</p>
                                <p class="text-base text-gray-600 dark:text-gray-400">
                                    {{ Number::currency($order->grand_total - $order->shipping_amount, 'IDR') }}
                                </p>
                            </div>
                            <div class="flex justify-between">
                                <p class="text-base text-gray-800 dark:text-gray-400">Shipping Cost</p>
                                <p class="text-base text-gray-600 dark:text-gray-400">
                                    {{ Number::currency($order->shipping_amount, 'IDR') }}
                                </p>
                            </div>
                        </div>
                        <div class="flex justify-between">
                            <p class="text-base font-semibold text-gray-800 dark:text-gray-400">Grand Total</p>
                            <p class="text-base font-semibold text-blue-600">
                                {{ Number::currency($order->grand_total, 'IDR') }}
                            </p>
                        </div>
                    </div>

                    {{-- Kanan: Info Pengiriman --}}
                    <div class="flex flex-col w-full px-2 md:px-8 space-y-4">
                        <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-400">Shipping</h2>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="currentColor" class="text-blue-600" viewBox="0 0 16 16">
                                    <path d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5v-7z"/>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-400">
                                        {{ $order->shipping_method }}
                                    </p>
                                </div>
                            </div>
                            <p class="font-semibold text-gray-800 dark:text-gray-400">
                                {{ Number::currency($order->shipping_amount, 'IDR') }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex items-center gap-4 px-4 mt-6">
                <a href="/products"
                    class="w-full text-center px-4 py-2 text-blue-500 border border-blue-500 rounded-md md:w-auto hover:text-white hover:bg-blue-600">
                    Go back shopping
                </a>
                <a href="/my-orders"
                    class="w-full text-center px-4 py-2 bg-blue-500 rounded-md text-white md:w-auto hover:bg-blue-600">
                    View My Orders
                </a>
            </div>
        </div>
    </div>
    </section>
</div>