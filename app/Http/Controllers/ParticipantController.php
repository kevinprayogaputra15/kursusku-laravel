<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    /** Admin & operator: daftar Participant lengkap dengan foto. */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $participants = Participant::query()
            ->withCount('enrollments')
            ->when($search !== '', fn ($q) => $q->where(function ($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants', 'search'));
    }

    public function show(Participant $participant)
    {
        $participant->load('enrollments.course');

        return view('participants.show', compact('participant'));
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    /** Admin & operator: ubah data + ganti/hapus foto. */
    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:120', Rule::unique('participants', 'email')->ignore($participant)],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai Participant lain.',
            'phone.required' => 'No. HP wajib diisi.',
            'phone.regex' => 'No. HP hanya boleh angka, spasi, tanda + atau - (8-20 karakter).',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data['email'] = mb_strtolower(trim($data['email']));
        $oldPhoto = $participant->photo;
        $photo = $oldPhoto;

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('participants', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $photo = null;
        }

        $participant->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'photo' => $photo,
        ]);

        // Hapus file lama bila foto diganti atau dihapus.
        if ($oldPhoto && $oldPhoto !== $photo) {
            Storage::disk('public')->delete($oldPhoto);
        }

        ActivityLogger::log('UPDATE', 'Participant', $participant->id,
            "Memperbarui participant {$participant->name}.");

        return to_route('participants.show', $participant)
            ->with('success', 'Data Participant berhasil diperbarui.');
    }

    /** Hanya admin (dibatasi di route). */
    public function destroy(Participant $participant)
    {
        if ($participant->photo) {
            Storage::disk('public')->delete($participant->photo);
        }

        $name = $participant->name;
        $id = $participant->id;

        $participant->delete();

        ActivityLogger::log('DELETE', 'Participant', $id, "Menghapus participant {$name}.");

        return to_route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }
}
