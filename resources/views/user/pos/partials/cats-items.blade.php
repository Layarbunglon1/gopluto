@php
    use App\Constants\Constant;
    use App\Http\Helpers\Uploader;use App\Models\User\Product;use App\Models\User\ProductInformation;
    $categoryIcons = ['fa-glass-martini-alt', 'fa-ice-cream', 'fa-hamburger', 'fa-utensils', 'fa-pizza-slice', 'fa-mug-hot'];
@endphp

<div class="row no-gutters">
    @if(count($pcats)=== 0)
        <div class="col-lg-12">
            <div class="pos-empty-state">
                <h5>Kategori belum tersedia</h5>
                <p class="mb-0">Tambahkan kategori menu agar kasir bisa memilih item dengan lebih cepat.</p>
            </div>
        </div>
    @else
        <div class="col-lg-4 pr-lg-3 mb-3 mb-lg-0">
            <div class="pos-categories">
                <div class="card pos-panel">
                    <div class="card-body">
                        <div class="pos-panel-title">
                            <div>
                                <h5>Kategori</h5>
                                <p class="pos-panel-subtitle">Pilih kelompok menu untuk mempercepat transaksi.</p>
                            </div>
                        </div>
                        <div class="pos-categories-scroll">
                            <div class="nav flex-column nav-pills nav-secondary nav-pills-no-bd"
                                 id="v-pills-tab-without-border" role="tablist" aria-orientation="vertical">
                                @foreach ($pcats as $pcat)
                                    <a class="nav-link {{$loop->first ? 'active' : ''}}" id="pcat{{$pcat->id}}-tab"
                                       data-toggle="pill" href="#pcat{{$pcat->id}}" role="tab"
                                       aria-controls="pcat{{$pcat->id}}" aria-selected="false">
                                        <span class="pos-category-icon"><i class="fas {{ $categoryIcons[$loop->index % count($categoryIcons)] }}"></i></span>
                                        <span class="pos-category-label">{{$pcat->name}}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-lg-8">
            <div class="pos-items">
                <div class="card pos-panel">
                    <div class="card-body px-2 pb-1">
                        <div class="pos-panel-title px-2 pt-2">
                            <div>
                                <h5>Daftar produk</h5>
                                <p class="pos-panel-subtitle">Tap item untuk langsung menambahkannya ke keranjang POS.</p>
                            </div>
                        </div>
                        <div class="tab-content" id="v-pills-tabContent">
                            @foreach ($pcats as $pcat)
                                <div class="tab-pane fade {{$loop->first ? 'show active' : ''}}" id="pcat{{$pcat->id}}"
                                     role="tabpanel" aria-labelledby="pcat{{$pcat->id}}-tab">
                                    @if ($pcat->productInformation()->count() > 0)
                                        <div class="row no-gutters">
                                            @foreach ($pcat->productInformation as $productInformation)
                                                @php
                                                    $product = Product::query()->find($productInformation->product_id);
                                                @endphp
                                                <div class="col-6 col-xl-4 col-sm-6 px-2 mb-3">
                                                    <a href="#" class="single-pos-item pos-product-card d-block cart-link"
                                                       data-product="{{$product}}"
                                                       data-title="{{$productInformation->title}}"
                                                       data-href="{{route('user.add.cart',$product->id)}}">
                                                        <span class="pos-product-favorite"><i class="far fa-heart"></i></span>
                                                        <span class="pos-product-thumb">
                                                            <img class="lazy"
                                                                src="{{Uploader::getImageUrl(Constant::WEBSITE_PRODUCT_FEATURED_IMAGE,$product->feature_image,$userBs)}}"
                                                                data-src="{{Uploader::getImageUrl(Constant::WEBSITE_PRODUCT_FEATURED_IMAGE,$product->feature_image,$userBs)}}"
                                                                width="120" height="120">
                                                        </span>
                                                        <h6 class="pos-product-title">
                                                            {{ strlen($productInformation->title) > 27 ? mb_substr($productInformation->title, 0, 27, 'UTF-8') . '...' : $productInformation->title }}
                                                        </h6>
                                                         <p class="pos-product-price">
                                                            <span class="pos-product-price-text">
                                                                <span>{{$userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : ''}}{{ $product->current_price }}{{$userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : ''}}</span>
                                                                @if($product->previous_price)
                                                                    <span class="pos-product-old-price">
                                                                        <del>
                                                                            {{$userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : ''}}{{ $product->previous_price }}{{$userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : ''}}
                                                                        </del>
                                                                    </span>
                                                                @endif
                                                            </span>
                                                            <span class="pos-product-add">+</span>
                                                        </p>
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
