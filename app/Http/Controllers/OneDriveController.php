<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OneDriveService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class OneDriveController extends Controller
{
    protected $oneDrive;

    public function __construct(OneDriveService $oneDrive)
    {
        $this->oneDrive = $oneDrive;
    }
    public function redirectToProvider(OneDriveService $oneDrive)
    {
        return redirect($oneDrive->getAuthUrl());
    }

    public function handleCallback(Request $request, OneDriveService $oneDrive)
    {
        if ($request->has('error')) {
            return redirect('/')
                ->with('error', $request->get('error_description'));
        }

        if (!$request->has('code')) {
            return redirect('/')
                ->with('error', 'Authorization code missing. Please login again.');
        }

        $oneDrive->getTokenFromCode($request->get('code'));

        return redirect()->route('dashboard')
            ->with('status', '✅ Tokens saved, you can now upload files!');
    }
    public function previewFiles(Request $request)
    {
        $path = $request->query('path');
        $filename = $request->query('filename', 'document');
        $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $filename);
        
        $downloadUrl = Cache::remember("onedrive_download_" . md5($path), 300, function () use ($path) {
            $fileInfo = $this->oneDrive->getFileInfo($path);
            return $fileInfo['@microsoft.graph.downloadUrl'] ?? null;
        });

        if (!$downloadUrl) {
            return response('Download URL not found', 404);
        }
        // Fetch the file content
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withOptions([
            'timeout' => 120,
            'connect_timeout' => 60,
        ])->get($downloadUrl);

        if (!$response->successful()) {
            return response('Failed to fetch file from OneDrive', 500);
        }

        $contentType = $response->header('Content-Type', 'application/octet-stream');

        // Stream based on type
        if (str_contains($contentType, 'pdf')) {
            return response($response->body(), 200)->header('Content-Type', 'application/pdf')->header(
                'Content-Disposition',
                'inline; filename="' . $filename . '.pdf"'
            );
        } elseif (str_contains($contentType, 'image')) {
            $extension = match (true) {
                str_contains($contentType, 'jpeg') => 'jpg',
                str_contains($contentType, 'png')  => 'png',
                str_contains($contentType, 'webp') => 'webp',
                default => 'jpg',
            };

            return response($response->body(), 200)
                ->header('Content-Type', $contentType)
                ->header(
                    'Content-Disposition',
                    'inline; filename="' . $filename . '.' . $extension . '"'
                );
        } elseif (str_contains($contentType, 'video')) {
            $extension = match (true) {
                str_contains($contentType, 'mp4')  => 'mp4',
                str_contains($contentType, 'webm') => 'webm',
                str_contains($contentType, 'ogg')  => 'ogg',
                str_contains($contentType, 'mov')  => 'mov',
                default => 'mp4',
            };

            return response($response->body(), 200)
                ->header('Content-Type', $contentType)
                ->header(
                    'Content-Disposition',
                    'inline; filename="' . $filename . '.' . $extension . '"'
                );
        } else {
            return response('Unsupported file type', 415);
        }
    }
}
