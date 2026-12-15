<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicDocumentController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();

        $query = Document::query()
            ->public()
            ->select(['id', 'title', 'slug', 'category', 'description', 'file_name', 'file_size', 'download_count', 'published_at', 'created_at'])
            ->latest('published_at')
            ->latest('created_at');

        if ($category !== '') {
            $query->where('category', $category);
        }

        $documents = $query->paginate(12)->withQueryString();
        $categories = Document::query()->public()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');

        return view('public.documents', [
            'documents' => $documents,
            'categories' => $categories,
            'activeCategory' => $category,
        ]);
    }

    public function download(Document $document): StreamedResponse|RedirectResponse
    {
        abort_unless($document->is_published, 404);
        $document->incrementDownload();

        if (! Storage::disk('public')->exists($document->file_path)) {
            return back()->with('status', 'Berkas dokumen tidak ditemukan.');
        }

        $name = $document->file_name ?: ($document->slug ?? 'dokumen').'.pdf';

        $download = Storage::disk('public')->download($document->file_path, $name);
        $download->headers->set('Cache-Control', 'public, max-age=86400, immutable');
        $download->headers->set('X-Content-Type-Options', 'nosniff');

        return $download;
    }
}
