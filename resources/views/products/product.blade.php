
@extends("default")

@section("title", "Products Details")

@section("content")

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #d63384;">
            Les informations du produit
        </h1>
        <p class="text-muted">Découvrez les détails de votre produit</p>
    </div>

    <div class="card border-0 shadow-lg mx-auto"
         style="max-width: 650px; border-radius: 20px;">

        <div class="card-body p-5">

            <div class="text-center mb-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                     style="width: 80px; height: 80px; background: #fce4ec;">
                </div>
            </div>

            <div class="mb-4">
                <label class="fw-bold text-muted mb-2">
                    Nom du produit
                </label>
                <div class="p-3 rounded-3"
                     style="background: #fff0f5; color: #c2185b;">
                    <h5 class="mb-0 fw-bold">{{ $product->titre }}</h5>
                </div>
            </div>

            <div class="mb-4">
                <label class="fw-bold text-muted mb-2">
                    Prix
                </label>
                <div class="p-3 rounded-3"
                     style="background: #fff0f5; color: #c2185b;">
                    <h5 class="mb-0 fw-bold">
                        {{ $product->prix }} DH
                    </h5>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="/products"
                   class="btn px-4 py-2 text-white rounded-pill"
                   style="background: #d63384;">
                    <i class="bi bi-arrow-left"></i>
                    Retour
                </a>
            </div>

        </div>
    </div>

</div>

@endsection
