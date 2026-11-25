@extends('v_layouts.app') 
@section('content') 
@php
    $isZeldaProduct = str_contains($row->nama_produk, 'Zelda: Ocarina of Time');
    $zeldaGalleryImages = ['file-zelda1.png', 'file-zelda2.png', 'file-zelda3.png'];
@endphp
<!-- template --> 
 
<!-- row --> 
<div class="row"> 
    <div class="col-md-12"> 
        <div class="billing-details"> 
            <div class="section-title"> 
                <h3 class="title">{{ $judul }} </h3> 
            </div> 
        </div> 
    </div> 
    <!--  Product Details --> 
    <div class="product product-details clearfix"> 
        <div class="{{ $isZeldaProduct ? 'col-md-8 zelda-product-media' : 'col-md-6' }}">
            <div id="product-main-view" class="{{ $isZeldaProduct ? 'zelda-gallery-main' : '' }}">
                @if ($isZeldaProduct)
                <div class="product-view product-video-slide">
                    <video autoplay muted loop playsinline controls preload="metadata" poster="{{ asset('image/zelda/file-zelda1.png') }}" aria-label="Video The Legend of Zelda: Ocarina of Time">
                        <source src="{{ asset('image/zelda/zelda.mp4') }}" type="video/mp4">
                        Browser Anda tidak mendukung video.
                    </video>
                </div>
                @foreach ($zeldaGalleryImages as $image)
                <div class="product-view">
                    <img src="{{ asset('image/zelda/' . $image) }}" alt="The Legend of Zelda: Ocarina of Time">
                </div>
                @endforeach
                <div class="product-view zelda-product-cover">
                    <img src="{{ asset('storage/img-produk/thumb_lg_' . $row->foto) }}" alt="{{ $row->nama_produk }}">
                </div>
                @else
                <div class="product-view">
                    <img src="{{ asset('storage/img-produk/thumb_lg_' . $row->foto) }}" alt="{{ $row->nama_produk }}">
                </div>
                @endif
                @foreach ($fotoProdukTambahan as $item) 
                <div class="product-view"> 
                    @if ($item->produk_id == $row->id) 
                    <img src="{{ asset('storage/img-produk/' . $item->foto) }}" alt=""> 
                    @else 
                    @endif 
                </div> 
                @endforeach 
            </div> 
            <div id="product-view" class="{{ $isZeldaProduct ? 'zelda-gallery-nav' : '' }}">
            @if ($isZeldaProduct)
                <div class="product-view product-video-thumb">
                    <img src="{{ asset('image/zelda/file-zelda1.png') }}" alt="Putar video The Legend of Zelda: Ocarina of Time">
                    <span class="fa fa-play" aria-hidden="true"></span>
                </div>
                @foreach ($zeldaGalleryImages as $image)
                <div class="product-view">
                    <img src="{{ asset('image/zelda/' . $image) }}" alt="The Legend of Zelda: Ocarina of Time">
                </div>
                @endforeach
                <div class="product-view">
                    <img src="{{ asset('storage/img-produk/thumb_sm_' . $row->foto) }}" alt="{{ $row->nama_produk }}">
                </div>
            @else
            <div class="product-view"> 
                    <img src="{{ asset('storage/img-produk/thumb_sm_' . $row->foto) }}"
                         alt="{{ $row->nama_produk }}">
                </div> 
            @endif
                @foreach ($fotoProdukTambahan as $item) 
                <div class="product-view"> 
                    @if ($item->produk_id == $row->id) 
                    <img src="{{ asset('storage/img-produk/' . $item->foto) }}" alt=""> 
                    @else 
                    @endif 
                </div> 
                @endforeach 
            </div> 
        </div> 
        <div class="{{ $isZeldaProduct ? 'col-md-4' : 'col-md-6' }}">
            <div class="product-body"> 
                <div class="product-label"> 
                    <span>Kategori</span> 
                    <span class="sale">{{ $row->kategori->nama_kategori }}</span> 
                </div> 
                <h2 class="product-name">{{ $row->nama_produk }}</h2> 
                <h3 class="product-price">
                    @if($row->harga > 0)
                        Rp. {{ number_format($row->harga, 0, ',', '.') }}
                    @elseif($row->kategori->nama_kategori === 'Nintendo Switch 2')
                        Hubungi toko untuk harga dan stok
                    @else
                        Hubungi toko untuk harga
                    @endif
