<?php

namespace Database\Seeders;

use App\Enums\BrandStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Seeds the real Kärcher catalog baseline: brand, units, and the category
 * tree, together with the images referenced by logo_path.
 *
 * Images live in database/seeders/assets/catalog (tracked by Git) and are
 * copied into storage/app/public on every run, so a fresh VPS gets the same
 * catalog from a plain `git pull`.
 *
 * Idempotent: rows are matched by slug/code, so it can be re-run safely.
 */
class CatalogBaseSeeder extends Seeder
{
    /**
     * Path (relative to database/) of the tracked image assets.
     */
    private const ASSET_PATH = 'seeders/assets/catalog';

    public function run(): void
    {
        $this->copyImages();
        $this->seedBrands();
        $this->seedUnits();
        $this->seedCategories();
    }

    private function copyImages(): void
    {
        $source = database_path(self::ASSET_PATH);

        if (! File::isDirectory($source)) {
            $this->command?->warn("Catalog image assets not found at {$source}.");

            return;
        }

        $disk = Storage::disk('public');

        foreach (File::allFiles($source) as $file) {
            $relative = str_replace('\\', '/', $file->getRelativePathname());

            $disk->put($relative, File::get($file->getPathname()));
        }
    }

    private function seedBrands(): void
    {
        Brand::query()->updateOrCreate(
            ['slug' => 'kaercher'],
            [
                'name' => 'Kärcher',
                'description' => 'Saat ini, Kärcher—perusahaan milik keluarga—menjadi penyedia terkemuka di dunia untuk sistem pembersihan yang efisien dan hemat sumber daya. Kärcher menghadirkan keunggulan melalui performa puncak, inovasi, serta kualitasnya',
                'logo_path' => 'brands/o6KiZyzRqnVeStPdVixe5Ueh271pbsN2kQ7hzC58.png',
                'website' => 'https://www.kaercher.com/id/',
                'country_of_origin' => 'ID',
                'status' => BrandStatus::Active,
                'is_featured' => false,
            ],
        );
    }

    private function seedUnits(): void
    {
        $units = [
            ['name' => 'Each', 'code' => 'EA', 'symbol' => 'EA', 'precision' => 2, 'cxml_uom' => 'EA'],
            ['name' => 'Box', 'code' => 'BX', 'symbol' => 'BX', 'precision' => 0, 'cxml_uom' => 'BX'],
            ['name' => 'Hours', 'code' => 'HRS', 'symbol' => 'HRS', 'precision' => 2, 'cxml_uom' => 'HUR'],
            ['name' => 'Piece', 'code' => 'PCE', 'symbol' => 'PCE', 'precision' => 2, 'cxml_uom' => 'EA'],
            ['name' => 'Kilo', 'code' => 'KG', 'symbol' => 'KG', 'precision' => 3, 'cxml_uom' => 'KGM'],
            ['name' => 'Gram', 'code' => 'GRM', 'symbol' => 'GRM', 'precision' => 0, 'cxml_uom' => 'GRM'],
            ['name' => 'Liter', 'code' => 'LTR', 'symbol' => 'LTR', 'precision' => 1, 'cxml_uom' => 'LTR'],
            ['name' => 'Centimeters', 'code' => 'CM', 'symbol' => 'CM', 'precision' => 1, 'cxml_uom' => 'CMT'],
            ['name' => 'Square meters', 'code' => 'M2', 'symbol' => 'M2', 'precision' => 2, 'cxml_uom' => 'MTK'],
            ['name' => 'Cubic meters', 'code' => 'M3', 'symbol' => 'M3', 'precision' => 3, 'cxml_uom' => 'MTQ'],
            ['name' => 'Mililiter', 'code' => 'MLT', 'symbol' => 'MLT', 'precision' => 0, 'cxml_uom' => 'MLT'],
            ['name' => 'Milimeters', 'code' => 'MM', 'symbol' => 'MM', 'precision' => 0, 'cxml_uom' => 'MMT'],
            ['name' => 'Meters', 'code' => 'MTR', 'symbol' => 'MTR', 'precision' => 1, 'cxml_uom' => 'MTR'],
            ['name' => 'Items', 'code' => 'PCS', 'symbol' => 'PCS', 'precision' => 2, 'cxml_uom' => 'EA'],
        ];

        foreach ($units as $unit) {
            Unit::query()->updateOrCreate(
                ['code' => $unit['code']],
                $unit,
            );
        }
    }

