<div class="cartmini__top-wrapper">
    <div class="cartmini__top p-relative">
        <div class="cartmini__top-title">
            <h4>Carrito de compras</h4>
        </div>
        <div class="cartmini__close">
            <button type="button" class="cartmini__close-btn cartmini-close-btn">
                <i class="fal fa-times"></i>
            </button>
        </div>
    </div>

    <div class="cartmini__widget">
        @if(empty($cartItems))
            <div class="cartmini__empty text-center">
                <img src="{{ asset('assets/img/product/cartmini/vacio.png') }}" alt="" height="90px">
                <p>Carrito vacío</p>
                <a href="{{ url('productos') }}" class="tp-btn">Vamos a comprar</a>
            </div>
        @else
            @foreach($cartItems as $item)
                <div class="cartmini__widget-item">
                    <div class="cartmini__thumb">
                        <a href="{{ url('producto-detalle', ['id' => $item->id, 'token' => $item->token]) }}">
                            <img src="{{ asset('admin/' . $item->ruta) }}" alt="">
                        </a>
                    </div>
                    <div class="cartmini__content">
                        <h5 class="cartmini__title">
                            <a href="{{ url('producto-detalle', ['id' => $item->id, 'token' => $item->token]) }}">{{ $item->nombre }}</a>
                        </h5>
                        <div class="cartmini__price-wrapper">
                            <span class="cartmini__price">₡{{ number_format($item->precio_linea, 2, '.', ',') }}</span>
                            <span class="cartmini__quantity">x{{ $item->cantidad }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

<div class="cartmini__checkout">
    <div class="cartmini__checkout-title mb-30">
        <h4>Subtotal:</h4>
        <span>₡{{ number_format($subTotal ?? 0, 2, '.', ',') }}</span>
    </div>
    <div class="cartmini__checkout-btn">
        <a href="{{ url('carrito') }}" class="tp-btn mb-10 w-100"> Ver Carrito</a>
        <a href="{{ url('comprar') }}" class="tp-btn tp-btn-border w-100">Pagar</a>
    </div>
</div>