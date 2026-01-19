@php
    $popularCategories = json_decode($popularCategory->value ?? '[]', true);
    $productsByCategory = [];
@endphp

<style>
.custom-modal-backdrop {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.6);
    z-index: 1040;
    animation: fadeInBg 0.3s;
}

.custom-modal-center {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 1050;
    width: 95vw;
    max-width: 1200px;
    animation: fadeInModal 0.4s;
}

.custom-modal-center .modal-content {
    background: #fff;
    max-height: 95vh;
    overflow: hidden;
    border-radius: 10px;
}

.modal-body {
    overflow-y: auto;
    max-height: 85vh;
}

@keyframes fadeInModal { from { opacity: 0; transform: translate(-50%, -60%);} to { opacity: 1; transform: translate(-50%, -50%);} }
@keyframes fadeInBg { from { opacity: 0;} to { opacity: 1;} }

.monthly_top_filter button {
    margin-right: 10px;
    margin-bottom: 10px;
    padding: 5px 12px;
    border: none;
    background: #f0f0f0;
    cursor: pointer;
    border-radius: 5px;
    transition: all 0.2s;
}
.monthly_top_filter button.active, .monthly_top_filter button:hover {
    background: #e94560;
    color: #fff;
}

.product-card {
    display: none; /* hide by default, show by category */
}

.product-card img {
    height: 250px; /* fixed height for all images */
    object-fit: cover; /* maintain aspect ratio, crop if necessary */
}

.card-body {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}

.add_cart {
    margin-top: auto; /* push button to bottom of card body */
}

@media (max-width: 768px) {
    .custom-modal-center { max-width: 98vw; }
}
</style>

<div class="custom-modal-backdrop" id="customModalBackdrop" style="display:none;"></div>

<div class="modal custom-modal-center show" id="topCategoryModal" tabindex="-1" aria-labelledby="topCategoryModalLabel" aria-modal="true" role="dialog" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="topCategoryModalLabel">Add More Products</h5>
            <button type="button" class="btn-close" aria-label="Close" id="closeTopCategoryModal" style="position:absolute; right:1rem; top:1rem; z-index:1100;"></button>
        </div>

        <div class="modal-body">
            <div class="container">

                {{-- Category Buttons --}}
                <div class="wsus__section_header for_md mb-3">
                    <h3>Popular Categories</h3>
                    <div class="monthly_top_filter mb-3">
                        @foreach ($popularCategories as $catIndex => $catArray)
                            @php
                                $lastKey = [];
                                foreach($catArray as $k => $val){
                                    if($val === null) break;
                                    $lastKey = [$k => $val];
                                }

                                if(array_keys($lastKey)[0] === 'category'){
                                    $category = \App\Models\Category::find($lastKey['category']);
                                    $productsByCategory[$catIndex] = \App\Models\Product::withAvg('reviews','rating')
                                        ->with(['variants','category','productImageGalleries'])
                                        ->where('category_id', $category->id)
                                        ->orderBy('id','DESC')->take(12)->get();
                                } elseif(array_keys($lastKey)[0] === 'sub_category'){
                                    $category = \App\Models\SubCategory::find($lastKey['sub_category']);
                                    $productsByCategory[$catIndex] = \App\Models\Product::withAvg('reviews','rating')
                                        ->with(['variants','category','productImageGalleries'])
                                        ->where('sub_category_id', $category->id)
                                        ->orderBy('id','DESC')->take(12)->get();
                                } else {
                                    $category = \App\Models\ChildCategory::find($lastKey['child_category']);
                                    $productsByCategory[$catIndex] = \App\Models\Product::withAvg('reviews','rating')
                                        ->with(['variants','category','productImageGalleries'])
                                        ->where('child_category_id', $category->id)
                                        ->orderBy('id','DESC')->take(12)->get();
                                }
                            @endphp
                            <button class="{{ $loop->index === 0 ? 'active' : ''}}" data-category="{{$catIndex}}">
                                {{$category->name}}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Products Grid --}}
                <div class="row">
                    @foreach ($productsByCategory as $catIndex => $products)
                        @foreach ($products as $item)
                            <div class="col-xl-2 col-6 col-sm-6 col-md-4 col-lg-3 product-card category-{{$catIndex}} mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <img class="img-fluid w-100" src="{{ asset($item->thumb_image) }}" alt="{{ $item->name }}">
                                    <div class="card-body p-2 text-center d-flex flex-column">
                                        <h5 class="mb-1">{!! limitText($item->name, 20) !!}</h5>
                                        <p class="wsus__rating mb-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="{{ $i <= $item->reviews_avg_rating ? 'fas' : 'far' }} fa-star"></i>
                                            @endfor
                                        </p>
                                        @if(checkDiscount($item))
                                            <p class="wsus__tk mb-1">{{$settings->currency_icon}}{{$item->offer_price}} <del>{{$settings->currency_icon}}{{$item->price}}</del></p>
                                        @else
                                            <p class="wsus__tk mb-1">{{$settings->currency_icon}}{{$item->price}}</p>
                                        @endif
                                        <form action="{{ route('add-to-cart') }}" method="POST" class="shopping-cart-form mt-auto w-100">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item->id }}">
                                            <input type="hidden" name="qty" value="1">
                                            <button type="submit" class="add_cart btn btn-sm w-100" style="background:#e94560; color:#fff; border:none;">
                                                <i class="fas fa-shopping-cart"></i> Add to Cart
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>

            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('topCategoryModal');
    var closeBtn = document.getElementById('closeTopCategoryModal');
    var backdrop = document.getElementById('customModalBackdrop');

    function openModal() { modal.style.display = 'block'; backdrop.style.display = 'block'; }
    function closeModal() { modal.style.display = 'none'; backdrop.style.display = 'none'; }

    if(closeBtn) closeBtn.onclick = closeModal;
    if(backdrop) backdrop.onclick = closeModal;
    document.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });

    // Robust modal trigger: works with your existing Add More button
    document.querySelectorAll('[data-bs-target="#addMoreCartModal"]').forEach(btn => {
        btn.addEventListener('click', function(e){
            e.preventDefault();
            openModal();
        });
    });

    // Filter products by category
    document.querySelectorAll('.monthly_top_filter button').forEach(btn => {
        btn.addEventListener('click', function() {
            var cat = this.getAttribute('data-category');
            document.querySelectorAll('.monthly_top_filter button').forEach(b=>b.classList.remove('active'));
            this.classList.add('active');
            document.querySelectorAll('.product-card').forEach(p => {
                p.style.display = p.classList.contains('category-'+cat) ? 'block' : 'none';
            });
        });
    });

    // Show first category by default
    document.querySelectorAll('.product-card.category-0').forEach(p => p.style.display='block');

    // Add to Cart AJAX
    document.querySelectorAll('.shopping-cart-form').forEach(form => {
        form.addEventListener('submit', function(e){
            e.preventDefault();
            var submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            var formData = new FormData(form);
            fetch(form.action, { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':formData.get('_token') }, body: formData })
            .then(r=>r.json())
            .then(data=>{
                submitBtn.disabled=false;
                if(data.status==='success'){
                    var cartCount=document.getElementById('cart-count');
                    if(cartCount) cartCount.textContent=(parseInt(cartCount.textContent)||0)+1;
                    submitBtn.innerHTML='<i class="fas fa-check"></i> Added!';
                    setTimeout(()=>submitBtn.innerHTML='<i class="fas fa-shopping-cart"></i> Add to Cart',1500);
                } else alert(data.message||'Could not add to cart.');
            }).catch(()=>{ submitBtn.disabled=false; alert('Something went wrong.'); });
        });
    });
});
</script>
