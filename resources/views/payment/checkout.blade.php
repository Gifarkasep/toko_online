<div
    x-data="{ open: {{ empty($name) ? 'true' : 'false' }} }"
    class="flex min-h-screen flex-col bg-white font-poppins"
>
    <livewire:components.page-title-nav
        :title="'Pemesanan'"
        wire:key="{{ str()->random(50) }}"
        :hasBack="true"
        :hasFilter="false"
    ></livewire:components.page-title-nav>

    <div class="container mb-8 space-y-10">
        {{-- Info pemesan --}}
        <div class="space-y-2 text-black-100">
            <div class="flex items-center justify-between rounded-full border border-black-30 px-5 py-3">
                <span>Kamu di meja</span>
                <span class="text-lg font-semibold">{{ $tableNumber }}</span>
            </div>
            <div class="flex items-center justify-between rounded-full border border-black-30 px-5 py-3">
                <span>Nama Pemesan</span>
                <span class="flex items-center gap-2 text-lg font-semibold">
                    {{ $name ?? "" }}
                    <button
                        x-on:click="open = true"
                        class="aspect-square rounded-full bg-black-30 p-2 transition-all hover:bg-black-40"
                    >
                        <img src="{{ asset('assets/icons/pencil-icon.svg') }}" alt="Edit name" />
                    </button>
                </span>
            </div>
        </div>

        {{-- Daftar pesanan --}}
        <div>
            <h2 class="mb-4 text-lg font-medium text-black-100">Makanan yang dipesan</h2>
            <livewire:components.menu-item-list
                :withCheckbox="false"
                :items="$cartItems"
                wire:key="{{ str()->random(50) }}"
            />
        </div>

        {{-- Total harga --}}
        <div class="space-y-3 rounded-xl border-2 p-5">
            <div class="flex items-center justify-between">
                <span class="font-medium text-black-50">Sub total</span>
                <span class="font-medium text-black-100">
                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                </span>
            </div>
            <hr class="border-2 border-dashed" />
            <div class="flex items-center justify-between">
                <span class="text-lg font-semibold text-black-50">Total</span>
                <span class="text-lg font-semibold text-black-100">
                    Rp{{ number_format($total, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Tombol pembayaran Midtrans --}}
        <form action="{{ route('payment.midtrans') }}" method="POST" id="midtrans-form">
            @csrf
            <input type="hidden" name="name" value="{{ $name }}" />
            <input type="hidden" name="phone" value="{{ $phone }}" />
            <input type="hidden" name="table_number" value="{{ $tableNumber }}" />
            <input type="hidden" name="total" value="{{ $total }}" />
            <input type="hidden" name="cart_items" value='@json($cartItems)' />

            <button
                @if (empty($name) || empty($tableNumber)) disabled @endif
                type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-full bg-primary-50 px-6 py-3 font-semibold text-black-10 disabled:cursor-not-allowed disabled:bg-primary-30"
            >
                <span>Bayar dengan Midtrans</span>
            </button>
        </form>

        {{-- Midtrans Snap.js --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
data-client-key="{{ config('midtrans.clientKey') }}"></script>
<script>
document.getElementById("midtrans-form").addEventListener("submit", async function (e) {
e.preventDefault();

let formData = new FormData(this);

// Convert FormData to JSON object
const data = {};
formData.forEach((value, key) => (data[key] = value));

let response = await fetch(this.action, {
    method: this.method,
    headers: {
        "Content-Type": "application/json", // Penting untuk mengirim JSON
        "X-CSRF-TOKEN": data["_token"],
    },
    body: JSON.stringify(data), // Kirim data sebagai JSON string
});

// Periksa apakah response berhasil (status 200)
if (!response.ok) {
    const errorResult = await response.json();
    alert("Gagal membuat pembayaran: " + (errorResult.message || "Unknown error"));
    return;
}

let result = await response.json();

if (result.snapToken) {
    window.snap.pay(result.snapToken, {
        onSuccess: function (res) {
            window.location.href = "{{ url('payment/success') }}/" + res.order_id;
        },
        onPending: function (res) {
            window.location.href = "{{ url('payment/success') }}/" + res.order_id;
        },
        onError: function (res) {
            window.location.href = "{{ route('payment.failure') }}";
        },
        onClose: function () {
            alert("Popup pembayaran ditutup sebelum selesai.");
        }
    });
} else {
    alert(result.message || "Gagal membuat pembayaran");
}
});
</script>
    </div>
</div>
