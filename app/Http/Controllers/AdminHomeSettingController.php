<?php
namespace App\Http\Controllers;

use App\Models\RegistrationRequirement;
use App\Models\HomeSetting;
use App\Models\RegistrationFlow;
use App\Models\SliderImage;
use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\Asrama;

class AdminHomeSettingController extends Controller
{
    public function index()
    {
        return view('admin.home_settings.index', [
            'heroImage' => SliderImage::first(),
            'requirements' => RegistrationRequirement::all(),
            'flows' => RegistrationFlow::orderBy('step_number')->get(),
            'setting' => HomeSetting::first() ?? HomeSetting::create([]),
            'units' => Unit::orderBy('name')->get(),
            'asramas' => Asrama::orderBy('name')->get(),
        ]);
    }

    // ================ HERO IMAGE =======================
    public function storeHeroImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048' // 2MB max
        ], [
            'image.required' => 'Silakan pilih gambar.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.'
        ]);

        try {
            $image = $request->file('image');
            $filename = 'hero_' . time() . '.' . $image->getClientOriginalExtension();
            $path = 'uploads/hero';

            // Create directory if not exists
            if (!is_dir(public_path($path))) {
                mkdir(public_path($path), 0755, true);
            }

            // Compress & optimize image
            $imagePath = $image->getRealPath();
            $extension = strtolower($image->getClientOriginalExtension());
            
            // Load image
            if ($extension === 'jpg' || $extension === 'jpeg') {
                $sourceImage = imagecreatefromjpeg($imagePath);
            } elseif ($extension === 'png') {
                $sourceImage = imagecreatefrompng($imagePath);
            } elseif ($extension === 'gif') {
                $sourceImage = imagecreatefromgif($imagePath);
            } else {
                throw new \Exception('Format gambar tidak didukung. Gunakan JPG, PNG, atau GIF.');
            }

            if (!$sourceImage) {
                throw new \Exception('Gagal membaca gambar');
            }

            // Get original dimensions
            $origWidth = imagesx($sourceImage);
            $origHeight = imagesy($sourceImage);

            // Resize ke ukuran optimal: 1200px lebar (responsive)
            $maxWidth = 1200;
            $maxHeight = 600; // 2:1 ratio untuk hero
            $newWidth = $origWidth;
            $newHeight = $origHeight;

            if ($origWidth > $maxWidth || $origHeight > $maxHeight) {
                $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight);
                $newWidth = (int)($origWidth * $ratio);
                $newHeight = (int)($origHeight * $ratio);
            }

            // Create resized image
            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
            
            // Preserve transparency untuk PNG
            if ($extension === 'png' || $extension === 'gif') {
                imagealphablending($resizedImage, false);
                imagesavealpha($resizedImage, true);
                $transparent = imagecolorallocatealpha($resizedImage, 255, 255, 255, 127);
                imagefill($resizedImage, 0, 0, $transparent);
            }

            // Resize dengan high quality resampling
            imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

            // Save dengan compression
            $jpgFilename = str_replace(['.jpg', '.jpeg', '.png', '.gif', '.webp'], '', $filename) . '.jpg';
            $jpgPath = public_path($path . '/' . $jpgFilename);
            
            imagejpeg($resizedImage, $jpgPath, 75);

            // Free up memory
            imagedestroy($sourceImage);
            imagedestroy($resizedImage);

            // Delete old image jika ada
            $oldImage = SliderImage::first();
            if ($oldImage) {
                if (file_exists(public_path($oldImage->image_path))) {
                    unlink(public_path($oldImage->image_path));
                }
                $oldImage->delete();
            }

            // Create database entry
            SliderImage::create([
                'image_path' => $path . '/' . $jpgFilename,
                'fallback_path' => $path . '/' . $jpgFilename,
            ]);

            return back()->with('success', 'Gambar hero berhasil diperbarui! Gambar sudah dioptimasi untuk performa maksimal.');

        } catch (\Exception $e) {
            \Log::error('Hero image upload error: ' . $e->getMessage());
            return back()->with('error', 'Error upload: ' . $e->getMessage());
        }
    }

    public function deleteHeroImage()
    {
        try {
            $image = SliderImage::first();
            
            if ($image) {
                // Delete image file
                if (file_exists(public_path($image->image_path))) {
                    unlink(public_path($image->image_path));
                }
                
                $image->delete();
            }
            
            return back()->with('success', 'Gambar hero berhasil dihapus!');
        } catch (\Exception $e) {
            \Log::error('Hero image delete error: ' . $e->getMessage());
            return back()->with('error', 'Error menghapus gambar: ' . $e->getMessage());
        }
    }

    // ================ SYARAT =======================
    public function storeRequirement(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:500'
        ]);
        RegistrationRequirement::create(['text' => $request->text]);
        return back()->with('success', 'Syarat berhasil ditambahkan!');
    }

    public function deleteRequirement($id)
    {
        RegistrationRequirement::findOrFail($id)->delete();
        return back()->with('success', 'Syarat berhasil dihapus!');
    }
    
    public function updateRequirement(Request $request, $id)
    {
        $requirement = RegistrationRequirement::findOrFail($id);
        $requirement->update(['text' => $request->text]);
        
        return redirect()->back()->with('success', 'Syarat berhasil diperbarui');
    }

    // ================ ALUR =======================
    public function storeFlow(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:500',
            'step_number' => 'required|integer|min:1'
        ]);
        RegistrationFlow::create($request->only('text', 'step_number'));
        return back()->with('success', 'Alur berhasil ditambahkan!');
    }

    public function deleteFlow($id)
    {
        RegistrationFlow::findOrFail($id)->delete();
        return back()->with('success', 'Alur berhasil dihapus!');
    }
    
    public function updateFlow(Request $request, $id)
    {
        $flow = RegistrationFlow::findOrFail($id);
        $flow->update([
            'step_number' => $request->step_number,
            'text' => $request->text
        ]);
        
        return redirect()->back()->with('success', 'Alur berhasil diperbarui');
    }

    // ============ TOGGLE BUTTON ==================
    public function toggleRegisterButton()
    {
        $setting = HomeSetting::first() ?? HomeSetting::create([]);
        $setting->update([
            'show_register_button' => !$setting->show_register_button
        ]);
        return back()->with('success', 'Status pendaftaran berhasil diubah!');
    }

    // ================ UNIT =======================
    public function storeUnit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp_number' => 'nullable|regex:/^(\+62|62|0)[0-9]{9,12}$/',
            'whatsapp_number.regex' => 'Format nomor WhatsApp tidak valid. Gunakan format 62xxx atau 0xxx'
        ]);
        
        Unit::create([
            'name' => $request->name,
            'google_drive_link' => null,
            'whatsapp_number' => $request->whatsapp_number,
        ]);
        
        return back()->with('success', 'Unit pendidikan berhasil ditambahkan!');
    }

    public function updateUnitLink(Request $request, $id)
    {
        $request->validate([
            'google_drive_link' => 'nullable|url',
        ]);
        $unit = Unit::findOrFail($id);
        $unit->update([
            'google_drive_link' => $request->google_drive_link,
        ]);
        return back()->with('success', 'Link Google Drive berhasil diperbarui!');
    }
    
    public function updateUnitWhatsapp(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp_number' => [
                'nullable',
                'regex:/^(\+62|62|0)\d{9,12}$/'
            ],
        ]);
        
        $unit = Unit::findOrFail($id);
        $unit->update([
            'whatsapp_number' => $request->whatsapp_number,
        ]);
        
        return back()->with('success', 'Nomor WhatsApp berhasil diperbarui!');
    }

    public function destroyUnit($id)
    {
        $unit = Unit::findOrFail($id);
        $unit->delete();
        return back()->with('success', 'Unit pendidikan berhasil dihapus!');
    }
    
    public function updateUnit(Request $request, $id)
    {
        $unit = Unit::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp_number' => [
                'nullable',
                'regex:/^(\+62|62|0)\d{9,12}$/'
            ],
        ]);
        
        $unit->update([
            'name' => $request->name,
            'whatsapp_number' => $request->whatsapp_number,
        ]);
        
        return redirect()->back()->with('success', 'Unit berhasil diperbarui');
    }
    
    // ================ ASRAMA =======================
    public function storeAsrama(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp_number' => [
                'nullable',
                'regex:/^(\+62|62|0)\d{9,12}$/'
            ],
            'google_drive_link' => 'nullable|url',
        ]);
        
        Asrama::create([
            'name' => $request->name,
            'whatsapp_number' => $request->whatsapp_number,
            'google_drive_link' => $request->google_drive_link,
        ]);
        
        return back()->with('success', 'Asrama berhasil ditambahkan!');
    }
    public function updateAsrama(Request $request, $id)
    {
        $asrama = Asrama::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp_number' => [
                'nullable',
                'regex:/^(\+62|62|0)\d{9,12}$/'
            ],
            'google_drive_link' => 'nullable|url',
        ]);
        
        $asrama->update([
            'name' => $request->name,
            'whatsapp_number' => $request->whatsapp_number,
            'google_drive_link' => $request->google_drive_link,
        ]);
        
        return redirect()->back()->with('success', 'Asrama berhasil diperbarui');
    }
    public function updateAsramaLink(Request $request, $id)
    {
        $request->validate([
            'google_drive_link' => 'nullable|url',
        ]);
        
        $asrama = Asrama::findOrFail($id);
        $asrama->update([
            'google_drive_link' => $request->google_drive_link,
        ]);
        
        return back()->with('success', 'Link Google Drive berhasil diperbarui!');
    }
    public function updateAsramaWhatsapp(Request $request, $id)
{
    $request->validate([
        'whatsapp_number' => [
                'nullable',
                'regex:/^(\+62|62|0)\d{9,12}$/'
            ],
    ]);
    
    $asrama = Asrama::findOrFail($id);
    $asrama->update([
        'whatsapp_number' => $request->whatsapp_number,
    ]);
    
    return back()->with('success', 'Nomor WhatsApp berhasil diperbarui!');
}
    public function destroyAsrama($id)
    {
        $asrama = Asrama::findOrFail($id);
        $asrama->delete();
        return back()->with('success', 'Asrama berhasil dihapus!');
    }
}