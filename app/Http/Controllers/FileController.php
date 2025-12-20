<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    /**
     * Storage disk name.
     */
    public static $diskName = 'public';

    /**
     * Allowed file extensions per type.
     */
    public static $systemTypes = [
        'avatar' => ['png', 'jpg', 'jpeg', 'gif', 'webp'],
        'attachment' => ['png', 'jpg', 'jpeg', 'gif', 'webp'],
    ];

    /**
     * Check if a file type is valid.
     */
    private static function isValidType(string $type): bool
    {
        return array_key_exists($type, self::$systemTypes);
    }

    /**
     * Check if a file extension is valid for a type.
     */
    private static function isValidExtension(string $type, string $extension): bool
    {
        if (! self::isValidType($type)) {
            return false;
        }

        return in_array(strtolower($extension), self::$systemTypes[$type]);
    }

    /**
     * Get the filename for a given type and entity ID.
     */
    private static function getFileName(string $type, int $id): ?string
    {
        $fileName = null;

        switch ($type) {
            case 'avatar':
                $user = User::find($id);
                $fileName = $user ? $user->getRawOriginal('avatar_url') : null;
                break;
            case 'attachment':
                $attachment = Attachment::where('question_id', $id)->first();
                $fileName = $attachment ? $attachment->file_path : null;
                break;
        }

        return $fileName;
    }

    /**
     * Get the URL for a file.
     *
     * @param  string  $type  The file type (avatar, attachment)
     * @param  int  $id  The entity ID
     * @return string|null The file URL or null if not found
     */
    public static function get(string $type, int $id): ?string
    {
        // Validation: upload type
        if (! self::isValidType($type)) {
            return null;
        }

        // Get the filename from the database
        $fileName = self::getFileName($type, $id);

        if ($fileName) {
            // Check if it's an external URL (e.g., OAuth avatar)
            if (str_starts_with($fileName, 'http')) {
                return $fileName;
            }

            // Map type to folder name
            $folder = $type === 'avatar' ? 'avatars' : 'attachments';

            return Storage::disk(self::$diskName)->url($folder.'/'.$fileName);
        }

        // Not found: return null (let views handle fallback)
        return null;
    }

    /**
     * Upload a file.
     *
     * @param  string  $type  The file type (avatar, attachment)
     * @param  int  $id  The entity ID
     * @param  \Illuminate\Http\UploadedFile  $file  The uploaded file
     * @return array{success: bool, fileName: string|null, error: string|null}
     */
    public static function upload(string $type, int $id, $file): array
    {
        // Validate type
        if (! self::isValidType($type)) {
            return [
                'success' => false,
                'fileName' => null,
                'error' => 'Invalid file type',
            ];
        }

        // Validate extension
        $extension = $file->getClientOriginalExtension();
        if (! self::isValidExtension($type, $extension)) {
            return [
                'success' => false,
                'fileName' => null,
                'error' => 'Invalid file extension',
            ];
        }

        // Generate hashed filename
        $fileName = $file->hashName();

        // Map type to folder name
        $folder = $type === 'avatar' ? 'avatars' : 'attachments';

        // Store in the correct folder
        $file->storeAs($folder, $fileName, self::$diskName);

        return [
            'success' => true,
            'fileName' => $fileName,
            'error' => null,
        ];
    }

    /**
     * Delete a file.
     *
     * @param  string  $type  The file type (avatar, attachment)
     * @param  string  $fileName  The filename to delete
     * @return bool True if deleted successfully
     */
    public static function delete(string $type, string $fileName): bool
    {
        // Don't delete external URLs
        if (str_starts_with($fileName, 'http')) {
            return true;
        }

        // Map type to folder name
        $folder = $type === 'avatar' ? 'avatars' : 'attachments';
        $path = $folder.'/'.$fileName;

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
        $type = $request->input('type');
        $id = $request->input('id');

        if (! $file || ! $type || ! $id) {
            return redirect()->back()->with('error', 'Missing required parameters');
        }

        $result = self::upload($type, $id, $file);

        if (! $result['success']) {
            return redirect()->back()->with('error', $result['error']);
        }

        return redirect()->back()->with('success', 'File uploaded successfully');
    }
}
