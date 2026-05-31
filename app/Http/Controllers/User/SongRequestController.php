<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User\BasicSetting;
use App\Models\User\SongRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SongRequestController extends Controller
{
    public function index(Request $request)
    {
        $userId = getRootUser()->id;

        $query = SongRequest::query()
            ->where('user_id', $userId)
            ->orderByDesc('id');

        if ($request->filled('status') && in_array((int) $request->status, [1, 2, 3], true)) {
            $query->where('status', (int) $request->status);
        }

        $data['songRequests'] = $query->paginate(10)->appends($request->only('status'));
        $data['currentStatus'] = (int) $request->input('status', 0);
        $data['songRequestFeatureEnabled'] = (int) optional(
            BasicSetting::query()->where('user_id', $userId)->first()
        )->qr_song_request === 1;

        return view('user.song-requests.index', $data);
    }

    public function updateFeatureStatus(Request $request)
    {
        $request->validate([
            'qr_song_request' => 'required|in:0,1',
        ]);

        $userId = getRootUser()->id;
        $basicSetting = BasicSetting::query()->firstOrCreate(
            ['user_id' => $userId],
            ['language_id' => 0]
        );

        $basicSetting->qr_song_request = (int) $request->qr_song_request;
        $basicSetting->save();

        Session::flash('success', 'Status request lagu berhasil diperbarui.');

        return back();
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'song_request_id' => 'required|integer',
            'status' => 'required|integer|in:1,2,3',
        ]);

        $userId = getRootUser()->id;
        $songRequest = SongRequest::query()
            ->where('user_id', $userId)
            ->findOrFail($request->song_request_id);

        $songRequest->status = (int) $request->status;
        $songRequest->save();

        Session::flash('success', 'Status request lagu berhasil diperbarui.');

        return back();
    }

    public function delete(Request $request)
    {
        $request->validate([
            'song_request_id' => 'required|integer',
        ]);

        $userId = getRootUser()->id;
        $songRequest = SongRequest::query()
            ->where('user_id', $userId)
            ->findOrFail($request->song_request_id);

        $songRequest->delete();

        Session::flash('success', 'Request lagu berhasil dihapus.');

        return back();
    }
}