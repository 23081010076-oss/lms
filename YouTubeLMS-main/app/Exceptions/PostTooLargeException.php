<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PostTooLargeException extends Exception
{
    public function render(Request $request): Response
    {
        if ($request->is('admin/course*')) {
            return redirect()->back()
                ->withErrors(['error' => 'File size too large. Maximum allowed size is 100MB. Please use YouTube URL for larger videos.'])
                ->withInput();
        }

        return response()->view('errors.413', [], 413);
    }
}
