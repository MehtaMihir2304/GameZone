<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserInfo;

class UserInfoController extends Controller
{
    public function index()
    {
        $users = UserInfo::all();

        foreach ($users as $user) {
            $user->decoded_data = json_decode($user->data, true) ?? [];
        }


        return view('admin.usersinfo.index', compact('users'));
    }



    public function create()
    {
        return view('admin.usersinfo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|array',
            'points' => 'required|array',
            'title.*' => 'required|string',
            'points.*' => 'required|string',
            'image.*' => 'nullable|image',
            'extra_points.*' => 'nullable|array',
        ]);

        $titles = $request->input('title');
        $points = $request->input('points');
        $extraPointsGrouped = $request->input('extra_points', []);
        $images = $request->file('image', []);

        $records = [];

        foreach ($titles as $index => $title) {
            $imageName = $request->input('old_image')[$index] ?? null;

            if (isset($images[$index])) {
                $image = $images[$index];
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/user_images'), $imageName);
            }


            // Clean all extra points
            $extras = $extraPointsGrouped[$index] ?? [];
            $extras = array_filter(array_map('trim', $extras));

            $records[] = [
                'title' => $title,
                'image' => $imageName,
                'initial_points' => trim($points[$index] ?? ''),
                'extra_points' => $extras, // store all extra points as array
            ];
        }

        UserInfo::create([
            'data' => json_encode($records),
        ]);

        return redirect()->route('admin.usersinfo.index')->with('success', 'Users stored as JSON.');
    }

    public function edit($id)
    {
        $userInfo = UserInfo::findOrFail($id);
        $userInfo->data = json_decode($userInfo->data, true);
        return view('admin.usersinfo.edit', compact('userInfo'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|array',
            'points' => 'required|array',
            'title.*' => 'required|string',
            'points.*' => 'required|string',
            'image.*' => 'nullable|image',
            'extra_points.*' => 'nullable|array',
        ]);

        $titles = $request->input('title');
        $points = $request->input('points');
        $extraPoints = $request->input('extra_points', []);
        $images = $request->file('image', []);

        $records = [];

        foreach ($titles as $index => $title) {
            // Use old image by default
            $imageName = $request->input('old_image')[$index] ?? null;

            // If new image is uploaded, override
            if (isset($images[$index])) {
                $image = $images[$index];
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/user_images'), $imageName);
            }

            // Clean extra points
            $extra = $extraPoints[$index] ?? [];
            $extra = array_filter(array_map('trim', $extra));

            $records[] = [
                'title' => $title,
                'image' => $imageName,
                'initial_points' => trim($points[$index] ?? ''),
                'extra_points' => $extra,
            ];
        }


        $userInfo = UserInfo::findOrFail($id);
        $userInfo->update([
            'data' => json_encode($records),
        ]);

        return redirect()->route('admin.usersinfo.index')->with('success', 'User info updated successfully.');
    }


    public function destroy($id)
    {
        UserInfo::findOrFail($id)->delete();
        return redirect()->route('admin.usersinfo.index')->with('success', 'User group deleted.');
    }

    public function addPoints($id)
    {
        // Optional: Update specific user inside JSON array
        return back()->with('error', 'Cannot add points individually in JSON mode.');
    }
}