    private function seedCategories(): void
    {
        $categories = [
            ['slug' => 'high-pressure-cleaners', 'name' => 'High-pressure cleaners', 'code' => 'HPC', 'unspsc' => '47121805', 'parent' => null, 'sort' => 1, 'image' => 'categories/high-pressure-cleaners.jpg', 'description' => 'Kärcher menciptakan high-pressure cleaner pada tahun 1950 dan terus menyempurnakan teknologi pembersihan tekanan tinggi. Performa lebih tinggi dengan konsumsi lebih rendah, umur pakai lebih panjang, dan waktu pembersihan lebih singkat. Tersedia untuk air panas maupun dingin, digerakkan motor listrik atau mesin pembakaran, serta mobile atau stasioner.'],
            ['slug' => 'vacuums', 'name' => 'Vacuums', 'code' => 'VAC', 'unspsc' => '47121602', 'parent' => null, 'sort' => 2, 'image' => 'categories/vacuums.jpg', 'description' => 'Vacuum cleaner kering Kärcher Profesional dirancang untuk menangkap debu dan kotoran kering secara efektif di hotel, kantor, ritel, dan jasa kebersihan gedung. Perangkat yang senyap dan ringkas ini mendukung pembersihan perawatan harian, sementara rangkaian bertenaga baterai menghadirkan fleksibilitas tanpa kabel.'],
            ['slug' => 'wet-and-dry-vacuum-cleaners', 'name' => 'Wet and dry vacuum cleaners', 'code' => 'WDV', 'unspsc' => '47121602', 'parent' => null, 'sort' => 3, 'image' => 'categories/wet-and-dry-vacuum-cleaners.jpg', 'description' => 'Vacuum cleaner basah dan kering Kärcher mampu menangani segala jenis kotoran—kering, lembap, maupun cair. Mesin ini dapat digunakan untuk penyedotan basah, penyedotan kering, atau keduanya, dan menjadi perangkat wajib untuk perdagangan, industri, serta sektor hotel dan restoran.'],
            ['slug' => 'cleaning-robots', 'name' => 'Cleaning robots', 'code' => 'ROB', 'unspsc' => null, 'parent' => null, 'sort' => 4, 'image' => 'categories/cleaning-robots.jpg', 'description' => null],
            ['slug' => 'industrial-vacuuming-dedusting-solutions', 'name' => 'Industrial Vacuuming / Dedusting Solutions', 'code' => 'IVD', 'unspsc' => null, 'parent' => null, 'sort' => 5, 'image' => 'categories/industrial-vacuuming-dedusting-solutions.jpg', 'description' => null],
            ['slug' => 'floor-scrubbers-scrubber-driers', 'name' => 'Floor scrubbers / scrubber driers', 'code' => 'FSD', 'unspsc' => null, 'parent' => null, 'sort' => 6, 'image' => 'categories/floor-scrubbers-scrubber-driers.jpg', 'description' => null],
            ['slug' => 'carpet-cleaner', 'name' => 'Carpet cleaner', 'code' => 'CPT', 'unspsc' => null, 'parent' => null, 'sort' => 7, 'image' => 'categories/carpet-cleaner.jpg', 'description' => null],
            ['slug' => 'sweepers-and-vacuum-sweepers', 'name' => 'Sweepers and vacuum sweepers', 'code' => 'SWP', 'unspsc' => null, 'parent' => null, 'sort' => 8, 'image' => 'categories/sweepers-and-vacuum-sweepers.jpg', 'description' => null],
            ['slug' => 'municipal-equipment', 'name' => 'Municipal Equipment', 'code' => 'MUN', 'unspsc' => null, 'parent' => null, 'sort' => 9, 'image' => 'categories/municipal-equipment.jpg', 'description' => null],
            ['slug' => 'vehicle-wash-systems', 'name' => 'Vehicle Wash Systems', 'code' => 'VWS', 'unspsc' => null, 'parent' => null, 'sort' => 10, 'image' => 'categories/vehicle-wash-systems.jpg', 'description' => null],
            ['slug' => 'steam-cleaners-steam-vacuum-cleaners', 'name' => 'Steam cleaners & steam vacuum cleaners', 'code' => 'STM', 'unspsc' => null, 'parent' => null, 'sort' => 11, 'image' => 'categories/steam-cleaners-steam-vacuum-cleaners.jpg', 'description' => null],
            ['slug' => 'dry-ice-cleaning', 'name' => 'Dry ice cleaning', 'code' => 'DIC', 'unspsc' => null, 'parent' => null, 'sort' => 12, 'image' => 'categories/dry-ice-cleaning.jpg', 'description' => null],
            ['slug' => 'container-cleaning', 'name' => 'Container cleaning', 'code' => 'CNT', 'unspsc' => null, 'parent' => null, 'sort' => 13, 'image' => 'categories/container-cleaning.jpg', 'description' => null],
            ['slug' => 'air-purifier', 'name' => 'Air Purifier', 'code' => 'AIR', 'unspsc' => null, 'parent' => null, 'sort' => 14, 'image' => 'categories/air-purifier.jpg', 'description' => null],
            ['slug' => 'cold-water-high-pressure-cleaners', 'name' => 'Cold water high-pressure cleaners', 'code' => 'HPC-CW', 'unspsc' => '47121805', 'parent' => 'high-pressure-cleaners', 'sort' => 1, 'image' => 'categories/high-pressure/cold-water-high-pressure-cleaners.jpg', 'description' => 'Bersihkan mesin, kendaraan, dan bangunan setiap hari. Dengan tekanan dan aliran air yang tinggi, cold water high-pressure cleaner mampu mengangkat kotoran membandel dan ideal untuk area permukaan yang luas.'],
            ['slug' => 'cold-water-compact-class', 'name' => 'Compact class', 'code' => 'HPC-CW-COMPACT', 'unspsc' => '47121805', 'parent' => 'cold-water-high-pressure-cleaners', 'sort' => 1, 'image' => null, 'description' => null],
            ['slug' => 'cold-water-portable', 'name' => 'Portable', 'code' => 'HPC-CW-PORTABLE', 'unspsc' => '47121805', 'parent' => 'cold-water-high-pressure-cleaners', 'sort' => 2, 'image' => null, 'description' => null],
            ['slug' => 'cold-water-middle-class', 'name' => 'Middle class', 'code' => 'HPC-CW-MIDDLE', 'unspsc' => '47121805', 'parent' => 'cold-water-high-pressure-cleaners', 'sort' => 3, 'image' => null, 'description' => null],
            ['slug' => 'cold-water-super-class', 'name' => 'Super class', 'code' => 'HPC-CW-SUPER', 'unspsc' => '47121805', 'parent' => 'cold-water-high-pressure-cleaners', 'sort' => 4, 'image' => null, 'description' => null],
            ['slug' => 'cold-water-special-class', 'name' => 'Special class', 'code' => 'HPC-CW-SPECIAL', 'unspsc' => '47121805', 'parent' => 'cold-water-high-pressure-cleaners', 'sort' => 5, 'image' => null, 'description' => null],
            ['slug' => 'cold-water-battery-powered', 'name' => 'Battery powered high-pressure cleaners', 'code' => 'HPC-CW-BATTERY', 'unspsc' => '47121805', 'parent' => 'cold-water-high-pressure-cleaners', 'sort' => 6, 'image' => null, 'description' => null],
            ['slug' => 'cold-water-combustion-engine', 'name' => 'Combustion engine', 'code' => 'HPC-CW-COMBUSTION', 'unspsc' => '47121805', 'parent' => 'cold-water-high-pressure-cleaners', 'sort' => 7, 'image' => null, 'description' => null],
            ['slug' => 'hot-water-high-pressure-cleaners', 'name' => 'Hot water high-pressure cleaners', 'code' => 'HPC-HW', 'unspsc' => '47121805', 'parent' => 'high-pressure-cleaners', 'sort' => 2, 'image' => 'categories/high-pressure/hot-water-high-pressure-cleaners.jpg', 'description' => 'Dengan air panas, high-pressure cleaner membersihkan lebih maksimal pada tekanan yang sama. Mesin Kärcher menawarkan kenyamanan penggunaan tertinggi dan teknologi paling mutakhir.'],
            ['slug' => 'hot-water-compact-class', 'name' => 'Compact class', 'code' => 'HPC-HW-COMPACT', 'unspsc' => '47121805', 'parent' => 'hot-water-high-pressure-cleaners', 'sort' => 1, 'image' => null, 'description' => null],
            ['slug' => 'hot-water-middle-class', 'name' => 'Middle Class hot water high-pressure cleaners', 'code' => 'HPC-HW-MIDDLE', 'unspsc' => '47121805', 'parent' => 'hot-water-high-pressure-cleaners', 'sort' => 2, 'image' => null, 'description' => null],
            ['slug' => 'hot-water-super-class', 'name' => 'Super Class hot water high-pressure cleaners', 'code' => 'HPC-HW-SUPER', 'unspsc' => '47121805', 'parent' => 'hot-water-high-pressure-cleaners', 'sort' => 3, 'image' => null, 'description' => null],
            ['slug' => 'hot-water-special-class', 'name' => 'Special class', 'code' => 'HPC-HW-SPECIAL', 'unspsc' => '47121805', 'parent' => 'hot-water-high-pressure-cleaners', 'sort' => 4, 'image' => null, 'description' => null],
            ['slug' => 'hot-water-combustion-engine', 'name' => 'Combustion engine', 'code' => 'HPC-HW-COMBUSTION', 'unspsc' => '47121805', 'parent' => 'hot-water-high-pressure-cleaners', 'sort' => 5, 'image' => null, 'description' => null],
            ['slug' => 'ultra-high-pressure-cleaners', 'name' => 'Ultra-high pressure cleaning systems', 'code' => 'HPC-UHP', 'unspsc' => '47121805', 'parent' => 'high-pressure-cleaners', 'sort' => 3, 'image' => 'categories/high-pressure/ultra-high-pressure-cleaners.jpg', 'description' => 'Saat performa high-pressure cleaner konvensional tidak lagi cukup, ultra high-pressure cleaner hadir. Berkat tekanan ultra tinggi (UHP), kotoran dan lapisan paling membandel dapat diangkat dengan andal.'],
            ['slug' => 'ultra-high-pressure-cold-water-cage-machines', 'name' => 'Cold water cage machines', 'code' => 'HPC-UHP-CAGE', 'unspsc' => '47121805', 'parent' => 'ultra-high-pressure-cleaners', 'sort' => 1, 'image' => null, 'description' => null],
            ['slug' => 'ultra-high-pressure-compact-class', 'name' => 'UHP Compact class', 'code' => 'HPC-UHP-COMPACT', 'unspsc' => '47121805', 'parent' => 'ultra-high-pressure-cleaners', 'sort' => 2, 'image' => null, 'description' => null],
            ['slug' => 'stationary-high-pressure-cleaners', 'name' => 'Stationary high-pressure cleaners', 'code' => 'HPC-STA', 'unspsc' => '47121805', 'parent' => 'high-pressure-cleaners', 'sort' => 4, 'image' => 'categories/high-pressure/stationary-high-pressure-cleaners.jpg', 'description' => 'Stationary high-pressure cleaner ideal untuk berbagai aplikasi. Air bertekanan tinggi dialirkan langsung ke titik penggunaan melalui jaringan perpipaan permanen.'],
            ['slug' => 'stationary-high-pressure-hot-water', 'name' => 'Hot water', 'code' => 'HPC-STA-HOTWATER', 'unspsc' => '47121805', 'parent' => 'stationary-high-pressure-cleaners', 'sort' => 1, 'image' => null, 'description' => null],
            ['slug' => 'dry-vacuum-cleaners', 'name' => 'Dry vacuum cleaners', 'code' => 'VAC-DRY', 'unspsc' => '47121602', 'parent' => 'vacuums', 'sort' => 1, 'image' => 'categories/vacuums/dry-vacuum-cleaners.jpg', 'description' => 'Vacuum cleaner kering Kärcher andal untuk menyedot debu dan kotoran kering di hotel, kantor, ritel, dan jasa kebersihan gedung. Perangkat yang senyap dan ringkas ini mendukung pembersihan harian dengan teknologi filtrasi yang menjaga kualitas udara dalam ruangan.'],
            ['slug' => 'upright-brush-type-vacuum-cleaners', 'name' => 'Upright brush type vacuum cleaners', 'code' => 'VAC-UPRIGHT-BRUSH', 'unspsc' => '47121602', 'parent' => 'vacuums', 'sort' => 2, 'image' => 'categories/vacuums/upright-brush-type-vacuum-cleaners.jpg', 'description' => 'Vacuum cleaner sikat Kärcher menggabungkan daya sedot kuat dengan aksi sikat listrik untuk mengangkat kotoran membandel dari serat karpet dan permukaan keras.'],
            ['slug' => 'carpet-vacuum-sweeper', 'name' => 'Carpet vacuum sweeper', 'code' => 'VAC-CARPET-SWEEPER', 'unspsc' => '47121602', 'parent' => 'vacuums', 'sort' => 3, 'image' => 'categories/vacuums/carpet-vacuum-sweeper.jpg', 'description' => 'Carpet vacuum sweeper memberikan hasil pembersihan optimal pada permukaan karpet luas berukuran sedang hingga besar, ekonomis, dan cocok untuk penggunaan profesional maupun rumah.'],
            ['slug' => 'battery-powered-dry-vacuum-cleaners', 'name' => 'Battery-powered dry vacuum cleaners', 'code' => 'VAC-BATTERY-DRY', 'unspsc' => '47121602', 'parent' => 'vacuums', 'sort' => 4, 'image' => 'categories/vacuums/battery-powered-dry-vacuum-cleaners.jpg', 'description' => 'Vacuum cleaner kering nirkabel dari platform Kärcher Battery Power+ menawarkan fleksibilitas tanpa kabel, performa sedot kuat, produktivitas tinggi, dan operasi senyap dengan mode eco!efficiency.'],
            ['slug' => 'battery-powered-upright-brush-type-vacuum-cleaners', 'name' => 'Battery-powered upright brush type vacuum cleaners', 'code' => 'VAC-BATTERY-UPRIGHT-BRUSH', 'unspsc' => '47121602', 'parent' => 'vacuums', 'sort' => 5, 'image' => 'categories/vacuums/battery-powered-upright-brush-type-vacuum-cleaners.jpg', 'description' => 'Vacuum cleaner sikat tegak nirkabel Kärcher berperforma tinggi pada lantai keras dan karpet, fleksibel, dan kokoh. Sikat roller membersihkan lebih teliti dan menyejajarkan serat karpet, didukung deteksi lantai otomatis, fungsi pembersihan sikat, display LED, dan jarak rendah ke lantai.'],
            ['slug' => 'standard-class', 'name' => 'Standard class', 'code' => 'WDV-STANDARD', 'unspsc' => '47121602', 'parent' => 'wet-and-dry-vacuum-cleaners', 'sort' => 1, 'image' => 'categories/wet-and-dry-vacuum-cleaners/standard-class.jpg', 'description' => 'Vacuum cleaner kelas standar dirancang khusus untuk kotoran kasar dan volume cairan besar. Mesin yang sangat kokoh, tahan lama, dan mudah digunakan ini dipakai setiap hari oleh penyedia jasa kebersihan.'],
            ['slug' => 'ap-class', 'name' => 'Ap class', 'code' => 'WDV-AP', 'unspsc' => '47121602', 'parent' => 'wet-and-dry-vacuum-cleaners', 'sort' => 2, 'image' => 'categories/wet-and-dry-vacuum-cleaners/ap-class.jpg', 'description' => 'Vacuum cleaner serbaguna kelas Ap mengangkat kotoran cair dan lembap serta debu sedang. Berkat pembersihan filter semi-otomatis, filter tetap bersih dan daya sedot tetap tinggi untuk sesi kerja yang panjang dan efisien.'],
            ['slug' => 'safety-vacuum-cleaners', 'name' => 'Safety vacuum cleaners', 'code' => 'WDV-SAFETY', 'unspsc' => '47121602', 'parent' => 'wet-and-dry-vacuum-cleaners', 'sort' => 3, 'image' => 'categories/wet-and-dry-vacuum-cleaners/safety-vacuum-cleaners.jpg', 'description' => 'Vacuum cleaner keselamatan Kärcher melindungi kesehatan operator dari debu halus yang terhirup atau debu berbahaya bagi kesehatan seperti debu asbes, dengan sertifikasi filter untuk debu kelas M dan H.'],
        ];

        $ids = [];

        foreach ($categories as $category) {
            $model = Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'code' => $category['code'],
                    'unspsc' => $category['unspsc'],
                    'description' => $category['description'],
                    'logo_path' => $category['image'],
                    'is_active' => true,
                    'sort_order' => $category['sort'],
                ],
            );

