<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\EventOfficerModel;
use App\Models\TicketCategoryModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;
use App\Services\BookingService;

class EventController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireOverdueBookings();

        $search     = trim((string) $this->request->getGet('q'));
        $categoryId = $this->request->getGet('category') ? (int) $this->request->getGet('category') : null;
        $sort       = (string) ($this->request->getGet('sort') ?: 'soonest');

        $events     = (new EventModel())->getPublishedEvents($search ?: null, $categoryId, $sort);
        $categories = (new EventCategoryModel())->orderBy('category_name', 'ASC')->findAll();

        return view('public/events', [
            'title'          => 'Jelajah Acara — TIKETIN',
            'events'         => $events,
            'categories'     => $categories,
            'search'         => $search,
            'activeCategory' => $categoryId,
            'activeSort'     => $sort,
        ]);
    }

    public function show(string $slug)
    {
        (new BookingService())->expireOverdueBookings();

        $event = (new EventModel())->findBySlugWithMeta($slug);
        if (!$event || ($event['status'] !== 'published' && session()->get('user_role') !== 'super_admin')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Acara tidak ditemukan');
        }

        $tickets = (new TicketCategoryModel())->getByEvent((int) $event['id'], true);

        return view('public/event_detail', [
            'title'   => $event['event_name'] . ' — TIKETIN',
            'event'   => $event,
            'tickets' => $tickets,
        ]);
    }

    // --- Management Portal (Admin & Event Organizer) ---

    public function adminIndex()
    {
        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');

        $events     = (new EventModel())->getManagedEvents($role, $userId);
        $categories = (new EventCategoryModel())->findAll();

        return view('admin/events/index', [
            'title'      => 'Kelola Acara — TIKETIN',
            'events'     => $events,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        $categories = (new EventCategoryModel())->orderBy('category_name', 'ASC')->findAll();
        $organizers = (new UserModel())->select('users.*')
            ->join('roles', 'roles.id = users.role_id')
            ->whereIn('roles.role_name', ['super_admin', 'event_organizer'])
            ->findAll();
        $officers = (new UserModel())->select('users.*')
            ->join('roles', 'roles.id = users.role_id')
            ->where('roles.role_name', 'ticket_officer')
            ->findAll();

        return view('admin/events/form', [
            'title'           => 'Tambah Acara Baru — TIKETIN',
            'event'           => null,
            'categories'      => $categories,
            'organizers'      => $organizers,
            'officers'        => $officers,
            'assignedOfficers'=> [],
        ]);
    }

    public function store()
    {
        $rules = [
            'event_name'  => 'required|min_length[4]|max_length[180]',
            'category_id' => 'required|is_natural_no_zero',
            'event_date'  => 'required|valid_date[Y-m-d]',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'venue'       => 'required|max_length[160]',
            'address'     => 'required',
            'status'      => 'required|in_list[draft,published,archived]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role        = (string) session()->get('user_role');
        $userId      = (int) session()->get('user_id');
        $organizerId = ($role === 'super_admin' && $this->request->getPost('organizer_id'))
            ? (int) $this->request->getPost('organizer_id')
            : $userId;

        $eventName = trim((string) $this->request->getPost('event_name'));
        $slug      = url_title($eventName, '-', true) . '-' . substr(bin2hex(random_bytes(3)), 0, 5);

        $posterPath = $this->handlePosterUpload() ?? 'assets/img/poster-seminar.svg';

        $model = new EventModel();
        $model->insert([
            'organizer_id' => $organizerId,
            'category_id'  => (int) $this->request->getPost('category_id'),
            'event_name'   => $eventName,
            'slug'         => $slug,
            'description'  => trim((string) $this->request->getPost('description')),
            'poster'       => $posterPath,
            'event_date'   => $this->request->getPost('event_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'venue'        => trim((string) $this->request->getPost('venue')),
            'address'      => trim((string) $this->request->getPost('address')),
            'status'       => $this->request->getPost('status'),
        ]);
        $eventId = (int) $model->getInsertID();

        $this->syncEventOfficers($eventId, (array) $this->request->getPost('officer_ids'));

        (new ActivityLogService())->log($userId, 'event.create', 'Menambahkan acara baru: ' . $eventName);

        return redirect()->to('/admin/events/' . $eventId . '/tickets')
            ->with('success', 'Acara berhasil dibuat, silakan tambahkan kategori tiket');
    }

    public function edit(int $id)
    {
        $event = $this->findAuthorizedEvent($id);
        if (!$event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan atau bukan wewenang Anda');
        }

        $categories = (new EventCategoryModel())->orderBy('category_name', 'ASC')->findAll();
        $organizers = (new UserModel())->select('users.*')
            ->join('roles', 'roles.id = users.role_id')
            ->whereIn('roles.role_name', ['super_admin', 'event_organizer'])
            ->findAll();
        $officers = (new UserModel())->select('users.*')
            ->join('roles', 'roles.id = users.role_id')
            ->where('roles.role_name', 'ticket_officer')
            ->findAll();

        return view('admin/events/form', [
            'title'            => 'Ubah Acara — TIKETIN',
            'event'            => $event,
            'categories'       => $categories,
            'organizers'       => $organizers,
            'officers'         => $officers,
            'assignedOfficers' => (new EventOfficerModel())->getOfficerIdsForEvent($id),
        ]);
    }

    public function update(int $id)
    {
        $event = $this->findAuthorizedEvent($id);
        if (!$event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan atau bukan wewenang Anda');
        }

        $rules = [
            'event_name'  => 'required|min_length[4]|max_length[180]',
            'category_id' => 'required|is_natural_no_zero',
            'event_date'  => 'required|valid_date[Y-m-d]',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'venue'       => 'required|max_length[160]',
            'address'     => 'required',
            'status'      => 'required|in_list[draft,published,archived]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'category_id' => (int) $this->request->getPost('category_id'),
            'event_name'  => trim((string) $this->request->getPost('event_name')),
            'description' => trim((string) $this->request->getPost('description')),
            'event_date'  => $this->request->getPost('event_date'),
            'start_time'  => $this->request->getPost('start_time'),
            'end_time'    => $this->request->getPost('end_time'),
            'venue'       => trim((string) $this->request->getPost('venue')),
            'address'     => trim((string) $this->request->getPost('address')),
            'status'      => $this->request->getPost('status'),
        ];

        if (session()->get('user_role') === 'super_admin' && $this->request->getPost('organizer_id')) {
            $data['organizer_id'] = (int) $this->request->getPost('organizer_id');
        }

        $newPoster = $this->handlePosterUpload();
        if ($newPoster) {
            $data['poster'] = $newPoster;
        }

        (new EventModel())->update($id, $data);
        $this->syncEventOfficers($id, (array) $this->request->getPost('officer_ids'));

        (new ActivityLogService())->log((int) session()->get('user_id'), 'event.update', 'Memperbarui acara: ' . $data['event_name']);

        return redirect()->to('/admin/events')->with('success', 'Perubahan acara berhasil disimpan');
    }

    public function delete(int $id)
    {
        $event = $this->findAuthorizedEvent($id);
        if (!$event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan atau bukan wewenang Anda');
        }

        (new EventModel())->delete($id);
        (new ActivityLogService())->log((int) session()->get('user_id'), 'event.delete', 'Mengarsipkan/menghapus acara: ' . $event['event_name']);

        return redirect()->to('/admin/events')->with('success', 'Acara berhasil dihapus dari daftar aktif');
    }

    private function findAuthorizedEvent(int $id): ?array
    {
        $event = (new EventModel())->find($id);
        if (!$event) {
            return null;
        }
        if (session()->get('user_role') === 'event_organizer' && (int) $event['organizer_id'] !== (int) session()->get('user_id')) {
            return null;
        }
        return $event;
    }

    private function handlePosterUpload(): ?string
    {
        $file = $this->request->getFile('poster');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return null;
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowedMimes, true) || $file->getSize() > 3 * 1024 * 1024) {
            return null;
        }

        $uploadDir = FCPATH . 'uploads/posters';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $randomName = $file->getRandomName();
        $file->move($uploadDir, $randomName);

        return 'uploads/posters/' . $randomName;
    }

    private function syncEventOfficers(int $eventId, array $officerIds): void
    {
        $model = new EventOfficerModel();
        $model->where('event_id', $eventId)->delete();
        $now = date('Y-m-d H:i:s');
        foreach ($officerIds as $oid) {
            $oid = (int) $oid;
            if ($oid > 0) {
                $model->insert([
                    'event_id'    => $eventId,
                    'officer_id'  => $oid,
                    'assigned_at' => $now,
                ]);
            }
        }
    }
}
