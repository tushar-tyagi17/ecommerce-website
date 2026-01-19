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
        ->get();
@endphp
<style>
/* Style the dropdown and the button */
.dropdown {
  position: relative;
  padding: 0 20px;
  display: inline-block;
}

.dropbtn {
  /*background-color: #4CAF50;*/
  color: #000 !important;
  padding: 12px;
  font-size: 16px;
  border: none;
  cursor: pointer;
}

/* Dropdown content styling */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: auto; /* Adjust width as necessary */
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
 border-bottom-right-radius: 15px 15px;
 border-bottom-left-radius: 15px 15px;
}

/* Style the dropdown sections */
.dropdown-section {
  float: left;
width: 180px;
  padding: 5px;
  box-sizing: border-box;
}
.dropdown-content a:hover{
    background-color:#f9f9f9 !important;
}

/* Style the section headers */
.dropdown-section a {
  margin-bottom: 10px;
  color:#000;
}
.childCategoryName:hover{
    color:#08c;
}

/* Style links */
.dropdown-content a:first-child {
  color: black;
  padding: 2px 0;
  font-weight:bold;
  text-decoration: none;
  display: block;
}
.dropdown-content a {
  color: black;
  padding: 2px 0;
  text-decoration: none;
  font-size:14px;
  display: block;
}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: flex;
  flex-direction: row;
  width:auto;
 transform: translate(-15%, 0%);
}

.dropdown-section:nth-child(even){
    background-color:#ededed !important;
}

