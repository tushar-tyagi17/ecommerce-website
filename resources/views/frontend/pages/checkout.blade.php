@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Checkout
@endsection



@section('content')
    <!--============================
        BREADCRUMB START
    ==============================-->
    <section id="wsus__breadcrumb">
        <div class="wsus_breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h4>check out</h4>
                        <ul>
                            <li><a href="{{route('home')}}">home</a></li>
                            <li><a href="javascript:;">check out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        BREADCRUMB END
    ==============================-->


    <!--============================
        CHECK OUT PAGE START
    ==============================-->
    <section id="wsus__cart_view">
        <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-7">
                        <div class="wsus__check_form">
                            <div class="d-flex">
                                <h5>Shipping Details </h5>
                            <a href="javascript:;" style="margin-left:auto;" class="common_btn" data-bs-toggle="modal" data-bs-target="#exampleModal">add
                                new address</a>
                            </div>

                            <div class="row">
                                @foreach ($addresses as $address)
                                <div class="col-xl-6">
                                    <div class="wsus__checkout_single_address">
                                        <div class="form-check">
                                            <input class="form-check-input shipping_address" data-id="{{$address->id}}" type="radio" name="flexRadioDefault"
                                                id="flexRadioDefault1">
                                            <label class="form-check-label" for="flexRadioDefault1">
                                                Select Address
                                            </label>
                                        </div>
                                        <ul>
                                            <li><span>Name :</span> {{$address->name}}</li>
                                            <li><span>Phone :</span> {{$address->phone}}</li>
                                            <li><span>Email :</span> {{$address->email}}</li>
                                            <li><span>Country :</span> {{$address->country}}</li>
                                            <li><span>City :</span> {{$address->city}}</li>
                                            <li><span>Zip Code :</span> {{$address->zip}}</li>
                                            <li><span>Address :</span> {{$address->address}}</li>
                                        </ul>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                        </div>
                         <div class="wsus__check_form mt-5">
                            <div class="d-flex my-3">
                                <h5>Now Choose Delivery Date & Time</h5>
                            </div>
                            <div class="col-md-12">
                                        <div class="wsus__check_single_form">
                                            <input type="date" placeholder="Delivery Date *" name="delivery_date" id="delivery_date" value="{{old('delivery_date')}}">
                                        </div>
                                        <div class="wsus__check_single_form">
                                             <div class="form-check">
                                                 <label class="form-check-label" for="delivery_morning_type">
                                                Morning Delivery Rs. 200 (7:00 to 9:00)
                                            </label>
                                            <input class="form-check-input delivery_type" value="morning_delivery" type="radio" name="shipping_type"
                                                id="delivery_morning_type">
                                        </div>
                                        <hr>
                                         <div class="form-check">
                                                 <label class="form-check-label" for="standerd_morning_type">
                                                Standerd Delivery
                                            </label>
                                          
                                             <input class="form-check-input delivery_type" value="standerd_delivery" type="radio" name="shipping_type"
                                            id="standerd_morning_type">
                                        </div>
                                        <hr>
                                         <div class="form-check">
                                                 <label class="form-check-label" for="midnight_morning_type">
                                                Midnight Delivery Rs. 250 (21:00 to 23:00)
                                            </label>
                                          
                                             <input class="form-check-input delivery_type" value="midnight_delivery" type="radio" name="shipping_type"
                                            id="midnight_morning_type">
                                            
                                        </div>
                                         <hr>
                                         <div class="form-check">
                                             <label class="form-check-label" for="flexRadioDefault1">
                                              Your Message
                                            </label>
                                            <textarea class="form-control"></textarea>
                                        </div>
                                        </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="wsus__order_details" id="sticky_sidebar">
                            <p class="wsus__product">shipping Methods</p>
                            @foreach ($shippingMethods as $method)
                                <div class="form-check">
                                    <input class="form-check-input shipping_method" type="radio" name="exampleRadios" id="shipping_method_{{$method->id}}"
                                        value="{{$method->id}}" data-id="{{$method->cost}}">
                                    <label class="form-check-label" for="shipping_method_{{$method->id}}">
                                        {{$method->name}}
                                        @if(strtolower($method->name) == 'morning delivery')
                                            <span>cost: ({{$settings->currency_icon}}200) <b>7:00 to 9:00</b></span>
                                        @elseif(strtolower($method->name) == 'midnight delivery')
                                            <span>cost: ({{$settings->currency_icon}}{{$method->cost}}) <b>21:00 to 23:00</b></span>
                                        @else
                                            <span>cost: ({{$settings->currency_icon}}{{$method->cost}})</span>
                                        @endif
                                    </label>
                                </div>
                            @endforeach

                            <div class="wsus__order_details_summery">
                                <p>subtotal: <span id="subtotal" data-id="{{getCartTotal()}}">{{$settings->currency_icon}}{{getCartTotal()}}</span></p>
                                <p>shipping fee(+): <span id="shipping_fee">{{$settings->currency_icon}}0</span></p>
                                <p>coupon(-): <span>{{$settings->currency_icon}}{{getCartDiscount()}}</span></p>
                                <p><b>total:</b> <span><b id="total_amount" data-id="{{getMainCartTotal()}}">{{$settings->currency_icon}}{{getMainCartTotal()}}</b></span></p>
                            </div>
                            <div class="terms_area">
                                <div class="form-check">
                                    <input class="form-check-input agree_term" type="checkbox" value="" id="flexCheckChecked3"
                                        checked>
                                    <label class="form-check-label" for="flexCheckChecked3">
                                        I have read and agree to the website <a href="#">terms and conditions *</a>
                                    </label>
                                </div>
                            </div>
                            <form action="" id="checkOutForm">
                                <input type="hidden" name="shipping_method_id" value="1" id="">
                                <input type="hidden" name="shipping_address_id" id="shipping_address_id">
                                 <input type="hidden" name="deliver_date"  id="deliver_date_form">
                                  <input type="hidden" name="deliver_time"  id="deliver_time_form">
                                <input type="hidden" name="deliver_message" id="deliver_message_form">

                            </form>
                            <a href="" id="submitCheckoutForm" class="common_btn">Place Order</a>
                        </div>
                    </div>
                </div>
        </div>
    </section>
    

    
    

    <div class="wsus__popup_address">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">add new address</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="wsus__check_form p-3">
                            <form action="{{route('user.checkout.address.create')}}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="Name *" name="name" value="{{old('name')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="Phone *" name="phone" value="{{old('phone')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="email" placeholder="Email *" name="email" value="{{old('email')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <select class="select_2" name="country">
                                                <option value="">Country / Region *</option>
                                                @foreach (config('settings.country_list') as $key => $county)
                                                    <option {{$county === old('country') ? 'selected' : ''}} value="{{$county}}">{{$county}}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="State *" name="state" value="{{old('state')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="Town / City *" name="city" id="address_city" value="{{old('city')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="Zip *" name="zip" id="address_zip" autocomplete="off" value="{{old('zip')}}">
                                            <div id="zip_suggestions" style="position:relative;z-index:1000;"></div>
                                            <div id="zip_share_codes" style="position:relative;z-index:999;margin-top:2px;"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="Address *" name="address" value="{{old('address')}}">
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__check_single_form">
                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--============================
        CHECK OUT PAGE END
    ==============================-->
@endsection

@push('scripts')
<script>
// --- ZIP Autocomplete & Share Code for Add Address Modal ---
$(document).ready(function () {
    var pincodesData = [];
    // Load pincodes.json on modal open (and on first input if needed)
    function ensurePincodeDataLoaded(callback) {
        if (pincodesData.length === 0) {
            $.getJSON('/pincodes.json', function (data) {
                pincodesData = data;
                if (typeof callback === 'function') callback();
            });
        } else {
            if (typeof callback === 'function') callback();
        }
    }
    $('#exampleModal').on('show.bs.modal', function () {
        ensurePincodeDataLoaded();
    });
    // Autocomplete logic + share code display
    $(document).on('input', '#address_zip', function () {
        var val = $(this).val();
        var $suggest = $('#zip_suggestions');
        var $share = $('#zip_share_codes');
        $suggest.empty();
        $share.empty();
        ensurePincodeDataLoaded(function() {
            if (val.length >= 3 && pincodesData.length) {
                var matches = pincodesData.filter(function (item) {
                    return item.pincode.startsWith(val);
                });
                if (matches.length) {
                    // Styled suggestion box (not dropdown, not clickable)
                    var suggestionBox = $('<div style="background:#fff;border:1px solid #ced4da;border-radius:4px;padding:6px 10px;font-size:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);margin-top:2px;max-height:180px;overflow:auto;"></div>');
                    matches.slice(0, 10).forEach(function (item) {
                        suggestionBox.append('<div style="padding:2px 0;color:#333;">'+item.pincode+' - '+item.city+'</div>');
                    });
                    $share.append(suggestionBox);
                }
            }
        });
    });
    // Hide suggestions on blur
    $(document).on('blur', '#address_zip', function () {
        setTimeout(function(){ $('#zip_suggestions').empty(); }, 200);
    });
    // If user types a full pincode, auto-fill city if found
    $(document).on('change', '#address_zip', function () {
        var val = $(this).val();
        var found = pincodesData.find(function (item) { return item.pincode === val; });
        if (found) {
            $('#address_city').val(found.city);
        }
    });

    // ...existing code...
    // Always auto-select Morning Delivery (if available) on page load, after address, and after delivery date change
    function autoSelectMorningDelivery() {
        var morningRadio = $(".delivery_type[value='morning_delivery']:visible:enabled");
        if(morningRadio.length) {
            morningRadio.prop('checked', true).trigger('change');
        } else {
            // If not available, select first visible and enabled delivery type
            var firstVisible = $('.delivery_type:visible:enabled').first();
            if(firstVisible.length) {
                firstVisible.prop('checked', true).trigger('change');
            }
        }
    }
    // On page load
    autoSelectMorningDelivery();
    // After address selection (AJAX refresh)
    $('.shipping_address').on('click', function () {
        setTimeout(function() {
            autoSelectMorningDelivery();
        }, 400);
    });
    // After delivery date change
    $('#delivery_date').on('change', function() {
        setTimeout(function() {
            autoSelectMorningDelivery();
        }, 100);
    });
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Initial state
    $('.shipping_method').prop('disabled', true);
    $('input[type="radio"]').prop('checked', false);
    $('#shipping_method_id').val("");
    $('#shipping_address_id').val("");

    // Change event for shipping type
    $('input[name="shipping_type"]').change(function () {
        let selectedValue = $(this).val();
        // Always use subtotal as base for calculation
        let baseTotal = parseFloat($('#subtotal').data('id'));
        let shippingFee = 0;
        let totalAmount = 0;

        // Only one delivery type can be selected at a time (HTML radio ensures this)
        // Enable and select only the relevant shipping method
        $('.shipping_method').prop('checked', false);
        if (selectedValue === "morning_delivery") {
            $('.shipping_method').each(function () {
                if (parseFloat($(this).data('id')) == 200) {
                $(this).prop('checked', true).trigger('change');
                    $(this).prop('disabled', false);
                    shippingFee = 200; // Always use 200 for morning delivery
                    totalAmount = baseTotal + shippingFee;
                    $('#shipping_method_id').val($(this).val());
                } else {
                    $(this).prop('disabled', true);
                }
            });
        } else if (selectedValue === "standerd_delivery") {
            $('.shipping_method').each(function () {
                if (parseFloat($(this).data('id')) == 0) {
                    $(this).prop('checked', true);
                    $(this).prop('disabled', false);
                    shippingFee = 0;
                    totalAmount = baseTotal + shippingFee;
                    $('#shipping_method_id').val($(this).val());
                } else {
                    $(this).prop('disabled', true);
                }
            });
        } else if (selectedValue === "midnight_delivery") {
            $('.shipping_method').each(function () {
                if (parseFloat($(this).data('id')) == 250) {
                    $(this).prop('checked', true);
                    $(this).prop('disabled', false);
                    shippingFee = 250;
                    totalAmount = baseTotal + shippingFee;
                    $('#shipping_method_id').val($(this).val());
                } else {
                    $(this).prop('disabled', true);
                }
            });
        } else {
            // If nothing selected, do not change shipping methods
            return;
        }

        // Update shipping method and total amount
        var checkedShipping = $('.shipping_method:checked');
        if (checkedShipping.length) {
            $('#shipping_method_id').val(checkedShipping.val());
        }
        $('#shipping_fee').text("{{$settings->currency_icon}}" + shippingFee);
        $('#total_amount').text("{{$settings->currency_icon}}" + totalAmount);
    });


    // Select shipping address and update delivery types via AJAX
    $('.shipping_address').on('click', function () {
        var addressId = $(this).data('id');
        $('#shipping_address_id').val(addressId);
        // Do NOT change shipping method or delivery type here

        // AJAX: Get delivery types for this address
        $.ajax({
            url: '/get-delivery-types',
            method: 'POST',
            data: { address_id: addressId },
            success: function(response) {
                // Hide all delivery type options first
                $('.delivery_type').closest('.form-check').hide();
                // Show only those returned by server
                if(Array.isArray(response)) {
                    response.forEach(function(type) {
                        $(".delivery_type[value='"+type+"']").closest('.form-check').show();
                    });
                }
                // Do not auto-select delivery type here
            },
            error: function() {
                // On error, show all delivery types
                $('.delivery_type').closest('.form-check').show();
            }
        });
    });
    // (Handled above by autoSelectMorningDelivery)

    // When a shipping method is changed manually, only the selected one is enabled
    $('.shipping_method').on('change', function(){
        $('.shipping_method').each(function(){
            if($(this).is(':checked')){
                $(this).prop('disabled', false);
            } else {
                $(this).prop('disabled', true);
            }
        });
    });

    // Submit checkout form
    $('#submitCheckoutForm').on('click', function (e) {
        e.preventDefault();

        // Validate required fields
        if ($('#shipping_method_id').val() == "") {
            toastr.error('Shipping method is required');
        } else if ($('#shipping_address_id').val() == "") {
            toastr.error('Shipping address is required');
        } else if (!$('.agree_term').prop('checked')) {
            toastr.error('You have to agree to the website terms and conditions');
        } else if ($('#deliver_message').val() == "") {
            toastr.error('You must send a message for the delivery boy');
        } else if ($('#delivery_date').val() == "") {
            toastr.error('Please select a delivery date');
        } else if (!$('.delivery_type').is(':checked')) {
            toastr.error('Please select a delivery type');
        } else {
            // Submit the form via AJAX
            $.ajax({
                url: "{{ route('user.checkout.form-submit') }}",
                method: 'POST',
                data: $('#checkOutForm').serialize(),
                beforeSend: function () {
                    $('#submitCheckoutForm').html('<i class="fas fa-spinner fa-spin fa-1x"></i>')
                },
                success: function (data) {
                    if (data.status === 'success') {
                        $('#submitCheckoutForm').text('Place Order');
                        window.location.href = data.redirect_url;
                    }
                },
                error: function (data) {
                    console.log(data);
                }
            })
        }
    });

    // Add delivery time selection for standard delivery
    $('.delivery_type').change(function () {
        if ($(this).val() === 'standerd_delivery') {
            if ($('#delivery_time_append').length === 0) {
                $(this).parent().after('<div id="delivery_time_append" class="mt-1"><label class="label" for="delivery_select">Select Delivery Time</label><select id="delivery_select" class="form-control"><option value="9:00 to 12:00">9:00 to 12:00</option><option value="12:00 to 15:00">12:00 to 15:00</option><option value="15:00 to 18:00">15:00 to 18:00</option><option value="18:00 to 21:00">18:00 to 21:00</option></select></div>');
            }
        } else {
            $('#delivery_time_append').remove();
        }
    });

    // Set delivery time based on shipping type
    $('input[name="shipping_type"]').change(function () {
        var selectedValue = $(this).val();
        var delivery_date = $('#delivery_date').val();
        $('#deliver_date_form').val(delivery_date);

        if (selectedValue === "morning_delivery") {
            $('#deliver_time_form').val('7:00 to 9:00');
        } else if (selectedValue === "standerd_delivery") {
            var timeforDelivery = $('#delivery_select').val();
            $('#deliver_time_form').val(timeforDelivery);
        } else if (selectedValue === "midnight_delivery") {
            $('#deliver_time_form').val('21:00 to 23:00');
        }
    });

    // Set minimum date for delivery date input
    const today = new Date().toISOString().split('T')[0];
    $('#delivery_date').attr('min', today);
});

</script>
@endpush
