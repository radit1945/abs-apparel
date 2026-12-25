<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // SEMUA DATA DISATUKAN KE 1 HALAMAN INDEX
    public function index(Request $request)
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        $search = trim((string) $request->input('search', ''));
        $statusFilter = trim((string) $request->input('status', ''));

        if ($statusFilter !== '' && !in_array($statusFilter, Order::STATUSES, true)) {
            $statusFilter = '';
        }

        // Statistik KPI global (tidak ikut mengecil saat search/filter aktif)
        $allOrders = Order::select('status')->get();
        $stats = [
            'total_orders' => $allOrders->count(),
            'waiting_dp'   => $allOrders->filter(fn ($o) => ($o->status ?? Order::STATUS_WAITING_DP) === Order::STATUS_WAITING_DP)->count(),
            'processing'   => $allOrders->filter(fn ($o) => $o->status === Order::STATUS_PROCESSING)->count(),
            'completed'    => $allOrders->filter(fn ($o) => $o->status === Order::STATUS_COMPLETED)->count(),
            'products'     => $products->count(),
        ];

        $orders = Order::when($search !== '', function ($query) use ($search) {
            return $query->where(function ($subQuery) use ($search) {
                $subQuery->where('order_number', 'LIKE', "%{$search}%")
                    ->orWhere('customer_name', 'LIKE', "%{$search}%")
                    ->orWhere('customer_phone', 'LIKE', "%{$search}%");
            });
        })->when($statusFilter !== '', function ($query) use ($statusFilter) {
            if ($statusFilter === Order::STATUS_WAITING_DP) {
                return $query->where(function ($subQuery) use ($statusFilter) {
                    $subQuery->where('status', $statusFilter)->orWhereNull('status');
                });
            }
            return $query->where('status', $statusFilter);
        })->orderBy('created_at', 'desc')->get();

        $statuses = Order::STATUSES;
        $productionSteps = Order::PRODUCTION_STEPS;
        $categories = Product::CATEGORIES;
        $currentHeroBanner = Setting::where('key', 'hero_banner')->value('value') ?: 'hero_banner_1790086801.jpg';

        return view('admin.index', compact(
            'products',
            'orders',
            'search',
            'statusFilter',
            'stats',
            'statuses',
            'productionSteps',
            'categories',
            'currentHeroBanner'
        ));
    }

    // Tampilkan Form Tambah Pesanan Baru
    public function createOrder()
    {
        $statuses = Order::STATUSES;
        $productionSteps = Order::PRODUCTION_STEPS;

        return view('admin.create_order', compact('statuses', 'productionSteps'));
    }

    // Simpan Data Pesanan Baru ke Database
    public function storeOrder(Request $request)
    {
        $request->merge([
            'order_number'   => trim((string) $request->input('order_number', '')),
            'customer_name'  => trim((string) $request->input('customer_name', '')),
            'customer_phone' => trim((string) $request->input('customer_phone', '')),
        ]);

        $validated = $request->validate([
            'order_number'    => 'required|string|max:100|unique:orders,order_number',
            'customer_name'   => 'required|string|max:150',
            'customer_phone'  => 'nullable|string|max:30',
            'total_price'     => 'nullable|integer|min:0',
            'status'          => ['required', Rule::in(Order::STATUSES)],
            'production_step' => ['required', Rule::in(Order::productionStepKeys())],
        ], [
            'order_number.required'  => 'Nomor resi / pesanan wajib diisi.',
            'order_number.unique'    => 'Nomor resi sudah digunakan oleh pesanan lain.',
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'total_price.integer'    => 'Total harga harus berupa angka bulat.',
            'total_price.min'        => 'Total harga tidak boleh bernilai negatif.',
            'status.in'              => 'Status utama tidak valid.',
            'production_step.in'     => 'Tahapan produksi tidak valid.',
        ]);

        [$status, $productionStep] = $this->syncStatusAndStep($validated['status'], $validated['production_step']);

        Order::create([
            'order_number'    => $validated['order_number'],
            'customer_name'   => $validated['customer_name'],
            'customer_phone'  => ($validated['customer_phone'] ?? '') !== '' ? $validated['customer_phone'] : '-',
            'total_price'     => $validated['total_price'] ?? 0,
            'status'          => $status,
            'production_step' => $productionStep,
        ]);

        return redirect()
            ->route('admin.orders.create')
            ->with('success', 'Pesanan ' . $validated['order_number'] . ' berhasil disimpan! Silakan tambah pesanan berikutnya.');
    }

    // Tampilkan Form Edit Pesanan
    public function editOrder($id)
    {
        $order = Order::findOrFail($id);
        $statuses = Order::STATUSES;
        $productionSteps = Order::PRODUCTION_STEPS;

        return view('admin.edit_order', compact('order', 'statuses', 'productionSteps'));
    }

    // Simpan Perubahan Data Pesanan
    public function updateOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->merge([
            'order_number'   => trim((string) $request->input('order_number', '')),
            'customer_name'  => trim((string) $request->input('customer_name', '')),
            'customer_phone' => trim((string) $request->input('customer_phone', '')),
        ]);

        $validated = $request->validate([
            'order_number'    => ['required', 'string', 'max:100', Rule::unique('orders', 'order_number')->ignore($order->id)],
            'customer_name'   => 'required|string|max:150',
            'customer_phone'  => 'nullable|string|max:30',
            'total_price'     => 'nullable|integer|min:0',
            'status'          => ['required', Rule::in(Order::STATUSES)],
            'production_step' => ['required', Rule::in(Order::productionStepKeys())],
        ], [
            'order_number.required'  => 'Nomor resi / pesanan wajib diisi.',
            'order_number.unique'    => 'Nomor resi sudah digunakan oleh pesanan lain.',
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'total_price.integer'    => 'Total harga harus berupa angka bulat.',
            'total_price.min'        => 'Total harga tidak boleh bernilai negatif.',
            'status.in'              => 'Status utama tidak valid.',
            'production_step.in'     => 'Tahapan produksi tidak valid.',
        ]);

        [$status, $productionStep] = $this->syncStatusAndStep($validated['status'], $validated['production_step']);

        $order->update([
            'order_number'    => $validated['order_number'],
            'customer_name'   => $validated['customer_name'],
            'customer_phone'  => ($validated['customer_phone'] ?? '') !== '' ? $validated['customer_phone'] : '-',
            'total_price'     => $validated['total_price'] ?? 0,
            'status'          => $status,
            'production_step' => $productionStep,
        ]);

        return redirect()
            ->route('admin.index')
            ->with('success', 'Data pesanan ' . $order->order_number . ' berhasil diperbarui!');
    }

    // Fungsi simpan produk baru
    public function productsStore(Request $request)
    {
        $request->merge([
            'product_name' => trim((string) $request->input('product_name', '')),
            'category'     => trim((string) $request->input('category', '')),
            'material'     => trim((string) $request->input('material', '')),
            'description'  => trim((string) $request->input('description', '')),
        ]);

        $validated = $request->validate([
            'product_name' => 'required|string|max:150',
            'category'     => ['nullable', 'string', 'max:80', Rule::in(Product::CATEGORIES)],
            'material'     => 'nullable|string|max:120',
            'description'  => 'nullable|string|max:600',
            'base_price'   => 'required|integer|min:1000',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'product_name.required' => 'Nama artikel produk wajib diisi.',
            'category.in'           => 'Kategori produk tidak valid.',
            'base_price.required'   => 'Harga dasar produk wajib diisi.',
            'base_price.integer'    => 'Harga dasar harus berupa angka bulat.',
            'base_price.min'        => 'Harga dasar minimal Rp 1.000.',
            'image.image'           => 'File foto produk harus berupa gambar.',
            'image.mimes'           => 'Format foto harus JPG, PNG, atau WEBP.',
            'image.max'             => 'Ukuran foto produk maksimal 5 MB.',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $file->extension();
            $this->storeUploadedPublicFile($file, 'images/products', $imageName);
        }

        Product::create([
            'product_name' => $validated['product_name'],
            'category'     => ($validated['category'] ?? '') !== '' ? $validated['category'] : null,
            'material'     => ($validated['material'] ?? '') !== '' ? $validated['material'] : null,
            'description'  => ($validated['description'] ?? '') !== '' ? $validated['description'] : null,
            'base_price'   => $validated['base_price'],
            'image'        => $imageName,
        ]);

        return redirect()->route('admin.index')->with('success', 'Produk baru berhasil ditambahkan ke katalog!');
    }

    // Tampilkan Form Edit Produk
    public function productsEdit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Product::CATEGORIES;

        return view('admin.edit_product', compact('product', 'categories'));
    }

    // Simpan Perubahan Produk
    public function productsUpdate(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->merge([
            'product_name' => trim((string) $request->input('product_name', '')),
            'category'     => trim((string) $request->input('category', '')),
            'material'     => trim((string) $request->input('material', '')),
            'description'  => trim((string) $request->input('description', '')),
        ]);

        $validated = $request->validate([
            'product_name' => 'required|string|max:150',
            'category'     => ['nullable', 'string', 'max:80', Rule::in(Product::CATEGORIES)],
            'material'     => 'nullable|string|max:120',
            'description'  => 'nullable|string|max:600',
            'base_price'   => 'required|integer|min:1000',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'product_name.required' => 'Nama artikel produk wajib diisi.',
            'category.in'           => 'Kategori produk tidak valid.',
            'base_price.required'   => 'Harga dasar produk wajib diisi.',
            'base_price.integer'    => 'Harga dasar harus berupa angka bulat.',
            'base_price.min'        => 'Harga dasar minimal Rp 1.000.',
            'image.image'           => 'File foto produk harus berupa gambar.',
            'image.mimes'           => 'Format foto harus JPG, PNG, atau WEBP.',
            'image.max'             => 'Ukuran foto produk maksimal 5 MB.',
        ]);

        $imageName = $product->image;

        if ($request->hasFile('image')) {
            $oldImage = $product->image;
            $file = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $file->extension();
            $this->storeUploadedPublicFile($file, 'images/products', $imageName);

            if ($oldImage && $oldImage !== $imageName) {
                $this->deletePublicFile('images/products', basename($oldImage));
            }
        }

        $product->update([
            'product_name' => $validated['product_name'],
            'category'     => ($validated['category'] ?? '') !== '' ? $validated['category'] : null,
            'material'     => ($validated['material'] ?? '') !== '' ? $validated['material'] : null,
            'description'  => ($validated['description'] ?? '') !== '' ? $validated['description'] : null,
            'base_price'   => $validated['base_price'],
            'image'        => $imageName,
        ]);

        return redirect()->route('admin.index')->with('success', 'Produk "' . $product->product_name . '" berhasil diperbarui!');
    }

    // Fungsi hapus produk
    public function productsDestroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            $this->deletePublicFile('images/products', basename($product->image));
        }

        $product->delete();

        return redirect()->route('admin.index')->with('success', 'Produk berhasil dihapus dari katalog.');
    }

    // Fungsi update banner
    public function updateHeroBanner(Request $request)
    {
        $request->validate([
            'hero_banner' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'hero_banner.required' => 'Pilih gambar banner terlebih dahulu.',
            'hero_banner.image'    => 'File banner harus berupa gambar.',
            'hero_banner.mimes'    => 'Format banner harus JPG, PNG, atau WEBP.',
            'hero_banner.max'      => 'Ukuran banner maksimal 5 MB.',
        ]);

        if ($request->hasFile('hero_banner')) {
            $oldBanner = Setting::where('key', 'hero_banner')->value('value');

            $file = $request->file('hero_banner');
            $imageName = 'hero_banner_' . time() . '_' . uniqid() . '.' . $file->extension();
            $this->storeUploadedPublicFile($file, 'images', $imageName);

            Setting::updateOrCreate(
                ['key' => 'hero_banner'],
                ['value' => $imageName]
            );

            if ($oldBanner && $oldBanner !== $imageName && str_starts_with(basename($oldBanner), 'hero_banner_')) {
                $this->deletePublicFile('images', basename($oldBanner));
            }
        }

        return redirect()->route('admin.index')->with('success_banner', 'Background Hero Banner berhasil diperbarui!');
    }

    // Update Status Utama & 7 Tahapan Produksi (Tersinkronisasi)
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status'          => ['sometimes', 'required', Rule::in(Order::STATUSES)],
            'production_step' => ['sometimes', 'required', Rule::in(Order::productionStepKeys())],
        ], [
            'status.in'          => 'Status utama tidak valid.',
            'production_step.in' => 'Tahapan produksi tidak valid.',
        ]);

        if (!array_key_exists('status', $validated) && !array_key_exists('production_step', $validated)) {
            return redirect()->back()->withErrors(['status' => 'Tidak ada perubahan status yang dikirim.']);
        }

        if (array_key_exists('status', $validated)) {
            $order->status = $validated['status'];

            if ($order->status === Order::STATUS_COMPLETED) {
                $order->production_step = Order::lastStepKey();
            } elseif ($order->status === Order::STATUS_WAITING_DP) {
                $order->production_step = Order::firstStepKey();
            } elseif (
                $order->status === Order::STATUS_PROCESSING &&
                $order->currentStepKey() === Order::lastStepKey()
            ) {
                $order->production_step = Order::PRODUCTION_STEPS[1]['key'];
            }
        }

        if (array_key_exists('production_step', $validated)) {
            $order->production_step = $validated['production_step'];

            if ($order->production_step === Order::lastStepKey()) {
                $order->status = Order::STATUS_COMPLETED;
            } elseif ($order->production_step === Order::firstStepKey()) {
                if (($order->status ?? Order::STATUS_WAITING_DP) === Order::STATUS_COMPLETED) {
                    $order->status = Order::STATUS_WAITING_DP;
                }
            } elseif (in_array($order->status ?? Order::STATUS_WAITING_DP, [Order::STATUS_WAITING_DP, Order::STATUS_COMPLETED], true)) {
                $order->status = Order::STATUS_PROCESSING;
            }
        }

        $order->save();

        return redirect()
            ->back()
            ->with('success', 'Proses pesanan ' . $order->order_number . ' berhasil diperbarui!');
    }

    // Hapus Pesanan
    public function destroyOrder($id)
    {
        $order = Order::findOrFail($id);
        $orderNumber = $order->order_number;
        $order->delete();

        return redirect()
            ->back()
            ->with('success', 'Pesanan ' . $orderNumber . ' berhasil dihapus dari sistem.');
    }

    private function syncStatusAndStep(string $status, string $productionStep): array
    {
        if ($status === Order::STATUS_COMPLETED) {
            return [$status, Order::lastStepKey()];
        }
        if ($productionStep === Order::lastStepKey()) {
            return [Order::STATUS_COMPLETED, $productionStep];
        }

        $stepIndex = array_search($productionStep, Order::productionStepKeys(), true);
        if ($status === Order::STATUS_WAITING_DP && is_int($stepIndex) && $stepIndex >= 2) {
            return [Order::STATUS_PROCESSING, $productionStep];
        }

        return [$status, $productionStep];
    }

    /**
     * Deteksi folder public Laravel sekaligus document root cPanel (public_html)
     * agar upload foto produk & banner selalu terbaca oleh browser di shared hosting.
     */
    private function resolvePublicDirs(string $relativePath): array
    {
        $cleanRel = ltrim(str_replace('\\', '/', $relativePath), '/');
        $candidates = [public_path($cleanRel)];

        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? null;
        if (is_string($docRoot) && $docRoot !== '' && is_dir($docRoot)) {
            $candidates[] = rtrim($docRoot, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanRel);
        }

        $siblingPublicHtml = dirname(base_path()) . DIRECTORY_SEPARATOR . 'public_html';
        if (is_dir($siblingPublicHtml)) {
            $candidates[] = $siblingPublicHtml . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanRel);
        }

        $unique = [];
        foreach ($candidates as $dir) {
            $realParent = realpath(dirname($dir)) ?: dirname($dir);
            $normalized = str_replace('\\', '/', rtrim($realParent, '/\\') . '/' . basename($dir));
            $unique[strtolower($normalized)] = $dir;
        }

        return array_values($unique);
    }

    private function storeUploadedPublicFile(UploadedFile $file, string $relativeDir, string $fileName): void
    {
        $dirs = $this->resolvePublicDirs($relativeDir);
        $primaryDir = $dirs[0];

        if (!is_dir($primaryDir)) {
            mkdir($primaryDir, 0755, true);
        }

        $file->move($primaryDir, $fileName);
        $primaryFile = rtrim($primaryDir, '/\\') . DIRECTORY_SEPARATOR . $fileName;
        @chmod($primaryFile, 0644);

        for ($i = 1; $i < count($dirs); $i++) {
            $mirrorDir = $dirs[$i];
            if (!is_dir($mirrorDir)) {
                @mkdir($mirrorDir, 0755, true);
            }
            if (is_dir($mirrorDir)) {
                $mirrorFile = rtrim($mirrorDir, '/\\') . DIRECTORY_SEPARATOR . $fileName;
                @copy($primaryFile, $mirrorFile);
                @chmod($mirrorFile, 0644);
            }
        }
    }

    private function deletePublicFile(string $relativeDir, string $fileName): void
    {
        $safeName = basename($fileName);
        foreach ($this->resolvePublicDirs($relativeDir) as $dir) {
            $target = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $safeName;
            if (is_file($target)) {
                @unlink($target);
            }
        }
    }
}
