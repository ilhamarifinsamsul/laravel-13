<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View ;

class ProductController extends Controller
{
    /**
     * Summary of index
     *
     * @return View
     */
    public function index() : View{
        // get all products
        $products = Product::latest()->paginate(10);

        // render view with products
        return view('products.index', compact('products'));
    }

    /**
     * create
     *
     * @return View
     */
    public function create() : View {
        return view('products.create');

    }

    /**
     * store
     *
     * @param mixed $request
     * @return RedirectResponse
     */
    public function store(Request $request, $id) : RedirectResponse {
        // validasi form
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
        ]);

        // upload image
        $image = $request->file('image');
        $image->storeAs('products', $image->hashName(), 'public');

        // create product
        Product::create([
            'image' => $image->hashName(),
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        // redirect to products index
        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    /**
     * show
     *
     * @param mixed $id
     * @return  View
     */

    public function show(string $id){
        // get product by ID
        $product = Product::findOrFail($id);

        // render view with product
        return view('products.show', compact('product'));
    }

    /**
     * edit
     *
     * @param mixed $id
     * @return View
     */
    public function edit(string $id) : View {
        // get product by ID
        $product = Product::findOrFail($id);

        // render view with product
        return view('products.edit', compact('product'));
    }

    /**
     * update
     *
     * @param mixed $request
     * @param mixed $id
     * @return RedirectResponse
     */
    public function update(Request $request, string $id) : RedirectResponse {
        // validasi form
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
        ]);

        // get product by ID
        $product = Product::findOrFail($id);

        // check if image is uploaded
        if ($request->hasFile('image')) {
            // delete image lama
            Storage::disk('public')->delete('products/'.$product->image);

            // upload new image
            $newImage = $request->file('image');
            $newImage->storeAs('products', $newImage->hashName(), 'public');

            // update product with new image
            $product->update([
                'image'         => $newImage->hashName(),
                'title'         => $request->title,
                'description'   => $request->description,
                'price'         => $request->price,
                'stock'         => $request->stock
            ]);
        } else {
            // update product without image
            $product->update([
                'title'         => $request->title,
                'description'   => $request->description,
                'price'         => $request->price,
                'stock'         => $request->stock
            ]);
        }


        // redirect to products index
        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }

    /**
     * destroy
     *
     * @param mixed $id
     * @return RedirectResponse
     */

    public function destroy($id): RedirectResponse {
        // get product by ID
        $product = Product::findOrFail($id);

        // delete image
        Storage::disk('public')->delete('products/'.$product->image);

        // delete product
        $product->delete();

        // return to index
        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }

}
