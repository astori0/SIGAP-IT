<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketAttachment;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str; 

class AttachmentController extends Controller
{
    /** Cek hak akses: pemilik tiket, admin, kepala_dinas, atau handler admin */
    protected function authorizeView(TicketAttachment $a): void
    {
        $u = request()->user();
        abort_unless($u, 401);

        $t = $a->ticket;
        $ok = ($u->id === ($t->user_id ?? null))
           || in_array($u->role, ['admin','kepala_dinas'], true)
           || (($t->handler_admin_id ?? null) === $u->id);

        abort_unless($ok, 403, 'Anda tidak berhak mengakses lampiran ini.');
    }

    /** Tentukan disk & relative path dari kolom path yang tidak konsisten */
    protected function resolveStorage(string $path): array
    {
        $clean = ltrim($path, '/');

        // Case 1: disimpan "private/tickets/..." -> disk local
        if (Str::startsWith($clean, 'private/')) {
            return ['local', $clean];
        }

        // Case 2: disimpan "tickets/..." -> disk private (root = storage/app/private)
        if (Str::startsWith($clean, 'tickets/')) {
            return ['private', $clean];
        }

        // Case 3: absolute path "storage/app/private/tickets/..."
        if (Str::contains($clean, 'storage/app/private/')) {
            return ['absolute', storage_path(Str::after($clean, 'storage/'))];
        }

        // Default: coba di local
        return ['local', $clean];
    }

    public function view(TicketAttachment $attachment)
    {
        $this->authorizeView($attachment);

        [$disk, $rel] = $this->resolveStorage((string)$attachment->path);

        if ($disk === 'absolute') {
            abort_unless(is_file($rel), 404, 'File tidak ditemukan.');
            return response()->file($rel, [
                'Content-Type'  => $attachment->mime ?: 'application/octet-stream',
                'Cache-Control' => 'private, no-store, max-age=0',
                'Content-Disposition' => 'inline; filename="'.addslashes($attachment->original_name).'"',
            ]);
        }

        abort_unless(Storage::disk($disk)->exists($rel), 404, 'File tidak ditemukan.');

        if ($attachment->isImage()) {
            // inline preview
            return Storage::disk($disk)->response($rel, $attachment->original_name, [
                'Content-Type'  => $attachment->mime ?: 'application/octet-stream',
                'Cache-Control' => 'private, no-store, max-age=0',
                // Content-Disposition default response() adalah inline
            ]);
        }

        // non-image: download
        return Storage::disk($disk)->download($rel, $attachment->original_name, [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function download(TicketAttachment $attachment)
    {
        $this->authorizeView($attachment);

        [$disk, $rel] = $this->resolveStorage((string)$attachment->path);

        if ($disk === 'absolute') {
            abort_unless(is_file($rel), 404);
            return response()->download($rel, $attachment->original_name);
        }

        abort_unless(Storage::disk($disk)->exists($rel), 404);
        return Storage::disk($disk)->download($rel, $attachment->original_name);
    }
}
