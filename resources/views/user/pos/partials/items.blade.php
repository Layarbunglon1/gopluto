@php
    use App\Constants\Constant;
    use App\Http\Helpers\Uploader;
    use App\Models\User\Product;
    use App\Models\User\ProductInformation;
@endphp
<div class="row no-gutters">
    @if (count($pcats) === 0)
        <div class="col-lg-12">
            <div class="pos-empty-state">
                <h5>Produk belum tersedia</h5>
                <p class="mb-0">Belum ada item yang bisa ditampilkan dari pencarian saat ini.</p>
            </div>
        </div>
    @else
        <div class="col-lg-12">
            <div class="pos-items">
                <div class="card pos-panel">
                    <div class="card-body px-2 pb-1">
                        <div class="pos-panel-title px-2 pt-2">
                            <div>
                                <h5>Hasil pencarian menu</h5>
                                <p class="pos-panel-subtitle">Sentuh kartu produk untuk langsung menambahkannya ke keranjang.</p>
                            </div>
                        </div>
                        <div class="row no-gutters">
                            @foreach ($pcats as $pcat)
                                @if ($pcat->productInformation()->count() > 0)
                                    @foreach ($pcat->productInformation as $productInformation)
                                        @php
                                            $product = Product::query()->find($productInformation->product_id);
                                            $pI = ProductInformation::query()
                                                ->where('product_id', $product->id)
                                                ->where('language_id', $lang->id)
                                                ->first();
                                        @endphp
                                        <div class="col-6 col-xl-3 col-sm-6 px-2 mb-3 pos-item"
                                            data-title="{{ $productInformation->title }}">
                                            <a href="#" class="single-pos-item pos-product-card d-block cart-link"
                                                data-product="{{ $product }}"
                                                data-title="{{$productInformation->title}}"
                                                data-href="{{ route('user.add.cart', $product->id) }}">
                                                <span class="pos-product-favorite"><i class="far fa-heart"></i></span>
                                                <span class="pos-product-thumb">
                                                    <img class="lazy"
                                                        src="{{ Uploader::getImageUrl(Constant::WEBSITE_PRODUCT_FEATURED_IMAGE, $product->feature_image, $userBs) }}"
                                                        data-src="{{ Uploader::getImageUrl(Constant::WEBSITE_PRODUCT_FEATURED_IMAGE, $product->feature_image, $userBs) }}"
                                                        width="120" height="120">
                                                </span>

                                                <h6 class="pos-product-title">
                                                    {{ strlen($productInformation->title) > 27 ? mb_substr($productInformation->title, 0, 27, 'UTF-8') . '...' : $productInformation->title }}
                                                </h6>
                                                <p class="pos-product-price">
                                                    <span class="pos-product-price-text">
                                                        <span>{{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}{{ $product->current_price }}{{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}</span>
                                                        @if ($product->previous_price)
                                                            <span class="pos-product-old-price">
                                                                <del>
                                                                    {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}{{ $product->previous_price }}{{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                                </del>
                                                            </span>
                                                        @endif
                                                    </span>
                                                    <span class="pos-product-add">+</span>
                                                </p>
                                            </a>
                                        </div>
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