</h3> 
                <p> 
                    {!! $row->detail !!} 
                </p> 
                <div class="product-options"> 
                    <ul class="size-option"> 
                        <li><span class="text-uppercase">Berat:</span></li> 
                        {{ $row->berat }} Gram 
                    </ul> 
                    <ul class="size-option"> 
                        <li><span class="text-uppercase">Stok:</span></li> 
                        {{ $row->stok }} 
                    </ul> 
                </div> 
 
                <div class="product-btns"> 
                    @if($row->harga <= 0)
                        <button type="button" class="primary-btn add-to-cart" disabled>{{ $row->kategori->nama_kategori === 'Nintendo Switch 2' ? 'Stok belum tersedia' : 'Harga segera tersedia' }}</button>
                    @elseif($row->stok < 1)
                        <button type="button" class="primary-btn add-to-cart" disabled>Stok Habis</button>
                    @elseif(Auth::check() && (string) Auth::user()->role === '2')
                        <form action="{{ route('order.addToCart', $row->id) }}" method="post" class="js-add-to-cart" style="display: inline-block;">
                            @csrf
                            <button type="submit" class="primary-btn add-to-cart" {{ $row->status != 1 || $row->stok < 1 ? 'disabled' : '' }}>
                                <i class="fa fa-shopping-cart"></i>
                                {{ $row->stok < 1 ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                            </button>
                        </form>
                    @else
                        <a class="primary-btn add-to-cart" href="{{ route('customer.login', ['redirect' => route('produk.detail', $row->id, false)]) }}">
                            <i class="fa fa-shopping-cart"></i> Masuk untuk Membeli
                        </a>
                    @endif
                </div> 
            </div> 
        </div> 
 
    </div> 
</div> 
<!-- /Product Details --> 

<div class="row product-reviews-section">
    <div class="col-md-12">
        <div class="section-title">
            <h3 class="title">Ulasan Pelanggan</h3>
        </div>
    </div>

    <div class="col-md-8">
        <div class="review-column-heading">
            <h4>PALING DIREKOMENDASIKAN</h4>
            <span>{{ $reviewStats->recommended_count ?? 0 }} merekomendasikan produk ini</span>
        </div>

        @forelse ($recommendedReviews as $review)
            <article class="product-review-card">
                <div class="review-author">
                    <strong>{{ $review->customer->user->nama ?? 'Customer' }}</strong>
                    @if ($verifiedCustomerIds->contains($review->customer_id))
                        <span>Pembelian terverifikasi</span>
                    @else
                        <span>Customer</span>
                    @endif
                </div>
                <div class="review-content">
                    <div class="review-verdict {{ $review->recommended ? 'is-recommended' : 'not-recommended' }}">
                        <i class="fa {{ $review->recommended ? 'fa-thumbs-up' : 'fa-thumbs-down' }}" aria-hidden="true"></i>
                        {{ $review->recommended ? 'Merekomendasikan' : 'Tidak merekomendasikan' }}
                        <span class="review-rating">
                            @for ($star = 1; $star <= 5; $star++)
                                <i class="fa {{ $star <= $review->rating ? 'fa-star' : 'fa-star-o' }}" aria-hidden="true"></i>
                            @endfor
                        </span>
                    </div>
                    <small>Diposting {{ $review->created_at->diffForHumans() }}</small>
                    <p>{{ $review->review }}</p>
                </div>
            </article>
        @empty
            <p class="review-empty">Belum ada ulasan rekomendasi untuk produk ini.</p>
        @endforelse
    </div>

    <div class="col-md-4">
        <div class="review-summary">
            <h4>RINGKASAN ULASAN</h4>
            <div class="review-average">{{ number_format((float) ($reviewStats->average_rating ?? 0), 1) }} <span>/ 5</span></div>
            <div class="review-stars" aria-label="Nilai rata-rata dari 5">
                @for ($star = 1; $star <= 5; $star++)
                    <i class="fa {{ $star <= round((float) ($reviewStats->average_rating ?? 0)) ? 'fa-star' : 'fa-star-o' }}" aria-hidden="true"></i>
                @endfor
            </div>
            <p>{{ $reviewStats->total ?? 0 }} ulasan pelanggan</p>
            @if (($reviewStats->total ?? 0) > 0)
                <p>{{ number_format(($reviewStats->recommended_count / $reviewStats->total) * 100) }}% merekomendasikan produk ini</p>
            @endif
        </div>

        <div class="review-write-section">
        <h4>TULIS ULASAN</h4>
        @if ($canReview)
            <form action="{{ route('produk.review.store', $row->id) }}" method="POST" class="review-form">
                @csrf
                <h5>{{ $existingReview ? 'UBAH ULASAN ANDA' : 'BAGIKAN PENGALAMAN ANDA' }}</h5>
                <label for="review-rating">Penilaian</label>
                <select id="review-rating" name="rating" class="form-control" required>
                    @for ($rating = 5; $rating >= 1; $rating--)
                        <option value="{{ $rating }}" {{ (int) old('rating', $existingReview->rating ?? 5) === $rating ? 'selected' : '' }}>
                            {{ $rating }} dari 5 bintang
                        </option>
                    @endfor
                </select>

                <fieldset class="review-recommendation">
                    <legend>Apakah Anda merekomendasikan produk ini?</legend>
                    <label>
                        <input type="radio" name="recommended" value="1" {{ old('recommended', $existingReview ? (int) $existingReview->recommended : 1) == 1 ? 'checked' : '' }}>
                        Ya
                    </label>
                    <label>
                        <input type="radio" name="recommended" value="0" {{ old('recommended', $existingReview ? (int) $existingReview->recommended : 1) == 0 ? 'checked' : '' }}>
                        Tidak
                    </label>
                </fieldset>

                <label for="review-text">Ulasan</label>
                <textarea id="review-text" name="review" class="form-control" rows="5" minlength="10" maxlength="5000" required>{{ old('review', $existingReview->review ?? '') }}</textarea>
                @error('rating') <small class="text-danger">{{ $message }}</small> @enderror
                @error('recommended') <small class="text-danger">{{ $message }}</small> @enderror
                @error('review') <small class="text-danger">{{ $message }}</small> @enderror
                <button type="submit" class="primary-btn review-submit">{{ $existingReview ? 'Simpan perubahan' : 'Kirim ulasan' }}</button>
                <small class="review-verified-note">Hanya customer yang login yang dapat mengirim ulasan. Pembelian terverifikasi jika pesanan sudah selesai.</small>
            </form>
        @elseif (!Auth::check() || (string) Auth::user()->role !== '2')
            <div class="review-sign-in">
                <p>Silakan login sebagai customer untuk menulis komentar dan ulasan.</p>
                <a class="primary-btn" href="{{ route('customer.login', ['redirect' => route('produk.detail', $row->id, false)]) }}">Login untuk menulis ulasan</a>
            </div>
        @else
            <div class="review-sign-in">
                Akun ini tidak memiliki akses untuk menulis ulasan. Silakan login sebagai customer.
                <a class="primary-btn" href="{{ route('customer.login', ['redirect' => route('produk.detail', $row->id, false)]) }}">Login sebagai customer</a>
            </div>
        @endif
        </div>

        <div class="recent-review-list">
            <h4>ULASAN TERBARU</h4>
            @forelse ($recentReviews as $review)
                <article class="recent-review-card">
                    <div class="review-verdict {{ $review->recommended ? 'is-recommended' : 'not-recommended' }}">
                        <i class="fa {{ $review->recommended ? 'fa-thumbs-up' : 'fa-thumbs-down' }}" aria-hidden="true"></i>
                        {{ $review->recommended ? 'Direkomendasikan' : 'Tidak direkomendasikan' }}
                    </div>
                    <strong>{{ $review->customer->user->nama ?? 'Customer' }}</strong>
                    <span class="review-stars">
                        @for ($star = 1; $star <= 5; $star++)
                            <i class="fa {{ $star <= $review->rating ? 'fa-star' : 'fa-star-o' }}" aria-hidden="true"></i>
                        @endfor
                    </span>
                    <p>{{ \Illuminate\Support\Str::limit($review->review, 240) }}</p>
                    <small>
                        @if ($verifiedCustomerIds->contains($review->customer_id))
                            Pembelian terverifikasi ·
                        @else
                            Customer ·
                        @endif
                        {{ $review->created_at->diffForHumans() }}
                    </small>
                </article>
            @empty
                <p class="review-empty">Belum ada ulasan terbaru.</p>
            @endforelse
        </div>
    </div>
</div>
 
<!-- end template--> 
@endsection