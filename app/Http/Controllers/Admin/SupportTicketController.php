<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupportTicketController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|in:open,in_progress,resolved,closed',
        ]);
        $search = isset($data['search']) ? trim($data['search']) : '';
        $status = $data['status'] ?? null;

        $tickets = SupportTicket::query()
            ->with(['student', 'media'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('ticket_number', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhereHas('student', function ($studentQuery) use ($search) {
                            $studentQuery->where(function ($nameQuery) use ($search) {
                                $nameQuery->where('first_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%")
                                    ->orWhere('cnic', 'like', "%{$search}%");
                            });
                        });
                });
            })
            ->when($status, fn ($query, $value) => $query->where('status', $value))
            ->latest()
            ->paginate((int) setting('rows_per_page', 15))
            ->withQueryString();

        return view('admin.support-tickets.index', compact('tickets', 'search', 'status'));
    }

    public function show(SupportTicket $ticket): View
    {
        $ticket->load(['student', 'user', 'replies.user', 'replies.media', 'media']);

        return view('admin.support-tickets.show', compact('ticket'));
    }

    public function attachment(Media $media): StreamedResponse
    {
        SupportTicket::forAttachment($media);

        return $media->inlineResponse();
    }

    public function reply(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'message' => 'required|string|max:10000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'status' => 'nullable|in:open,in_progress,closed',
        ], [
            'message.required' => 'Reply message is required.',
            'attachment.mimes' => 'Only JPG, JPEG, PNG, and PDF files are allowed.',
            'attachment.max' => 'File size must not exceed 2 MB.',
            'attachment.file' => 'The attachment must be a valid file.',
            'attachment.uploaded' => 'The attachment could not be uploaded. Please try again.',
            'status.in' => 'Select a valid ticket status.',
        ]);

        $attachment = $data['attachment'] ?? null;
        if ($attachment && $attachment->getSize() > 2 * 1024 * 1024) {
            throw ValidationException::withMessages(['attachment' => 'File size must not exceed 2 MB.']);
        }

        DB::transaction(function () use ($request, $ticket, $data, $attachment) {
            $reply = $ticket->replies()->create([
                'user_id' => $request->user()->id,
                'message' => $data['message'],
            ]);

            if ($attachment) {
                $reply->addMedia($attachment, 'attachments');
            }

            if (! empty($data['status'])) {
                $ticket->update(['status' => $data['status']]);
            } elseif ($ticket->status === 'open') {
                $ticket->update(['status' => 'in_progress']);
            }
        });

        return redirect()->route('admin.support-tickets.show', $ticket)->with('success', 'Reply sent successfully.');
    }
}
