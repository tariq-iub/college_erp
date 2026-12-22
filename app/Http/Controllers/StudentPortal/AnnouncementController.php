<?php

namespace App\Http\Controllers\StudentPortal;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Services\AnnouncementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Admissions\Models\Student;

class AnnouncementController extends Controller
{
    public function __construct(private readonly AnnouncementService $announcements) {}

    public function index(Request $request): View
    {
        $student = $this->student($request);
        $data = $request->validate([
            'search' => 'nullable|string|max:255',
            'type' => 'nullable|in:' . implode(',', array_keys(Announcement::TYPES)),
        ]);
        $search = isset($data['search']) ? trim($data['search']) : '';
        $type = $data['type'] ?? null;

        $announcements = $this->announcements->visibleFor($student)
            ->with([
                'media',
                'reads' => fn ($query) => $query->where('student_id', $student->id),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(fn ($subQuery) => $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%"));
            })
            ->when($type, fn ($query, $value) => $query->where('type', $value))
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->orderByDesc('id')
            ->paginate((int) setting('rows_per_page', 15))
            ->withQueryString();

        $unreadCount = $this->announcements->unreadCount($student);

        return view('student-portal.announcements.index', compact('announcements', 'search', 'type', 'unreadCount'));
    }

    public function show(Request $request, Announcement $announcement): View
    {
        $student = $this->student($request);
        $this->authorizeVisible($student, $announcement);

        $announcement->load([
            'media',
            'reads' => fn ($query) => $query->where('student_id', $student->id),
        ]);

        return view('student-portal.announcements.show', compact('announcement'));
    }

    public function markRead(Request $request, Announcement $announcement): JsonResponse|RedirectResponse
    {
        $student = $this->student($request);
        $this->authorizeVisible($student, $announcement);

        $this->announcements->markRead($announcement, $student);
        $unreadCount = $this->announcements->unreadCount($student);

        if ($request->expectsJson()) {
            return response()->json([
                'read' => true,
                'unread_count' => $unreadCount,
            ]);
        }

        return back()->with('success', 'Announcement marked as read.');
    }

    private function student(Request $request): Student
    {
        return $request->user()->student()->firstOrFail();
    }

    private function authorizeVisible(Student $student, Announcement $announcement): void
    {
        abort_unless(Announcement::query()->visibleTo($student)->whereKey($announcement->id)->exists(), 403);
    }
}
