<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public static $default = 'default.jpg';

    public static $diskName = 'pingpong';

    public static $systemTypes = [
        'avatars' => ['png', 'jpg', 'jpeg', 'gif', 'webp'],
        'attachments' => ['png', 'jpg', 'jpeg', 'gif', 'webp'],
    ];

    private static function isValidType(string $type)
    {
        return array_key_exists($type, self::$systemTypes);
    }

    private static function defaultAsset(string $type)
    {
        return asset($type.'/'.self::$default);
    }

    private static function getFileName(string $type, int $id)
    {
        $fileName = null;

        switch ($type) {
            case 'avatars':
                $user = User::find($id);
                $fileName = $user ? $user->getRawOriginal('avatar_url') : null;
                break;
            case 'attachments':
                $attachment = Attachment::where('question_id', $id)->first();
                $fileName = $attachment ? $attachment->file_path : null;
                break;
        }

        return $fileName;
    }

    public static function get(string $type, int $id)
    {
        if (! self::isValidType($type)) {
            return self::defaultAsset($type);
        }

        $fileName = self::getFileName($type, $id);

        if ($fileName) {
            // Check if it's an external URL (e.g., OAuth avatar)
            if (str_starts_with($fileName, 'http')) {
                return $fileName;
            }

            return asset($type.'/'.$fileName);
        }

        return self::defaultAsset($type);
    }

    /**
     * Upload a file statically (for use by other controllers).
     */
    public static function upload(string $type, int $id, $file): array
    {
        if (! self::isValidType($type)) {
            return [
                'success' => false,
                'fileName' => null,
                'error' => 'Invalid file type',
            ];
        }

        $extension = $file->getClientOriginalExtension();
        if (! in_array(strtolower($extension), self::$systemTypes[$type])) {
            return [
                'success' => false,
                'fileName' => null,
                'error' => 'Invalid file extension',
            ];
        }

        $fileName = $file->hashName();
        $file->storeAs($type, $fileName, self::$diskName);

        return [
            'success' => true,
            'fileName' => $fileName,
            'error' => null,
        ];
    }

    /**
     * Delete a file.
     */
    public static function delete(string $type, string $fileName): bool
    {
        // Don't delete external URLs
        if (str_starts_with($fileName, 'http')) {
            return true;
        }

        $path = $type.'/'.$fileName;

        if (Storage::disk(self::$diskName)->exists($path)) {
            return Storage::disk(self::$diskName)->delete($path);
        }

        return true;
    }

    /**
     * Handle file upload from request (for direct route usage).
     */
    public function uploadFromRequest(Request $request)
    {
        $file = $request->file('file');
        $type = $request->type;
        $id = $request->id;
        $extension = $file->getClientOriginalExtension();

        if (! self::isValidType($type) || ! in_array(strtolower($extension), self::$systemTypes[$type])) {
            return back()->withErrors(['file' => 'Invalid file type.']);
        }

        $fileName = $file->hashName();

        $request->file->storeAs($type, $fileName, self::$diskName);

        switch ($type) {
            case 'avatars':
                $user = User::find($id);
                if ($user) {
                    $user->avatar_url = $fileName;
                    $user->save();
                }
                break;
            case 'attachments':
                // Handle attachment upload if needed
                break;
        }

        return redirect()->back()->with('status', 'file-uploaded');
    }
}
