<?php

namespace App\helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUpload {
    public function __construct(private Request $request){}

    public function uploadImage(string $imageName,  string $dir = ''){
        $file = $this->request->file($imageName);
        $fileName = uniqid() . "." . $file->getClientOriginalExtension();
        $file->storeAs("uploads/" . $dir, $fileName, "public");
        return $fileName;    
    }

    public function deleteFile(string $fileName,  string $dir = ''){
        $file = trim("uploads/" . $dir . "/" . $fileName, "/");
        if(!Storage::disk('public')->exists($file)) return false;
        return Storage::disk('public')->delete($file);
    }
}
