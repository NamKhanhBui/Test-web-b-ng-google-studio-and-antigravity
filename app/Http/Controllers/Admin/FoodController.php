<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('sort_order')->get();
        $query = Food::with('category')->orderByDesc('id');

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where('name', 'like', "%{$keyword}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('availability')) {
            if ($request->input('availability') === 'available') {
                $query->where('is_available', true);
            } elseif ($request->input('availability') === 'unavailable') {
                $query->where('is_available', false);
            }
        }

        $foods = $query->paginate(12)->withQueryString();

        return view('admin.foods.index', compact('foods', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.foods.form', ['food' => new Food(['is_available' => true, 'prep_time_minutes' => 15]), 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateFood($request);

        $slug = $this->makeUniqueSlug($validated['name']);
        $imagePath = $this->handleImageUpload($request);

        Food::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'image' => $imagePath ?? "images/foods/{$slug}.jpg",
            'prep_time_minutes' => $validated['prep_time_minutes'] ?? 15,
            'calories' => $validated['calories'] ?? null,
            'options' => $this->parseOptionsFromRequest($request),
            'is_featured' => $request->boolean('is_featured'),
            'is_available' => $request->boolean('is_available'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.foods.index')
            ->with('success', "Đã thêm món ăn \"{$validated['name']}\" thành công.");
    }

    public function edit(Food $food)
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.foods.form', compact('food', 'categories'));
    }

    public function update(Request $request, Food $food)
    {
        $validated = $this->validateFood($request, $food->id);

        $data = [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'prep_time_minutes' => $validated['prep_time_minutes'] ?? 15,
            'calories' => $validated['calories'] ?? null,
            'options' => $this->parseOptionsFromRequest($request),
            'is_featured' => $request->boolean('is_featured'),
            'is_available' => $request->boolean('is_available'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ];

        if ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($food->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($food->image);
            $data['image'] = $this->handleImageUpload($request);
        }

        $food->update($data);

        return redirect()->route('admin.foods.index')
            ->with('success', "Đã cập nhật món \"{$food->name}\".");
    }

    public function toggleAvailability(Food $food)
    {
        $food->update(['is_available' => !$food->is_available]);
        $label = $food->is_available ? 'Còn hàng' : 'Hết hàng';

        return back()->with('success', "Đã chuyển trạng thái món \"{$food->name}\" sang {$label}.");
    }

    public function destroy(Food $food)
    {
        $name = $food->name;
        $food->delete();

        return redirect()->route('admin.foods.index')
            ->with('success', "Đã xóa món \"{$name}\".");
    }

    private function validateFood(Request $request, ?int $foodId = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:1000'],
            'sale_price' => ['nullable', 'integer', 'min:0', 'lt:price'],
            'prep_time_minutes' => ['nullable', 'integer', 'min:1', 'max:180'],
            'calories' => ['nullable', 'integer', 'min:0', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'name.required' => 'Vui lòng nhập tên món ăn.',
            'price.required' => 'Vui lòng nhập giá bán.',
            'price.min' => 'Giá bán tối thiểu 1.000đ.',
            'sale_price.lt' => 'Giá khuyến mãi phải nhỏ hơn giá gốc.',
            'image.image' => 'File tải lên phải là hình ảnh.',
            'image.max' => 'Kích thước ảnh tối đa 3MB.',
        ]);
    }

    private function handleImageUpload(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');

        // Tự động đẩy ảnh lên Cloudinary nếu biến môi trường CLOUDINARY_URL tồn tại
        if (env('CLOUDINARY_URL')) {
            try {
                $uploaded = $file->storeOnCloudinary('foods');
                return $uploaded->getSecurePath();
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Lưu local vào public/uploads/foods nếu không có CLOUDINARY_URL
        $directory = public_path('uploads/foods');
        File::ensureDirectoryExists($directory);

        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            . '-' . time() . '-' . Str::random(4) . '.' . $file->getClientOriginalExtension();

        $file->move($directory, $filename);

        return 'uploads/foods/' . $filename;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (!$path) {
            return;
        }

        // Nếu là URL online (Cloudinary) thì không xóa local
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }

    private function parseOptionsFromRequest(Request $request): array
    {
        $sizes = [];
        $sizeNames = $request->input('size_names', []);
        $sizePrices = $request->input('size_prices', []);
        foreach ($sizeNames as $idx => $name) {
            $cleanName = trim((string) $name);
            if ($cleanName !== '') {
                $sizes[] = [
                    'name' => $cleanName,
                    'price' => max(0, (int) ($sizePrices[$idx] ?? 0)),
                ];
            }
        }

        $toppings = [];
        $toppingNames = $request->input('topping_names', []);
        $toppingPrices = $request->input('topping_prices', []);
        foreach ($toppingNames as $idx => $name) {
            $cleanName = trim((string) $name);
            if ($cleanName !== '') {
                $toppings[] = [
                    'name' => $cleanName,
                    'price' => max(0, (int) ($toppingPrices[$idx] ?? 0)),
                ];
            }
        }

        return [
            'sizes' => $sizes,
            'toppings' => $toppings,
        ];
    }

    private function makeUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'mon-an';
        $slug = $base;
        $counter = 1;

        while (Food::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
