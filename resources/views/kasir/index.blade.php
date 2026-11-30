@extends('layouts.app')

@section('title', 'Kasir')

@section('content')
<div x-data="kasirApp(@js($produks))" class="row g-3">
    <div class="col-lg-7">
        <div class="card card-soft mb-3">
            <div class="card-body">
                <label class="form-label">Cari produk</label>
                <input type="text" class="form-control form-control-lg" placeholder="Ketik nama atau kode barang..."
                       x-model="search" @keydown.enter.prevent="addFirstMatch()">
            </div>
        </div>

        <div class="card card-soft">
            <div class="card-body">
                <div class="table-responsive" style="max-height: 520px; overflow:auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Stok</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="produk in filteredProduks" :key="produk.id">
                                <tr>
                                    <td>
                                        <div class="fw-semibold" x-text="produk.nama_produk"></div>
                                        <div class="small text-muted" x-text="produk.kode_barang"></div>
                                    </td>
                                    <td class="text-end" x-text="'Rp ' + formatNumber(produk.harga_jual)"></td>
                                    <td class="text-end" x-text="produk.stok + ' ' + produk.satuan"></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-teal"
                                                @click="addItem(produk)"
                                                :disabled="produk.stok < 1">
                                            Tambah
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <p class="text-muted small mb-0 mt-2" x-show="filteredProduks.length === 0">Tidak ada produk cocok / stok kosong.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-soft">
            <div class="card-body">
                <h2 class="h5 mb-3">Keranjang</h2>

                <template x-if="cart.length === 0">
                    <p class="text-muted">Belum ada item. Pilih produk di sebelah kiri.</p>
                </template>

                <div class="table-responsive mb-3" x-show="cart.length > 0">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th style="width:110px">Qty</th>
                                <th class="text-end">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in cart" :key="item.produk_id">
                                <tr>
                                    <td>
                                        <div class="fw-semibold" x-text="item.nama_produk"></div>
                                        <div class="small text-muted" x-text="'Rp ' + formatNumber(item.harga_jual)"></div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary" type="button" @click="changeQty(index, -1)">-</button>
                                            <input type="number" class="form-control text-center" x-model.number="item.qty" min="1" :max="item.stok" @change="normalizeQty(index)">
                                            <button class="btn btn-outline-secondary" type="button" @click="changeQty(index, 1)">+</button>
                                        </div>
                                    </td>
                                    <td class="text-end" x-text="'Rp ' + formatNumber(item.qty * item.harga_jual)"></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger" @click="removeItem(index)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total</span>
                        <strong class="fs-4 text-teal" style="color:#0f766e" x-text="'Rp ' + formatNumber(total)"></strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bayar</label>
                        <input type="number" min="0" class="form-control form-control-lg" x-model.number="bayar">
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Kembalian</span>
                        <strong :class="kembalian < 0 ? 'text-danger' : ''" x-text="'Rp ' + formatNumber(kembalian)"></strong>
                    </div>

                    <form method="POST" action="{{ route('kasir.store') }}" @submit="prepareSubmit($event)">
                        @csrf
                        <template x-for="(item, index) in cart" :key="'hidden-' + item.produk_id">
                            <div>
                                <input type="hidden" :name="'items['+index+'][produk_id]'" :value="item.produk_id">
                                <input type="hidden" :name="'items['+index+'][qty]'" :value="item.qty">
                            </div>
                        </template>
                        <input type="hidden" name="bayar" :value="bayar">
                        <button type="submit" class="btn btn-teal btn-lg w-100"
                                :disabled="cart.length === 0 || bayar < total">
                            Simpan Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function kasirApp(produks) {
    return {
        produks,
        search: '',
        cart: [],
        bayar: 0,
        get filteredProduks() {
            const q = this.search.toLowerCase().trim();
            if (!q) return this.produks;
            return this.produks.filter(p =>
                p.nama_produk.toLowerCase().includes(q) ||
                p.kode_barang.toLowerCase().includes(q)
            );
        },
        get total() {
            return this.cart.reduce((sum, item) => sum + (item.qty * item.harga_jual), 0);
        },
        get kembalian() {
            return (this.bayar || 0) - this.total;
        },
        formatNumber(n) {
            return new Intl.NumberFormat('id-ID').format(n || 0);
        },
        addItem(produk) {
            const existing = this.cart.find(i => i.produk_id === produk.id);
            if (existing) {
                if (existing.qty >= produk.stok) {
                    alert('Stok tidak cukup.');
                    return;
                }
                existing.qty++;
            } else {
                this.cart.push({
                    produk_id: produk.id,
                    nama_produk: produk.nama_produk,
                    harga_jual: produk.harga_jual,
                    stok: produk.stok,
                    qty: 1,
                });
            }
            if (this.bayar < this.total) {
                this.bayar = this.total;
            }
        },
        addFirstMatch() {
            if (this.filteredProduks.length) {
                this.addItem(this.filteredProduks[0]);
                this.search = '';
            }
        },
        changeQty(index, delta) {
            const item = this.cart[index];
            item.qty += delta;
            this.normalizeQty(index);
        },
        normalizeQty(index) {
            const item = this.cart[index];
            if (!item.qty || item.qty < 1) item.qty = 1;
            if (item.qty > item.stok) {
                item.qty = item.stok;
                alert('Qty melebihi stok tersedia.');
            }
        },
        removeItem(index) {
            this.cart.splice(index, 1);
        },
        prepareSubmit(event) {
            if (this.cart.length === 0) {
                event.preventDefault();
                alert('Keranjang masih kosong.');
                return;
            }
            if (this.bayar < this.total) {
                event.preventDefault();
                alert('Uang bayar kurang.');
            }
        }
    }
}
</script>
@endpush
