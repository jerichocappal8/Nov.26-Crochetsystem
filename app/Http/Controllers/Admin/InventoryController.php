<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\ProductImage;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /** Edit to add fixed options in the dropdown. */
    private const DEFAULT_CATEGORIES = [
        'Apparel','Accessories','Cards','Bundles','Home','Toys','Keychains',
        'Bouquets','Flowers','Seasonal','Sale','Special','Others'
    ];

    /**
     * Default color palette (name => hex).
     * Used for the UI palette when creating/editing products.
     */
    private const DEFAULT_COLORS = [
        'Red'     => '#ff4d4f',
        'Blue'    => '#2f86f6',
        'Green'   => '#38b000',
        'Beige'   => '#f5e6d3',
        'Black'   => '#111827',
        'White'   => '#ffffff',
        'Pink'    => '#ffb6c1',
        'Yellow'  => '#ffd166',
        'Purple'  => '#7c3aed',
        'Gray'    => '#6b7280',
    ];

    public function index(Request $req)
    {
        $q = trim((string) $req->get('q',''));

        $items = Product::with('inventory')
            ->when($q, fn($qq) => $qq->where(function ($w) use ($q) {
                $w->where('name','like',"%$q%")
                  ->orWhere('sku','like',"%$q%");
            }))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.inventory.index', compact('items','q'));
    }

    public function create()
    {
        $product = new Product();
        $product->loadMissing('inventory');

        $categories = $this->categories();
        $colors     = $this->colors();

        return view('admin.inventory.create', compact('product','categories','colors'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'                 => ['required','string','max:255'],
            'sku'                  => ['nullable','string','max:64','unique:products,sku'],
            'category'             => ['nullable','string','max:120'],
            'description'          => ['nullable','string'],
            'price'                => ['required','numeric','min:0'],
            'stock_level'          => ['required','integer','min:0'],

            // general images (non-color specific)
            'images'               => ['nullable','array'],
            'images.*'             => ['image','mimes:jpg,jpeg,png,gif,webp','max:5120'],
            'image'                => ['nullable','image','mimes:jpg,jpeg,png,gif,webp','max:4096'],

            // available color names
            'available_colors'     => ['nullable','array'],
            'available_colors.*'   => ['string','max:64'],

            // per-color uploads: color_images[ColorName][]
            'color_images'         => ['nullable','array'],
            'color_images.*'       => ['array'],
            'color_images.*.*'     => ['image','mimes:jpg,jpeg,png,gif,webp','max:5120'],
        ]);

        // payload for products table
        $payload = [
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'image_url'   => null,
            'category'    => $data['category'] ?? null,
            'price_cents' => (int) round($data['price'] * 100),
            'sku'         => $data['sku'] ?? null,
        ];

        if (Schema::hasColumn('products', 'available_colors')) {
            $payload['available_colors'] = $data['available_colors'] ?? null;
        }

        $product = Product::create($payload);

        // inventory row
        Inventory::create([
            'product_id'  => $product->id,
            'stock_level' => (int) $data['stock_level'],
            'status'      => $this->statusFromStock((int) $data['stock_level']),
        ]);

        // general images[]
        if ($r->hasFile('images')) {
            $first = true;
            foreach ($r->file('images') as $file) {
                $path = $file->store('products','public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path'       => $path,
                    'is_primary' => $first,
                    'color_id'   => null,
                ]);
                $first = false;
            }
        }

        // legacy single image
        if ($r->hasFile('image')) {
            $path = $r->file('image')->store('products','public');
            ProductImage::create([
                'product_id' => $product->id,
                'path'       => $path,
                'is_primary' => !$product->images()->exists(),
                'color_id'   => null,
            ]);
        }

        // sync colors (names -> Color table + pivot)
        $this->syncProductColors($product, $data['available_colors'] ?? null);

        // per-color images (for create: just adds)
        $this->handleColorImages($product, $r->file('color_images', []));

        return redirect()->route('admin.inventory.index');
    }

    // route-model binds {inventory} -> Product
    public function edit(Product $inventory)
    {
        $product = $inventory->load('inventory','images','colors');

        $categories = $this->categories();
        $colors     = $this->colors();

        return view('admin.inventory.edit', compact('product','categories','colors'));
    }

    public function update(Request $r, Product $inventory)
    {
        $product = $inventory;

        $data = $r->validate([
            'name'                 => ['required','string','max:255'],
            'sku'                  => ['nullable','string','max:64', Rule::unique('products','sku')->ignore($product->id)],
            'category'             => ['nullable','string','max:120'],
            'description'          => ['nullable','string'],
            'price'                => ['required','numeric','min:0'],
            'stock_level'          => ['required','integer','min:0'],

            // general images
            'images'               => ['nullable','array'],
            'images.*'             => ['image','mimes:jpg,jpeg,png,gif,webp','max:5120'],
            'image'                => ['nullable','image','mimes:jpg,jpeg,png,gif,webp','max:4096'],

            'primary_image_id'     => ['nullable','integer','exists:product_images,id'],
            'remove_image'         => ['nullable','boolean'],

            'available_colors'     => ['nullable','array'],
            'available_colors.*'   => ['string','max:64'],

            // per-color uploads
            'color_images'         => ['nullable','array'],
            'color_images.*'       => ['array'],
            'color_images.*.*'     => ['image','mimes:jpg,jpeg,png,gif,webp','max:5120'],
        ]);

        // remove legacy image_url if requested
        if ($r->boolean('remove_image')) {
            if ($product->image_url) {
                Storage::disk('public')->delete($product->image_url);
            }
            $product->image_url = null;
        }

        // payload
        $updatePayload = [
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'category'    => $data['category'] ?? null,
            'price_cents' => (int) round($data['price'] * 100),
            'sku'         => $data['sku'] ?? null,
        ];

        if (Schema::hasColumn('products', 'available_colors')) {
            $updatePayload['available_colors'] = $data['available_colors'] ?? null;
        }

        $product->fill($updatePayload)->save();

        // inventory row
        $product->inventory()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'stock_level' => (int) $data['stock_level'],
                'status'      => $this->statusFromStock((int) $data['stock_level']),
            ]
        );

        // newly uploaded general images
        if ($r->hasFile('images')) {
            foreach ($r->file('images') as $file) {
                $path = $file->store('products','public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path'       => $path,
                    'is_primary' => false,
                    'color_id'   => null,
                ]);
            }
        }

        // legacy single image
        if ($r->hasFile('image')) {
            $path = $r->file('image')->store('products','public');
            ProductImage::create([
                'product_id' => $product->id,
                'path'       => $path,
                'is_primary' => false,
                'color_id'   => null,
            ]);
        }

        // per-color images
        // IMPORTANT: this will REPLACE existing images for that color if new ones are uploaded
        $this->handleColorImages($product, $r->file('color_images', []));

        // set chosen existing image as primary
        if (!empty($data['primary_image_id'])) {
            $img = ProductImage::where('id', $data['primary_image_id'])
                ->where('product_id', $product->id)
                ->first();

            if ($img) {
                ProductImage::where('product_id', $product->id)
                    ->update(['is_primary' => false]);
                $img->update(['is_primary' => true]);
            }
        }

        // sync colors after everything
        $this->syncProductColors($product, $data['available_colors'] ?? null);

        return redirect()->route('admin.inventory.index');
    }

    public function destroy(Product $inventory)
    {
        if ($inventory->image_url) {
            Storage::disk('public')->delete($inventory->image_url);
        }

        foreach ($inventory->images as $img) {
            if ($img->path) {
                Storage::disk('public')->delete($img->path);
            }
        }

        $inventory->delete();

        return redirect()->route('admin.inventory.index');
    }

    /**
     * Delete an individual product image (use this from the edit view).
     */
    public function destroyImage(ProductImage $image)
    {
        if ($image->path) {
            Storage::disk('public')->delete($image->path);
        }

        $productId  = $image->product_id;
        $wasPrimary = $image->is_primary;

        $image->delete();

        if ($wasPrimary) {
            $replacement = ProductImage::where('product_id', $productId)->first();
            if ($replacement) {
                $replacement->update(['is_primary' => true]);
            }
        }

        return redirect()->back();
    }

    /**
     * Sync submitted color NAMES to the color_product pivot.
     * Creates missing colors (using DEFAULT_COLORS hex when available), then syncs by id.
     */
    private function syncProductColors(Product $product, ?array $submittedNames): void
    {
        if (empty($submittedNames) || !is_array($submittedNames)) {
            $product->colors()->sync([]);
            return;
        }

        $submitted = collect($submittedNames)
            ->map(fn($v) => trim((string)$v))
            ->filter()
            ->unique(fn($v) => mb_strtolower($v))
            ->values();

        if ($submitted->isEmpty()) {
            $product->colors()->sync([]);
            return;
        }

        $lowerNames = $submitted->map(fn($n) => mb_strtolower($n))->all();

        $existingRows = Color::whereIn(DB::raw('LOWER(name)'), $lowerNames)->get();
        $existing     = $existingRows->keyBy(fn($c) => mb_strtolower($c->name));

        $colorIds = [];

        foreach ($submitted as $name) {
            $key = mb_strtolower($name);

            if (isset($existing[$key])) {
                $colorIds[] = $existing[$key]->id;
                continue;
            }

            $hex = null;
            foreach (self::DEFAULT_COLORS as $dname => $dhex) {
                if (mb_strtolower($dname) === $key) {
                    $hex = $dhex;
                    break;
                }
            }

            $new = Color::create(['name' => $name, 'hex' => $hex]);
            $colorIds[]  = $new->id;
            $existing[$key] = $new;
        }

        $product->colors()->sync($colorIds);
    }

    /**
     * Save images from color_images[ColorName][] into product_images
     * with the proper color_id.
     *
     * On UPDATE:
     *  - If the user uploads new files for a color (e.g. Red),
     *    all existing ProductImage rows for that (product, color) are deleted
     *    first, then the new ones are inserted.
     *  - Colors that have no new uploads are left untouched.
     */
    private function handleColorImages(Product $product, array $colorFiles): void
    {
        if (empty($colorFiles)) {
            return;
        }

        // preload colors attached to this product
        $product->loadMissing('colors');
        $attached = $product->colors->keyBy(
            fn($c) => mb_strtolower(trim($c->name))
        );

        foreach ($colorFiles as $colorName => $files) {
            if (!is_array($files)) {
                continue;
            }

            $nameTrimmed = trim((string)$colorName);
            if ($nameTrimmed === '') {
                continue;
            }

            $key = mb_strtolower($nameTrimmed);

            // try attached color first
            $colorModel = $attached[$key] ?? null;

            // if not attached, either existing Color row or new one
            if (!$colorModel) {
                $hex = null;
                foreach (self::DEFAULT_COLORS as $dname => $dhex) {
                    if (mb_strtolower($dname) === $key) {
                        $hex = $dhex;
                        break;
                    }
                }

                $colorModel = Color::firstOrCreate(
                    ['name' => $nameTrimmed],
                    ['hex'  => $hex]
                );

                // make sure pivot has it too
                $product->colors()->syncWithoutDetaching([$colorModel->id]);
            }

            // REPLACE existing images for this product+color
            $existingImages = ProductImage::where('product_id', $product->id)
                ->where('color_id', $colorModel->id)
                ->get();

            foreach ($existingImages as $img) {
                if ($img->path && Storage::disk('public')->exists($img->path)) {
                    Storage::disk('public')->delete($img->path);
                }
                $img->delete();
            }

            // add new images
            foreach ($files as $file) {
                if (!$file) {
                    continue;
                }

                $path = $file->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'path'       => $path,
                    'is_primary' => false,
                    'color_id'   => $colorModel->id,
                ]);
            }
        }
    }

    private function statusFromStock(int $stock): string
    {
        return $stock <= 0 ? 'out_of_stock'
             : ($stock < 10 ? 'low' : 'in_stock');
    }

    /** Merge fixed list with DB categories, dedup case-insensitively, sort. */
    private function categories(): array
    {
        $db = Product::whereNotNull('category')->pluck('category')->toArray();

        return collect(self::DEFAULT_CATEGORIES)
            ->merge($db)
            ->filter(fn($c) => trim((string)$c) !== '')
            ->map(fn($c) => trim((string)$c))
            ->unique(fn($c) => mb_strtolower($c))
            ->sort()
            ->values()
            ->all();
    }

    /**
     * Return a list of colors (name => hex) for the view.
     */
    private function colors(): array
    {
        return self::DEFAULT_COLORS;
    }
}