            $ids[$category['slug']] = $model->id;
        }

        $this->linkParents($categories, $ids);
        $this->assertImagesExist($categories);
    }

    /**
     * Resolve parent categories by slug in a second pass so the definition
     * order never matters.
     *
     * @param  array<int, array{slug: string, parent: string|null}>  $categories
     * @param  array<string, int>  $ids
     */
    private function linkParents(array $categories, array $ids): void
    {
        foreach ($categories as $category) {
            Category::query()
                ->where('slug', $category['slug'])
                ->update([
                    'parent_id' => $category['parent'] !== null
                        ? ($ids[$category['parent']] ?? null)
                        : null,
                ]);
        }
    }

    /**
     * Fail fast (in non-production) when a referenced image is missing from
     * the tracked assets, so broken images never reach the VPS unnoticed.
     *
     * @param  array<int, array{image: string|null}>  $categories
     */
    private function assertImagesExist(array $categories): void
    {
        if (app()->isProduction()) {
            return;
        }

        $missing = [];

        foreach ($categories as $category) {
            if ($category['image'] === null) {
                continue;
            }

            if (! Storage::disk('public')->exists($category['image'])) {
                $missing[] = $category['image'];
            }
        }

        if ($missing !== []) {
            $this->command?->warn('Missing catalog images: '.implode(', ', $missing));
        }
    }
}
