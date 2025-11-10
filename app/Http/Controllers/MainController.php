<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConvertRequest;
use App\Http\Requests\DownloadRequest;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
// use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class MainController extends Controller
{
    public function index()
    {
        return Inertia::render('Welcome', [
            'token' => csrf_token()
        ]);
    }

    public function convertAll(ConvertRequest $request)
    {
        $data = $request->validated();

        foreach ($data['files'] as $file) {
            $filename = Storage::disk('public')->path('images/' . $file->getClientOriginalName());
            $new_filename = explode('.', $filename)[0] . ".{$data['type']}";

            $createFile = match ($file->getMimeType()) {
                'image/avif' => 'imagecreatefromavif',
                'image/jpeg' => 'imagecreatefromjpeg',
                'image/png' => 'imagecreatefrompng',
                'image/webp' => 'imagecreatefromwebp',
                default => false,
            };
            $saveFile = match ($data['type']) {
                'avif' => 'imageavif',
                'jpeg' => 'imagejpeg',
                'png' => 'imagepng',
                'webp' => 'imagewebp',
                default => false,
            };
            $img = $createFile($file->getPathname());
            $saveFile($img, $new_filename);
        }

        $filename = 'images/' . explode('.', $file->getClientOriginalName())[0] . ".{$data['type']}";
        $newFilename = explode('.', $file->getClientOriginalName())[0] . '-converted' . ".{$data['type']}";

        return response(json_encode([
            'success'   => true
        ]))->header('Content-Type', 'application/json');
    }

    public function convert(ConvertRequest $request)
    {
        $data = $request->validated();

        $file = $data['files'][0];

        $hash = explode('.', $file->hashName())[0];

        $filename = Storage::disk('public')->path("images/$hash.{$data['type']}");

        $createFile = match ($file->getMimeType()) {
            'image/avif' => 'imagecreatefromavif',
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
            default => false,
        };
        $saveFile = match ($data['type']) {
            'avif' => 'imageavif',
            'jpeg' => 'imagejpeg',
            'png' => 'imagepng',
            'webp' => 'imagewebp',
            default => false,
        };
        $img = $createFile($file->getPathname());
        $saveFile($img, $filename);

        return response(json_encode([
            'hash'  => $hash
        ]))->header('Content-Type', 'application/json');
    }
    public function download(string $filename)
    {
        // dd(Storage::disk('public')->download("images/$filename"));
        if (Storage::disk('public')->exists("images/$filename")) {
            return Storage::disk('public')->download("images/$filename");
        }

        return response()->noContent(404);
    }
}
