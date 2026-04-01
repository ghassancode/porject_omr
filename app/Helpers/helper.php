<?php

use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;

// if (! function_exists('saveImage')) {
//     function saveImageReturnName($file, $path)
//     {
//         $image = Image::read($file);
//         $imageName = time() . '-' . $file->getClientOriginalName();
//         $destinationPath = public_path($path);

//         if (!File::exists($destinationPath)) {
//             File::makeDirectory($destinationPath, 0755, true);
//         }

//         $image->save($destinationPath . $imageName);

//         return $image_scr = $imageName;
//     }
// }

if (! function_exists('saveImageReturnName')) {
    function saveImageReturnName($file, $path, $filename = null, $width = null, $height = null)
    {
        $image = Image::read($file);

        if ($filename == null) {
            $imageName = time() . rand(1,10000). '-' . $file->getClientOriginalName();
        }else{
            $imageName= $filename;
        }

        // Generate Thumbnail Image Upload on Folder Code
        $destinationPath = public_path($path);

        if ($width != null && $height != null) {
            $image->resize($width, $height);
        }

        // Create directories if they don't exist
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        // Save image
        $image->save($destinationPath . $imageName);

        return $image_scr =  $imageName;
    }
}
if (! function_exists('removePhotofiles')) {
    function removePhotofiles($url)
    {
        try {
            if (file_exists(public_path($url))) {
                unlink(public_path($url));
                return true;
            }
        } catch (\Throwable $th) {
            return false;
        }
        return false;
    }
}
