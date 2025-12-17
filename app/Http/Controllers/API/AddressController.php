<?php

namespace App\Http\Controllers\API;

use App\Models\Address;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AddressController extends Controller
{
    public function index()
    {
        return response()->json(Address::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'address'     => 'required|string',
            'apartment'   => 'nullable|string',
            'city'        => 'required|string',
            'state'       => 'required|string',
            'zip'         => 'required|string',
        ]);

        $address = Address::create($validated);

        return response()->json($address, 201);
    }

    public function show($id)
    {
        return response()->json(Address::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $address = Address::findOrFail($id);

        $address->update($request->only([
            'address', 'apartment', 'city', 'state', 'zip'
        ]));

        return response()->json($address);
    }

    public function destroy($id)
    {
        Address::findOrFail($id)->delete();

        return response()->json(['message' => 'Address deleted successfully']);
    }
}
