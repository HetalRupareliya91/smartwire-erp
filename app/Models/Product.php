<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'product_code',
        'category_id',
        'bodycolor_id',
        'shape_id',
        'watt_id',
        'power_id',
        'surge_id',
        'temparature_id',
        'size_id',
        'reflector_color_id',
        'load_id',
        'voltage_id',
        'lense_id',
        'connectivity_id',
        'amp_id',
        'frame_color',
        'frame_material',
        'brand_id',
        'branch_id',
        'product_type_id',
        'color_id',
        'material_id',
        'size_id_subadmin',
        'name',
        'SKU',
        'hsn_code',
        'no_of_leds',
        'barcode',
        'description',
        'price',
        'quantity_type_id',
        'images',
        'quantity',
        'isDeleted',
        'availablility',
        'status',

        'config_discount_perc',
        'config_discount_amt',
        'module',
        'socket',
        'configuration_json',
        'created_at',
        'updated_at',
        'create_by',
    ];


    protected $appends = ['image_url', 'full_name'];

    // Relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Relationship with Brand
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

        public function shape()
    {
        return $this->belongsTo(Shape::class);
    }

    public function watt()
    {
        return $this->belongsTo(Watt::class);
    }

  public function quantityType()
{
    return $this->belongsTo(QuantityType::class, 'quantity_type_id');
}


    public function bodyColor()
    {
        return $this->belongsTo(BodyColor::class, 'bodycolor_id');
    }

    public function powerConnector()
    {
        return $this->belongsTo(PowerConnector::class, 'power_id');
    }

    public function surge()
    {
        return $this->belongsTo(Surge::class);
    }

    public function temparature()
    {
        return $this->belongsTo(Temparature::class);
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }

    public function reflectorColor()
    {
        return $this->belongsTo(ReflectorColor::class, 'reflector_color_id');
    }

    public function loadMaster()
    {
        return $this->belongsTo(Load::class, 'load_id');
    }

    public function voltage()
    {
        return $this->belongsTo(Voltage::class, 'voltage_id');
    }

    public function lense()
    {
        return $this->belongsTo(Lense::class, 'lense_id');
    }

    public function connectivity()
    {
        return $this->belongsTo(Connectivity::class, 'connectivity_id');
    }

    public function amp()
    {
        return $this->belongsTo(Amp::class, 'amp_id');
    }

    public function productType()
    {
        return $this->belongsTo(ProductType::class, 'product_type_id');
    }

    public function color()
    {
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function sizeSubadmin()
    {
        return $this->belongsTo(Size::class, 'size_id_subadmin');
    }

    // protected static function booted()
    // {
    //     static::creating(function ($product) {
    //         do {
    //             $barcode = 'PRD' . mt_rand(1000000000, 9999999999); // 13-char barcode
    //         } while (Product::where('barcode', $barcode)->exists());

    //         $product->barcode = $barcode;
    //     });
    // }
    public function getFullNameAttribute()
    {
        $parts = [];

        if ($this->product_code) $parts[] = $this->product_code;
        if ($this->name) $parts[] = $this->name;
        if ($this->brand?->name) $parts[] = $this->brand->name;
        if ($this->shape?->shape_name) $parts[] = $this->shape->shape_name;
        if ($this->watt?->wattname) $parts[] = $this->watt->wattname;
        if ($this->bodyColor?->color_name) $parts[] = $this->bodyColor->color_name;
        if ($this->powerConnector?->power_connector_name) $parts[] = $this->powerConnector->power_connector_name;
        if ($this->surge?->surge_name) $parts[] = $this->surge->surge_name;
        if ($this->temparature?->temparature_name) $parts[] = $this->temparature->temparature_name;
        if ($this->size?->size_name) $parts[] = $this->size->size_name;
        if ($this->reflectorColor?->reflector_color_name) $parts[] = $this->reflectorColor->reflector_color_name;
        if ($this->loadMaster?->load_name) $parts[] = $this->loadMaster->load_name;
        if ($this->voltage?->voltage_name) $parts[] = $this->voltage->voltage_name;
        if ($this->lense?->lense_name) $parts[] = $this->lense->lense_name;
        if ($this->connectivity?->connectivity_name) $parts[] = $this->connectivity->connectivity_name;
        if ($this->amp?->amp_name) $parts[] = $this->amp->amp_name;
        if ($this->frame_color) $parts[] = $this->frame_color;
        if ($this->frame_material) $parts[] = ucfirst($this->frame_material);
        if ($this->quantityType?->quantity_type) $parts[] = $this->quantityType->quantity_type;

        return implode(' ', $parts);
    }
    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->barcode)) {
                do {
                    $barcode = 'PRD' . mt_rand(1000000000, 9999999999);
                } while (Product::where('barcode', $barcode)->exists());

                $product->barcode = $barcode;
            }
        });
    }
    public function getImageUrlAttribute()
    {
        $basePath = env('ImagePath', '/'); // from .env
        $images   = $this->images;

        // If images is JSON (array of images), decode it
        if ($images) {
            $decoded = json_decode($images, true);

            if (is_array($decoded)) {
                // Return full URLs for each image
                return array_map(function ($img) use ($basePath) {
                    return url($basePath . 'storage/' . $img);
                }, $decoded);
            }

            // If it's just a single string
            return url($basePath . 'storage/' . $images);
        }

        // Fallback image
        return [url($basePath . 'admin/assets/img/product/noimage.png')];
    }

    public function product_inventory()
    {
        return $this->hasOne(ProductInventory::class, 'product_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = Carbon::now('Asia/Kolkata');
            $model->updated_at = Carbon::now('Asia/Kolkata');
        });

        static::updating(function ($model) {
            $model->updated_at = Carbon::now('Asia/Kolkata');
        });
    }
}
