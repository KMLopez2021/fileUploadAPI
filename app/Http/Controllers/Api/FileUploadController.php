<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function upload(Request $request)
    {
          // Validate file
        $request->validate([
            'file_upload' => 'required|file|max:20480', // 20MB limit
            'username' => 'required|string'
        ]);

        $username = $request->username;

        if ($request->hasFile('file_upload')) {

            // Optional: create user folder based on username
            $folder = 'uploads/' . $username;

            // Save file
            $path = $request->file('file_upload')->store($folder, 'public');

            $url = Storage::url($path);

            return response()->json([
                'message' => 'File uploaded successfully.',
                'file_path' => $path,
                'username' => $username,
                'url' => $url
            ], 200);
        }

        return response()->json(['message' => 'No file uploaded'], 400);
    }
}
