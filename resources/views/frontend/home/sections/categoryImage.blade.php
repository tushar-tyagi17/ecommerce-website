<style>
    /* Custom styles for a 6-item row */
    /*.category-row .col-custom {*/
    /*    flex: 0 0 16.6666666667%;*/
        /* 100% / 6 */
    /*    max-width: 16.6666666667%;*/
    /*    padding: 0.5rem;*/
    /*    box-sizing: border-box;*/
    /*}*/
    
    .category-row .col-custom {
    flex: 0 0 16.6666666667%;
    max-width: 16.6666666667%;
    padding: 0.5rem;
    box-sizing: border-box;
}

/* Responsive styles for smaller screens (e.g., mobile devices) */
@media (max-width: 768px) {
    .category-row .col-custom {
        flex: 0 0 33.3333333333%; /* Adjust the percentage as needed */
        max-width: 33.3333333333%; /* Adjust the percentage as needed */
    }
}

/* Responsive styles for even smaller screens (e.g., smaller mobile devices) */
@media (max-width: 480px) {
   .category-row .col-custom {
        flex: 0 0 50%; /* Adjust the percentage as needed */
        max-width: 50%; /* Adjust the percentage as needed */
    }
}

    /* Image container with rounded corners and hover effect */
    .image-container {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
    }

    .image-container img {
        width: 100%;
        height: auto;
        transition: transform 0.3s ease;
    }

    .image-container:hover img {
        transform: scale(1.1);
        /* Scale up image on hover */
    }

    /* Label styling */
    .category-label {
        width: 100%;
        text-align: center;
        font-weight: bold;
        /* Bold font */
        margin-top: 5px;
        /* Space above the label */
    }
</style>
@php
    $categories = \App\Models\Category::where('status', 1)
        ->with([
            'subCategories' => function ($query) {
                $query->where('status', 1)->with([
                    'childCategories' => function ($query) {
                        $query->where('status', 1);
                    },
                ]);
            },
        ])
        ->take(6)
        ->get();
@endphp
<div class="container my-5">
    <div class="row category-row">
        @foreach ($categories as $category)
            <div class="col-custom">
                <a class="{{ count($category->subCategories) > 0 }}"
                    href="{{ route('products.index', ['category' => $category->slug]) }}">
                    <div class="image-container">
                        @if ($category->name == 'Valentine Gifts')
                            <img src="{{ asset('frontend/images/valentine-homepage-card-d.avif') }}" alt="Valentine Gifts" class="img-fluid">
                        @elseif($category->name == 'Cakes')
                            <img src="{{ asset('frontend/images/homepage_cake_card_image.avif') }}" alt="Cakes"
                                class="img-fluid">
                        @elseif($category->name == 'Flowers')
                            <img src="{{ asset('frontend/images/flower_desktop-new (1).avif') }}" alt="Flowers"
                                class="img-fluid">
                        @elseif($category->name == 'Combos')
                            <img src="{{ asset('frontend/images/teddy-love-with-red-roses-bouquet-9813480co-A_0.avif') }}" alt="Combos" class="img-fluid">
                        @elseif($category->name == 'Plants')
                            <img src="{{ asset('frontend/images/plant_desktop.avif') }}" alt="Plants" class="img-fluid">
                        @elseif($category->name == 'Gifts')
                            <img src="{{ asset('frontend/images/gift_desktop_card1_0.avif') }}" alt="Gifts" class="img-fluid">
                            @elseif($category->name == 'Anniversary')
                            <img src="{{ asset('frontend/images/birthday_44.png') }}" alt="Gifts" class="img-fluid">
                        @endif

                    </div>
                    <p class="category-label">{{ $category->name }}</p>
                </a>
            </div>
        @endforeach
        <!-- Repeat the above block for each category (6 times total) -->
        <!-- ... -->
    </div>
</div>
