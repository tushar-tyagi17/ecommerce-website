<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ShippingRule;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckOutController extends Controller
{
    public function index()
    {
        $addresses = UserAddress::where('user_id', Auth::user()->id)->get();
        $shippingMethods = ShippingRule::where('status', 1)->get();
        return view('frontend.pages.checkout', compact('addresses', 'shippingMethods'));
    }

    public function createAddress(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:200'],
            'phone' => ['required', 'max:200'],
            'email' => ['required', 'email'],
            'country' => ['required', 'max:200'],
            'state' => ['required', 'max:200'],
            'city' => ['required', 'max:200'],
            'zip' => ['required', 'max:200'],
            'address' => ['required', 'max:200']
        ]);

        $address = new UserAddress();
        $address->user_id = Auth::user()->id;
        $address->name = $request->name;
        $address->phone = $request->phone;
        $address->email = $request->email;
        $address->country = $request->country;
        $address->state = $request->state;
        $address->city = $request->city;
        $address->zip = $request->zip;
        $address->address = $request->address;
        $address->save();

        toastr('Address created successfully!', 'success', 'Success');

        return redirect()->back();
    }

    public function checkOutFormSubmit(Request $request)
    {
        $request->validate([
            'shipping_method_id' => ['required', 'integer'],
            'shipping_address_id' => ['required', 'integer'],
            'deliver_date' => ['required'],
            'deliver_time' => ['required'],
        ]);

        $shippingMethod = ShippingRule::findOrFail($request->shipping_method_id);
        if ($shippingMethod) {
            Session::put('shipping_method', [
                'id' => $shippingMethod->id,
                'name' => $shippingMethod->name,
                'type' => $shippingMethod->type,
                'cost' => $shippingMethod->cost,
                'deliver_date' => $request->deliver_date,
                'deliver_time' => $request->deliver_time,
                'deliver_message' => $request->deliver_message,
            ]);
        }

        $address = UserAddress::findOrFail($request->shipping_address_id)->toArray();
        if ($address) {
            Session::put('address', $address);
        }

        return response(['status' => 'success', 'redirect_url' => route('user.payment')]);
    }

    /**
     * ✅ Get delivery types based on address
     */
    public function getDeliveryTypes(Request $request)
    {
        // Example: address id lena (agar bheja gaya ho)
        $addressId = $request->input('address_id');

        // Example static response (baad me database se bhi fetch kar sakte ho)
        $deliveryTypes = [
            ['id' => 1, 'name' => 'Standard Delivery'],
            ['id' => 2, 'name' => 'Express Delivery'],
            ['id' => 3, 'name' => 'Midnight Delivery'],
        ];

        // Agar GET request hai to JSON me return karega
        if ($request->isMethod('get')) {
            return response()->json($deliveryTypes);
        }

        // Agar POST request hai to bhi JSON return karega
        return response()->json([
            'status' => 'success',
            'data'   => $deliveryTypes
        ]);
    }
}
