<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleLargeUploads
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Force override PHP settings for file uploads (1GB support)
        ini_set('upload_max_filesize', '1024M');
        ini_set('post_max_size', '1024M');
        ini_set('max_execution_time', 600);
        ini_set('max_input_time', 600);
        ini_set('memory_limit', '512M');
        ini_set('max_file_uploads', 20);
        ini_set('file_uploads', 'On');
        ini_set('max_input_vars', 3000);

        // For course routes, handle large uploads specially
        if ($request->is('admin/course*') && $request->isMethod('POST')) {
            $contentLength = $request->server('CONTENT_LENGTH');
            
            // Allow up to 1GB (1073741824 bytes)
            if ($contentLength && $contentLength > 1073741824) {
                return redirect()->back()
                    ->withErrors(['error' => 'File size too large. Maximum allowed size is 1GB. Please use YouTube URL for larger videos.'])
                    ->withInput();
            }
        }

        return $next($request);
    }

    private function getPostMaxSize()
    {
        $postMaxSize = ini_get('post_max_size');
        $uploadMaxFilesize = ini_get('upload_max_filesize');
        
        $postMaxSizeBytes = $this->convertToBytes($postMaxSize);
        $uploadMaxFilesizeBytes = $this->convertToBytes($uploadMaxFilesize);
        
        return min($postMaxSizeBytes, $uploadMaxFilesizeBytes);
    }

    private function convertToBytes($value)
    {
        $value = trim($value);
        $last = strtolower($value[strlen($value) - 1]);
        $value = (int) $value;

        switch ($last) {
            case 'g':
                $value *= 1024;
            case 'm':
                $value *= 1024;
            case 'k':
                $value *= 1024;
        }

        return $value;
    }
}