/* Change the background color of dropdown links on hover */
.dropdown-content a:hover {background-color: #f1f1f1}


</style>

<nav class="wsus__main_menu d-none d-lg-block">
    <div class="container">
        <div class="row">
            <div class="col-xl-12 text-center">
                 @foreach ($categories as $category)
                <div class="dropdown">
                    <a class="dropbtn" href="{{route('products.index', ['category' => $category->slug])}}">{{$category->name}}</a>
                     @if (count($category->subCategories) > 0)
                      <div class="dropdown-content">
                      @foreach ($category->subCategories as $subCategory)
                            <div class="dropdown-section">
                              <a href="{{ route('products.index', ['subcategory' => $subCategory->slug]) }}">{{$subCategory->name}}</a>
                                @if (count($subCategory->childCategories) > 0)
                                  @foreach ($subCategory->childCategories as $childCategory)
                              <a href="{{ route('products.index', ['childcategory' => $childCategory->slug]) }}" class="childCategoryName">{{ $childCategory->name }}</a>
                              <!--<a href="#">Birthday Flowers</a>-->
                              <!-- More category items -->
                               @endforeach
                              @endif
                            </div>
                           @endforeach
                           </div>
                           @endif
                </div>
        @endforeach

<!--<ul class="wsus__menu_item">-->
<!--                        <li><a class="{{ setActive(['home']) }}" href="{{ url('/') }}">home</a></li>-->

<!--                        {{-- <li><a class="{{setActive(['vendor.index'])}}" href="{{route('vendor.index')}}">vendors</a></li> --}}-->
<!--                        <li><a class="{{ setActive(['flash-sale']) }}" href="{{ route('flash-sale') }}">flash Sale</a>-->
<!--                        </li>-->
<!--                        <li><a class="{{ setActive(['blog']) }}" href="{{ route('blog') }}">blog</a></li>-->
<!--                        <li><a class="{{ setActive(['about']) }}" href="{{ route('about') }}">about</a></li>-->
<!--                        <li><a class="{{ setActive(['contact']) }}" href="{{ route('contact') }}">contact</a></li>-->


<!--                    </ul>-->
                    <!--<ul class="wsus__menu_item wsus__menu_item_right">-->
                       
                    <!--    @if (auth()->check())-->
                    <!--        @if (auth()->user()->role === 'user')-->
                    <!--            <li><a href="{{ route('user.dashboard') }}">my account</a></li>-->
                    <!--             <li><a href="{{ route('product-traking.index') }}">track order</a></li>-->
                    <!--        @elseif (auth()->user()->role === 'vendor')-->
                    <!--            <li><a href="{{ route('vendor.dashbaord') }}">Vendor Dashboard</a></li>-->
                    <!--        @elseif (auth()->user()->role === 'admin')-->
                    <!--            <li><a href="{{ route('admin.dashbaord') }}">Admin Dashboard</a></li>-->
                    <!--        @endif-->
                    <!--    @else-->
                    <!--        <li><a href="{{ route('login') }}">login</a></li>-->
                    <!--    @endif-->
                    <!--</ul>-->
                <!--<div class="relative_contect d-flex">-->
                <!--    <div class="wsus_menu_category_bar">-->
                <!--        <i class="far fa-bars"></i>-->
                <!--    </div>-->
                <!--    <ul class="wsus_menu_cat_item show_home toggle_menu">-->
                <!--        {{-- <li><a href="#"><i class="fas fa-star"></i> hot promotions</a></li> --}}-->

                <!--        @foreach ($categories as $category)-->
                <!--            <li><a class="{{ count($category->subCategories) > 0 ? 'wsus__droap_arrow' : '' }}"-->
                <!--                    href="{{ route('products.index', ['category' => $category->slug]) }}"><i-->
                <!--                        class="{{ $category->icon }}"></i> {{ $category->name }} </a>-->
                <!--                @if (count($category->subCategories) > 0)-->
                <!--                    <ul class="wsus_menu_cat_droapdown">-->
                <!--                        @foreach ($category->subCategories as $subCategory)-->
                <!--                            <li><a-->
                <!--                                    href="{{ route('products.index', ['subcategory' => $subCategory->slug]) }}">{{ $subCategory->name }}-->
                <!--                                    <i-->
                <!--                                        class="{{ count($subCategory->childCategories) > 0 ? 'fas fa-angle-right' : '' }}"></i></a>-->
                <!--                                @if (count($subCategory->childCategories) > 0)-->
                <!--                                    <ul class="wsus__sub_category">-->
                <!--                                        @foreach ($subCategory->childCategories as $childCategory)-->
                <!--                                            <li><a-->
                <!--                                                    href="{{ route('products.index', ['childcategory' => $childCategory->slug]) }}">{{ $childCategory->name }}</a>-->
                <!--                                            </li>-->
                <!--                                        @endforeach-->
                <!--                                    </ul>-->
                <!--                                @endif-->
                <!--                            </li>-->
                <!--                        @endforeach-->

                <!--                    </ul>-->
                <!--                @endif-->
                <!--            </li>-->
                <!--        @endforeach-->

                <!--        {{-- <li><a href="#"><i class="fal fa-gem"></i> View All Categories</a></li> --}}-->
                <!--    </ul>-->

                <!--    <ul class="wsus__menu_item">-->
                <!--        <li><a class="{{ setActive(['home']) }}" href="{{ url('/') }}">home</a></li>-->

                <!--        {{-- <li><a class="{{setActive(['vendor.index'])}}" href="{{route('vendor.index')}}">vendors</a></li> --}}-->
                <!--        <li><a class="{{ setActive(['flash-sale']) }}" href="{{ route('flash-sale') }}">flash Sale</a>-->
                <!--        </li>-->
                <!--        <li><a class="{{ setActive(['blog']) }}" href="{{ route('blog') }}">blog</a></li>-->
                <!--        <li><a class="{{ setActive(['about']) }}" href="{{ route('about') }}">about</a></li>-->
                <!--        <li><a class="{{ setActive(['contact']) }}" href="{{ route('contact') }}">contact</a></li>-->


                <!--    </ul>-->
                <!--    <ul class="wsus__menu_item wsus__menu_item_right">-->
                <!--        <li><a href="{{ route('product-traking.index') }}">track order</a></li>-->
                <!--        @if (auth()->check())-->
                <!--            @if (auth()->user()->role === 'user')-->
                <!--                <li><a href="{{ route('user.dashboard') }}">my account</a></li>-->
                <!--            @elseif (auth()->user()->role === 'vendor')-->
                <!--                <li><a href="{{ route('vendor.dashbaord') }}">Vendor Dashboard</a></li>-->
                <!--            @elseif (auth()->user()->role === 'admin')-->
                <!--                <li><a href="{{ route('admin.dashbaord') }}">Admin Dashboard</a></li>-->
                <!--            @endif-->
                <!--        @else-->
                <!--            <li><a href="{{ route('login') }}">login</a></li>-->
                <!--        @endif-->
                <!--    </ul>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</nav>


<section id="wsus__mobile_menu">
    <span class="wsus__mobile_menu_close"><i class="fal fa-times"></i></span>
    <ul class="wsus__mobile_menu_header_icon d-inline-flex">

        <li><a href="{{ route('user.wishlist.index') }}"><i class="fal fa-heart"></i><span id="wishlist_count">
                    @if (auth()->check())
                        {{ \App\Models\Wishlist::where('user_id', auth()->user()->id)->count() }}
                    @else
                        0
                    @endif
                </span></a></li>

        @if (auth()->check())
            @if (auth()->user()->role === 'user')
                <li><a href="{{ route('user.dashboard') }}"><i class="fal fa-user"></i></a></li>
            @elseif (auth()->user()->role === 'vendor')
                <li><a href="{{ route('vendor.dashbaord') }}"><i class="fal fa-user"></i></a></li>
            @elseif (auth()->user()->role === 'admin')
                <li><a href="{{ route('admin.dashbaord') }}"><i class="fal fa-user"></i></a></li>
            @endif
        @else
            <li><a href="{{ route('login') }}"><i class="fal fa-user"></i></a></li>
        @endif


    </ul>
    <form action="{{ route('products.index') }}">
        <input type="text" placeholder="Search..." name="search" value="{{ request()->search }}">
        <button type="submit"><i class="far fa-search"></i></button>
    </form>

    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home"
                role="tab" aria-controls="pills-home" aria-selected="true">Categories</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
                role="tab" aria-controls="pills-profile" aria-selected="false">main menu</button>
        </li>
    </ul>
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="wsus__mobile_menu_main_menu">
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <ul class="wsus_mobile_menu_category">
                        @foreach ($categories as $categoryItem)
                            <li>
                                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                                    class="{{ count($categoryItem->subCategories) > 0 ? 'accordion-button' : '' }} collapsed"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseThreew-{{ $loop->index }}" aria-expanded="false"
                                    aria-controls="flush-collapseThreew-{{ $loop->index }}"><i
                                        class="{{ $categoryItem->icon }}"></i> {{ $categoryItem->name }}</a>

                                @if (count($categoryItem->subCategories) > 0)
                                    <div id="flush-collapseThreew-{{ $loop->index }}"
                                        class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <ul>
                                                @foreach ($categoryItem->subCategories as $subCategoryItem)
                                                    <li><a href="{{ route('products.index', ['subcategory' => $subCategory->slug]) }}">{{ $subCategoryItem->name }}</a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
            <div class="wsus__mobile_menu_main_menu">
                <div class="accordion accordion-flush" id="accordionFlushExample2">
                    <ul>
                        <li><a href="{{ route('home') }}">home</a></li>

                        <li><a href="{{ route('vendor.index') }}">vendor</a></li>

                        <li><a href="{{ route('blog') }}">blog</a></li>
                        <li><a href="{{ route('about') }}">about us</a></li>
                        <li><a href="{{ route('contact') }}">contact</a></li>



                        <li><a href="{{ route('product-traking.index') }}">track order</a></li>
                        <li><a href="{{ route('flash-sale') }}">flash sale</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function(){
  // Optional: Add hover effects or additional functionality if needed
  $('.dropdown').hover(
    function() {
      $(this).find('.dropdown-content').stop(true, true).delay(200).fadeIn(500);
    },
    function() {
      $(this).find('.dropdown-content').stop(true, true).delay(200).fadeOut(500);
    }
  );
});

</script>
