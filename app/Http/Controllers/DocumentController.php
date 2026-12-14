<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authorizedUser($request, 'dokumen.kelola');
        $query = Document::query()->with(['ortom', 'user'])->latest();
        $this->scopeToOrtom($query, $user);

        return view('manage.documents.index', [
            'documents' => $query->paginate(15)->withQueryString(),
            'ortoms' => $this->ortomOptions($user),
            'user' => $user,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $this->authorizedUser($request, 'dokumen.kelola');

        return view('manage.documents.create', [
            'document' => new Document(['is_published' => true]),
            'ortoms' => $this->ortomOptions($user),
            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'dokumen.kelola');
        $data = $this->validated($request, $user);
        $file = $request->file('file');
        $path = $file->store('documents', 'public');

        Document::query()->create([
            'user_id' => $user->id,
            'created_by' => $user->id,
            'ortom_id' => $data['ortom_id'] ?? null,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'category' => $data['category'],
            'description' => $data['description'] ?? null,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'is_published' => $request->boolean('is_published'),
            'published_at' => $request->boolean('is_published') ? now() : null,
        ]);

        return redirect()->route('manage.documents.index')->with('status', 'Dokumen berhasil diunggah.');
    }

    public function edit(Request $request, Document $document): View
    {
        $user = $this->authorizedUser($request, 'dokumen.kelola');
        $this->authorizeDocument($document, $user);

        return view('manage.documents.edit', [
            'document' => $document,
            'ortoms' => $this->ortomOptions($user),
            'user' => $user,
        ]);
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'dokumen.kelola');
        $this->authorizeDocument($document, $user);
        $data = $this->validated($request, $user, $document, false);

        $payload = [
            'ortom_id' => $data['ortom_id'] ?? null,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'category' => $data['category'],
            'description' => $data['description'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'published_at' => $request->boolean('is_published') ? ($document->published_at ?? now()) : null,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $payload['file_path'] = $file->store('documents', 'public');
            $payload['file_name'] = $file->getClientOriginalName();
            $payload['mime_type'] = $file->getClientMimeType();
            $payload['file_size'] = $file->getSize();
            if ($document->file_path !== '') {
                Storage::disk('public')->delete($document->file_path);
            }
        }

        $document->update($payload);

        return redirect()->route('manage.documents.index')->with('status', 'Dokumen diperbarui.');
    }

    public function destroy(Request $request, Document $document): RedirectResponse
    {
        $user = $this->authorizedUser($request, 'dokumen.kelola');
        $this->authorizeDocument($document, $user);
        $document->delete();

        return redirect()->route('manage.documents.index')->with('status', 'Dokumen dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, User $user, ?Document $document = null, bool $fileRequired = true): array
    {
        $ortomIds = $this->ortomOptions($user)->pluck('id')->all();

        $rules = [
            'ortom_id' => ['nullable', 'integer', Rule::in($ortomIds)],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('documents', 'slug')->ignore($document?->id)],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_published' => ['nullable', 'boolean'],
            'file' => [$fileRequired ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:10240'],
        ];

        $data = $request->validate($rules);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title'], $document?->id);

        return $data;
    }

    private function uniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug !== null && $slug !== '' ? $slug : $title);
        $base = $base !== '' ? $base : 'dokumen';
        $candidate = $base;
        $counter = 2;
        while (Document::query()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $base.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }

    /**
     * @return Collection<int, Ortom>
     */
    private function ortomOptions(User $user): Collection
    {
        $query = Ortom::query()->where('is_active', true)->orderBy('name');
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $user->ortom_id) {
            $query->where('id', $user->ortom_id);
        }

        return $query->get();
    }

    /**
     * @param  Builder<Document>  $query
     */
    private function scopeToOrtom($query, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $user->ortom_id) {
            $query->where(function ($inner) use ($user): void {
                $inner->where('ortom_id', $user->ortom_id)->orWhereNull('ortom_id');
            });
        }
    }

    private function authorizeDocument(Document $document, User $user): void
    {
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $document->ortom_id !== $user->ortom_id) {
            abort(403);
        }
    }

    private function authorizedUser(Request $request, string $permission): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission($permission), 403);

        return $user;
    }
}
